<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 300;

    /**
     * Display the two-factor login challenge.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get(
            'two_factor_login_user_id'
        );

        if (!$userId) {
            return redirect()->route('login');
        }

        $key = $this->limiterKey($userId);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);

            $this->clearChallenge($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => "Too many verification attempts. Please try again in {$seconds} seconds.",
                ]);
        }

        if ($this->challengeHasExpired($request)) {
            $this->clearChallenge($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your two-factor login session expired. Please sign in again.',
                ]);
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify an authenticator code or recovery code.
     */
    public function store(
        Request $request,
        Google2FA $google2fa
    ): RedirectResponse {
        $userId = $request->session()->get(
            'two_factor_login_user_id'
        );

        if (!$userId) {
            $this->clearChallenge($request);

            return redirect()->route('login');
        }

        $key = $this->limiterKey($userId);

        // Check account-level attempt limit.
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);

            $this->clearChallenge($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => "Too many verification attempts. Please try again in {$seconds} seconds.",
                ]);
        }

        // Check challenge expiry before processing submitted codes.
        if ($this->challengeHasExpired($request)) {
            $this->clearChallenge($request);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your login session expired. Please sign in again.',
                ]);
        }

        // Validate input manually so malformed submissions
        // also count toward the account-level attempt limit.
        $validator = Validator::make($request->all(), [
            'code' => [
                'nullable',
                'digits:6',
                'required_without:recovery_code',
            ],
            'recovery_code' => [
                'nullable',
                'string',
                'max:64',
                'required_without:code',
            ],
        ]);

        if ($validator->fails()) {
            $lockoutResponse = $this->registerFailedAttempt(
                $request,
                $key
            );

            if ($lockoutResponse) {
                return $lockoutResponse;
            }

            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        $hasAuthenticatorCode = filled(
            $validated['code'] ?? null
        );

        $hasRecoveryCode = filled(
            $validated['recovery_code'] ?? null
        );

        // Only one verification method can be submitted at a time.
        if ($hasAuthenticatorCode === $hasRecoveryCode) {
            $lockoutResponse = $this->registerFailedAttempt(
                $request,
                $key
            );

            if ($lockoutResponse) {
                return $lockoutResponse;
            }

            throw ValidationException::withMessages([
                'code' => 'Enter either an authenticator code or a recovery code.',
            ]);
        }

        // Verify and consume the submitted code atomically.
        $verified = DB::transaction(function () use (
            $userId,
            $validated,
            $hasAuthenticatorCode,
            $google2fa
        ) {
            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->first();

            if (!$user || !$user->hasTwoFactorEnabled()) {
                return false;
            }

            // Authenticator verification with replay protection.
            if ($hasAuthenticatorCode) {
                $newStep = $google2fa->verifyKeyNewer(
                    $user->two_factor_secret,
                    $validated['code'],
                    $user->two_factor_last_used_at,
                    1
                );

                if ($newStep === false) {
                    return false;
                }

                $user->forceFill([
                    'two_factor_last_used_at' => $newStep,
                ])->save();

                return true;
            }

            // Recovery-code verification.
            $recoveryCodes = $user->two_factor_recovery_codes ?? [];

            if (!is_array($recoveryCodes)) {
                return false;
            }

            $submittedCode = strtoupper(
                trim($validated['recovery_code'])
            );

            $matchedIndex = null;

            foreach ($recoveryCodes as $index => $hashedCode) {
                if (
                    is_string($hashedCode) &&
                    Hash::check($submittedCode, $hashedCode)
                ) {
                    $matchedIndex = $index;
                    break;
                }
            }

            if ($matchedIndex === null) {
                return false;
            }

            // Remove the recovery code immediately after use.
            unset($recoveryCodes[$matchedIndex]);

            $user->forceFill([
                'two_factor_recovery_codes' => array_values(
                    $recoveryCodes
                ),
            ])->save();

            return true;
        });

        // Record incorrect authenticator or recovery codes.
        if (!$verified) {
            $lockoutResponse = $this->registerFailedAttempt(
                $request,
                $key
            );

            if ($lockoutResponse) {
                return $lockoutResponse;
            }

            $field = $hasAuthenticatorCode
                ? 'code'
                : 'recovery_code';

            throw ValidationException::withMessages([
                $field => $hasAuthenticatorCode
                    ? 'The authentication code is invalid or has already been used.'
                    : 'The recovery code is invalid or has already been used.',
            ]);
        }

        // Retrieve the updated user record.
        $user = User::find($userId);

        if (!$user || !$user->hasTwoFactorEnabled()) {
            $this->clearChallenge($request);

            return redirect()->route('login');
        }

        // Reset failed attempts after successful verification.
        RateLimiter::clear($key);

        $remember = (bool) $request->session()->get(
            'two_factor_login_remember',
            false
        );

        // Remove temporary challenge information.
        $this->clearChallenge($request);

        // Authenticate only after successful verification.
        Auth::login($user, $remember);

        // Regenerate the session after authentication.
        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard'))
            ->with('status', 'Welcome back to NEYBA!');
    }

    /**
     * Record a failed attempt and return a lockout response if necessary.
     */
    private function registerFailedAttempt(
        Request $request,
        string $key
    ): ?RedirectResponse {
        RateLimiter::hit($key, self::DECAY_SECONDS);

        if (!RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return null;
        }

        $this->clearChallenge($request);

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Too many verification attempts. Please try again in five minutes.',
            ]);
    }

    /**
     * Generate a per-account rate limiter key.
     */
    private function limiterKey(int|string $userId): string
    {
        return 'two-factor-login:' . $userId;
    }

    /**
     * Check whether the pending challenge has expired.
     */
    private function challengeHasExpired(Request $request): bool
    {
        $startedAt = $request->session()->get(
            'two_factor_login_started_at'
        );

        if (!$startedAt) {
            return true;
        }

        return now()->timestamp > ((int) $startedAt + 300);
    }

    /**
     * Remove temporary login challenge information.
     */
    private function clearChallenge(Request $request): void
    {
        $request->session()->forget([
            'two_factor_login_user_id',
            'two_factor_login_remember',
            'two_factor_login_started_at',
        ]);
    }
}
