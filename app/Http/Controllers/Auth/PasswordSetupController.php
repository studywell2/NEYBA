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

class PasswordSetupController extends Controller
{
    /**
     * Display the password setup recovery page.
     */
    public function create(): View
    {
        return view('auth.password-setup-recovery');
    }

    /**
     * Send a fresh password setup link.
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalize the email address.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $email = $validated['email'];

        // Use the same response regardless of whether an eligible
        // registration exists.
        $successMessage = 'If an eligible registration exists, a new password setup link will be sent shortly.';

        // Do not issue account-creation links for existing users.
        $existingUser = User::whereRaw('LOWER(email) = ?', [$email])->exists();

        if ($existingUser) {
            return back()->with('status', $successMessage);
        }

        $pending = PendingRegistration::whereRaw('LOWER(email) = ?', [$email])
            ->whereNotNull('email_verified_at')
            ->first();

        if (!$pending) {
            return back()->with('status', $successMessage);
        }

        // Generate a new secure token.
        $token = Str::random(64);
        $tokenHash = Hash::make($token);

        // Preserve the existing token in case email delivery fails.
        $previousHash = $pending->password_setup_token_hash;
        $previousExpiry = $pending->password_setup_expires_at;

        $pending->update([
            'password_setup_token_hash' => $tokenHash,
            'password_setup_expires_at' => now()->addMinutes(30),
        ]);

        $setupUrl = route('password.setup.show', [
            'id' => $pending->id,
            'token' => $token,
        ]);

        try {
            Mail::raw(
                "Hello {$pending->name},\n\n"
                . "You requested a new NEYBA password setup link.\n\n"
                . "Create your password using the link below:\n\n"
                . $setupUrl
                . "\n\nThis link expires in 30 minutes.\n\n"
                . "If you did not request this link, you can ignore this email.\n\n"
                . "The NEYBA Team",
                function (Message $message) use ($email) {
                    $message->to($email)
                        ->subject('Your new NEYBA password setup link');
                }
            );
        } catch (\Throwable $exception) {
            report($exception);

            // Restore the previous token only if this request's token
            // is still the active one.
            $pending->refresh();

            if ($pending->password_setup_token_hash === $tokenHash) {
                $pending->update([
                    'password_setup_token_hash' => $previousHash,
                    'password_setup_expires_at' => $previousExpiry,
                ]);
            }
        }

        return back()->with('status', $successMessage);
    }
}
