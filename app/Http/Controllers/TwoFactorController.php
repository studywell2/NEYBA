<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TwoFactorController extends Controller
{
    private const MAX_SETUP_ATTEMPTS = 5;

    private const SETUP_DECAY_SECONDS = 300;

    /**
     * Display two-factor authentication settings.
     */
    public function index(Request $request): View
    {
        return view('pages.profile.security', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Generate a new authenticator secret and QR code.
     */
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasTwoFactorEnabled()) {
            return redirect()
                ->route('profile.security')
                ->with('status', 'Two-factor authentication is already enabled.');
        }

        $google2fa = app(Google2FA::class);

        // Reuse the pending secret if the setup page is refreshed.
        $secret = $request->session()->get('two_factor_setup_secret');

        if (!$secret) {
            $secret = $google2fa->generateSecretKey();

            $request->session()->put([
                'two_factor_setup_secret' => $secret,
                'two_factor_setup_started_at' => now()->timestamp,
            ]);
        }

        // Expire incomplete setup sessions after 10 minutes.
        $startedAt = (int) $request->session()->get(
            'two_factor_setup_started_at',
            0
        );

        if (!$startedAt || now()->timestamp > ($startedAt + 600)) {
            $request->session()->forget([
                'two_factor_setup_secret',
                'two_factor_setup_started_at',
            ]);

            return redirect()
                ->route('profile.security')
                ->withErrors([
                    'code' => 'Your setup session expired. Please start again.',
                ]);
        }

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name', 'NEYBA'),
            $user->email,
            $secret
        );

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 6,
        ]);

        // Chillerlan returns a data URI for the QR image.
        $qrCode = (new QRCode($options))->render($qrCodeUrl);

        return view('pages.profile.two-factor-setup', [
            'secret' => $secret,
            'qrCode' => $qrCode,
        ]);
    }

    /**
     * Confirm authenticator code and enable two-factor authentication.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $user = $request->user();

        $limiterKey = $this->setupLimiterKey($user->id);

        // Check account-level setup attempt limit.
        if (RateLimiter::tooManyAttempts(
            $limiterKey,
            self::MAX_SETUP_ATTEMPTS
        )) {
            return $this->setupLockoutResponse($request, $limiterKey);
        }

        // Validate manually so malformed submissions also count.
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'digits:6'],
        ]);

        if ($validator->fails()) {
            $lockoutResponse = $this->registerSetupFailure(
                $request,
                $limiterKey
            );

            if ($lockoutResponse) {
                return $lockoutResponse;
            }

            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();

        $secret = $request->session()->get('two_factor_setup_secret');

        $startedAt = (int) $request->session()->get(
            'two_factor_setup_started_at',
            0
        );

        if (
            !$secret ||
            !$startedAt ||
            now()->timestamp > ($startedAt + 600)
        ) {
            $request->session()->forget([
                'two_factor_setup_secret',
                'two_factor_setup_started_at',
            ]);

            return redirect()
                ->route('profile.security')
                ->withErrors([
                    'code' => 'Your setup session expired. Please start again.',
                ]);
        }

        $google2fa = app(Google2FA::class);

        if (!$google2fa->verifyKey($secret, $validated['code'])) {
            $lockoutResponse = $this->registerSetupFailure(
                $request,
                $limiterKey
            );

            if ($lockoutResponse) {
                return $lockoutResponse;
            }

            throw ValidationException::withMessages([
                'code' => 'The authentication code is incorrect. Please try again.',
            ]);
        }

        // Refresh the user before saving.
        $user->refresh();

        // Prevent replacing an already enabled authenticator.
        if ($user->hasTwoFactorEnabled()) {
            $request->session()->forget([
                'two_factor_setup_secret',
                'two_factor_setup_started_at',
            ]);

            return redirect()
                ->route('profile.security')
                ->with('status', 'Two-factor authentication is already enabled.');
        }

        // Generate eight cryptographically secure recovery codes.
        $recoveryCodes = collect(range(1, 8))
            ->map(fn () => strtoupper(bin2hex(random_bytes(5))))
            ->all();

        // Store only hashed recovery codes.
        $hashedRecoveryCodes = collect($recoveryCodes)
            ->map(fn ($code) => Hash::make($code))
            ->all();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $hashedRecoveryCodes,
            'two_factor_confirmed_at' => now(),
            'two_factor_last_used_at' => null,
        ])->save();

        // Reset setup attempts after successful confirmation.
        RateLimiter::clear($limiterKey);

        // Remove temporary setup information.
        $request->session()->forget([
            'two_factor_setup_secret',
            'two_factor_setup_started_at',
        ]);

        // Show original recovery codes once.
        return redirect()
            ->route('profile.security')
            ->with('recovery_codes', $recoveryCodes)
            ->with('status', 'Two-factor authentication has been enabled successfully.');
    }

    /**
     * Disable two-factor authentication.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_last_used_at' => null,
        ])->save();

        // Clear login and setup lockouts.
        RateLimiter::clear('two-factor-login:' . $user->id);
        RateLimiter::clear($this->setupLimiterKey($user->id));

        // Remove temporary setup information.
        $request->session()->forget([
            'two_factor_setup_secret',
            'two_factor_setup_started_at',
        ]);

        return redirect()
            ->route('profile.security')
            ->with('status', 'Two-factor authentication has been disabled.');
    }

    /**
     * Generate a separate per-account setup limiter key.
     */
    private function setupLimiterKey(int|string $userId): string
    {
        return 'two-factor-setup:' . $userId;
    }

    /**
     * Record a failed setup confirmation.
     */
    private function registerSetupFailure(
        Request $request,
        string $limiterKey
    ): ?RedirectResponse {
        RateLimiter::hit(
            $limiterKey,
            self::SETUP_DECAY_SECONDS
        );

        if (!RateLimiter::tooManyAttempts(
            $limiterKey,
            self::MAX_SETUP_ATTEMPTS
        )) {
            return null;
        }

        return $this->setupLockoutResponse(
            $request,
            $limiterKey
        );
    }

    /**
     * Return the setup lockout response.
     */
    private function setupLockoutResponse(
        Request $request,
        string $limiterKey
    ): RedirectResponse {
        $seconds = RateLimiter::availableIn($limiterKey);

        $request->session()->forget([
            'two_factor_setup_secret',
            'two_factor_setup_started_at',
        ]);

        return redirect()
            ->route('profile.security')
            ->withErrors([
                'code' => "Too many setup attempts. Please try again in {$seconds} seconds.",
            ]);
    }
}
