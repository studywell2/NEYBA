<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Mail\Message;

class RegistrationController extends Controller
{
    /**
     * Display the registration page.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Process a new registration.
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalize the email before validating it.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
            ],
        ]);

        $email = $validated['email'];

        // Prevent duplicate accounts, including different email casing.
        $existingUser = User::whereRaw('LOWER(email) = ?', [$email])->exists();

        if ($existingUser) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors([
                    'email' => 'An account already exists with this email address. Please sign in instead.',
                ]);
        }

        // Find an existing pending registration, if one exists.
        $pending = PendingRegistration::whereRaw(
            'LOWER(email) = ?',
            [$email]
        )->first();

        // Do not replace an already verified registration.
        if ($pending && $pending->email_verified_at) {
            return redirect()
                ->route('register')
                ->with('status', 'Your email has already been verified. If you still need to create your password, request a new password setup link.');
        }

        $token = Str::random(64);
        $tokenHash = Hash::make($token);

        // Preserve the previous values in case email delivery fails.
        $previousValues = $pending ? [
            'name' => $pending->name,
            'verification_token_hash' => $pending->verification_token_hash,
            'verification_expires_at' => $pending->verification_expires_at,
        ] : null;

        if ($pending) {
            $pending->update([
                'name' => trim($validated['name']),
                'verification_token_hash' => $tokenHash,
                'verification_expires_at' => now()->addMinutes(30),
            ]);
        } else {
            $pending = PendingRegistration::create([
                'name' => trim($validated['name']),
                'email' => $email,
                'verification_token_hash' => $tokenHash,
                'verification_expires_at' => now()->addMinutes(30),
            ]);
        }

        $verificationUrl = route('verification.verify', [
            'id' => $pending->id,
            'token' => $token,
        ]);

        try {
            Mail::raw(
                "Hello {$pending->name},\n\n"
                . "Thank you for joining NEYBA.\n\n"
                . "Please verify your email address using the link below:\n\n"
                . $verificationUrl
                . "\n\nThis link expires in 30 minutes.\n\n"
                . "If you did not request this registration, please ignore this email.\n\n"
                . "The NEYBA Team",
                function (Message $message) use ($email) {
                    $message->to($email)
                        ->subject('Verify your NEYBA email address');
                }
            );
        } catch (\Throwable $exception) {
            report($exception);

            // Restore the previous pending registration if one existed.
            if ($previousValues) {
                $pending->update($previousValues);
            } else {
                $pending->delete();
            }

            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors([
                    'email' => 'We could not send your verification email. Please try again later.',
                ]);
        }

        return redirect()
            ->route('register')
            ->with('status', 'Registration received! Please check your email for your verification link.');
    }
}
