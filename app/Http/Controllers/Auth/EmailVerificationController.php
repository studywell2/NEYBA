<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Mail\Message;
use Illuminate\Validation\Rules\Password;

class EmailVerificationController extends Controller
{
    /**
     * Display the email verification confirmation page.
     */
    public function show(Request $request, int $id): View
    {
        return view('auth.verify-email', [
            'id' => $id,
            'token' => $request->query('token'),
        ]);
    }

    /**
     * Verify the user's email and send a password setup link.
     */
    public function verify(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string', 'size:64'],
        ]);

        $pending = PendingRegistration::findOrFail($id);

        if (
            $pending->email_verified_at ||
            !$pending->verification_expires_at ||
            $pending->verification_expires_at->isPast() ||
            !Hash::check($request->token, $pending->verification_token_hash)
        ) {
            return redirect()
                ->route('register')
                ->withErrors([
                    'email' => 'This verification link is invalid or has expired. Please register again.',
                ]);
        }

        $setupToken = Str::random(64);

        $pending->update([
            'email_verified_at' => now(),
            'verification_token_hash' => Hash::make(Str::random(64)),
            'password_setup_token_hash' => Hash::make($setupToken),
            'password_setup_expires_at' => now()->addMinutes(30),
        ]);

        $setupUrl = route('password.setup.show', [
            'id' => $pending->id,
            'token' => $setupToken,
        ]);

        try {
            Mail::raw(
                "Hello {$pending->name},\n\n"
                . "Your NEYBA email address has been verified successfully.\n\n"
                . "Create your account password using the link below:\n\n"
                . $setupUrl
                . "\n\nThis link expires in 30 minutes.\n\n"
                . "The NEYBA Team",
                function (Message $message) use ($pending) {
                    $message->to($pending->email)
                        ->subject('Create your NEYBA password');
                }
            );
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'email' => 'Your email was verified, but we could not send the password setup email. Please try again later.',
            ]);
        }

        return redirect()
            ->route('register')
            ->with('status', 'Email verified! Check your inbox for your password setup link.');
    }

    /**
     * Display the password setup page.
     */
    public function showPasswordSetup(int $id, string $token): View
    {
        $pending = PendingRegistration::findOrFail($id);

        if (
            !$pending->email_verified_at ||
            !$pending->password_setup_expires_at ||
            $pending->password_setup_expires_at->isPast() ||
            !Hash::check($token, $pending->password_setup_token_hash ?? '')
        ) {
            abort(403, 'This password setup link is invalid or has expired.');
        }

        return view('auth.password-setup', [
            'id' => $pending->id,
            'token' => $token,
        ]);
    }

    /**
     * Create the user's account and sign them in.
     */
    public function setPassword(
        Request $request,
        int $id,
        string $token
    ): RedirectResponse {

        $validated = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = DB::transaction(function () use ($id, $token, $validated) {

            $pending = PendingRegistration::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$pending->email_verified_at ||
                !$pending->password_setup_expires_at ||
                $pending->password_setup_expires_at->isPast() ||
                !Hash::check(
                    $token,
                    $pending->password_setup_token_hash ?? ''
                )
            ) {
                abort(403, 'This password setup link is invalid or has expired.');
            }

            if (User::where('email', $pending->email)->exists()) {
                abort(409, 'An account already exists with this email address.');
            }

            // Create the user without mass-assigning email_verified_at.
            $user = User::create([
                'name' => $pending->name,
                'email' => $pending->email,
                'password' => $validated['password'],
            ]);

            // Explicitly mark the email as verified.
            $user->email_verified_at = now();
            $user->save();

            // Delete the pending registration after successful creation.
            $pending->delete();

            return $user;
        });

        // Log in the newly created user.
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('status', 'Welcome to NEYBA! Your account is ready.');
    }
}
