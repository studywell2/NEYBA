@extends('layouts.guest')

@section('title', 'Create Your Password - NEYBA')

@section('content')
    <div class="neyba-auth-wrapper">
        <div class="neyba-auth-card">

            <div class="neyba-auth-brand">
                <div class="neyba-auth-logo">N</div>
                <span>NEYBA</span>
            </div>

            <div class="neyba-auth-heading">
                <span class="neyba-auth-eyebrow">ALMOST THERE</span>
                <h1>Create your password</h1>
                <p>
                    Your email has been verified. Create a strong password
                    to complete your NEYBA account registration.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.setup.store', ['id' => $id, 'token' => $token]) }}">
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label">Create password</label>
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Create a strong password" autocomplete="new-password" minlength="12" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        placeholder="Enter your password again" autocomplete="new-password" minlength="12" required>
                </div>

                <div class="neyba-password-guidance mb-4">
                    <strong>Your password must contain:</strong>
                    <ul>
                        <li>At least 12 characters</li>
                        <li>At least one uppercase and lowercase letter</li>
                        <li>At least one number</li>
                        <li>At least one special character</li>
                    </ul>
                </div>

                <button type="submit" class="btn neyba-auth-submit w-100">
                    Complete registration
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="neyba-auth-bottom-note">
                <i class="bi bi-shield-lock"></i>
                Your password is securely hashed before storage.
            </div>

        </div>

        <div class="neyba-auth-bottom">
            <span><i class="bi bi-shield-check"></i> Secure account setup</span>
            <span>© {{ date('Y') }} NEYBA</span>
        </div>
    </div>
@endsection