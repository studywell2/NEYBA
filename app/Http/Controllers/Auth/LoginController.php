<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_TWO_FACTOR_ATTEMPTS = 5;

    /**
     * Display the login page.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user.
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalize email address.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        // Validate login credentials.
        $credentials = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // Validate credentials without logging the user in.
        if (!Auth::validate($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password you entered is incorrect.',
            ]);
        }

        // Retrieve the user after successful credential validation.
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password you entered is incorrect.',
            ]);
        }

        // Do not allow unverified accounts to access NEYBA.
        if (!$user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => 'Please verify your email address before signing in.',
            ]);
        }

        // Clear any previous pending two-factor challenge.
        $request->session()->forget([
            'two_factor_login_user_id',
            'two_factor_login_remember',
            'two_factor_login_started_at',
        ]);

        // Require two-factor verification when enabled.
        if ($user->hasTwoFactorEnabled()) {

            // Check the account-level two-factor attempt limit.
            $limiterKey = 'two-factor-login:' . $user->id;

            if (RateLimiter::tooManyAttempts(
                $limiterKey,
                self::MAX_TWO_FACTOR_ATTEMPTS
            )) {
                $seconds = RateLimiter::availableIn($limiterKey);

                throw ValidationException::withMessages([
                    'email' => "Too many verification attempts. Please try again in {$seconds} seconds.",
                ]);
            }

            // Protect against session fixation.
            $request->session()->regenerate();

            // Store temporary login information.
            // The user is NOT authenticated yet.
            $request->session()->put([
                'two_factor_login_user_id' => $user->id,
                'two_factor_login_remember' => $remember,
                'two_factor_login_started_at' => now()->timestamp,
            ]);

            return redirect()->route('login.two-factor');
        }

        // Protect against session fixation.
        $request->session()->regenerate();

        // Complete normal login for users without 2FA.
        Auth::login($user, $remember);

        // Regenerate session after authentication.
        $request->session()->regenerate();

        // Redirect to intended destination or dashboard.
        return redirect()
            ->intended(route('dashboard'))
            ->with('status', 'Welcome back to NEYBA!');
    }

    /**
     * Log the user out securely.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have been signed out successfully.');
    }
}
