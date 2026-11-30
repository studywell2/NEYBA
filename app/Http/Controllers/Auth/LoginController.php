<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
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

        // Authenticate user.
        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password you entered is incorrect.',
            ]);
        }

        $user = Auth::user();

        // Do not allow unverified accounts to access NEYBA.
        if (!$user->hasVerifiedEmail()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Please verify your email address before signing in.',
            ]);
        }

        // Protect against session fixation.
        $request->session()->regenerate();

        // Redirect authenticated users to their dashboard.
        // Laravel still honors an intended destination when one exists.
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
