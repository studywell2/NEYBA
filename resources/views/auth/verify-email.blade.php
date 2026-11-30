@extends('layouts.guest')

@section('title', 'Verify Your Email - NEYBA')

@section('content')
    <div class="neyba-auth-wrapper">
        <div class="neyba-auth-card text-center">

            <div class="neyba-auth-brand">
                <div class="neyba-auth-logo">N</div>
                <span>NEYBA</span>
            </div>

            <div class="mb-4">
                <div class="neyba-auth-icon">
                    <i class="bi bi-envelope-check"></i>
                </div>
            </div>

            <div class="neyba-auth-heading">
                <span class="neyba-auth-eyebrow">ONE MORE STEP</span>
                <h1>Verify your email</h1>
                <p>
                    Confirm that your email address belongs to you.
                    Once verified, we'll send you a secure link to create your password.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger text-start">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('verification.confirm', $id) }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <button type="submit" class="btn neyba-auth-submit w-100">
                    Verify my email
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="neyba-auth-note">
                <i class="bi bi-clock"></i>
                Your verification link expires after 30 minutes.
            </div>

            <div class="neyba-auth-login">
                Not your email address?
                <a href="{{ route('register') }}">Start again</a>
            </div>

        </div>

        <div class="neyba-auth-bottom">
            <span><i class="bi bi-shield-check"></i> Secure verification</span>
            <span>© {{ date('Y') }} NEYBA</span>
        </div>
    </div>
@endsection