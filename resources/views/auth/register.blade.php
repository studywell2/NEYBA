@extends('layouts.guest')

@section('title', 'Create Account - NEYBA')

@section('content')
    <div class="neyba-auth-wrapper">
        <div class="neyba-auth-card">

            <div class="neyba-auth-brand">
                <div class="neyba-auth-logo">N</div>
                <span>NEYBA</span>
            </div>

            <div class="neyba-auth-heading">
                <span class="neyba-auth-eyebrow">JOIN YOUR COMMUNITY</span>
                <h1>Create your account</h1>
                <p>Connect with your community and stay informed about what's happening around you.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name"
                        value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="you@example.com"
                        value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                </div>

                <button type="submit" class="btn neyba-auth-submit w-100">
                    Create account
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="neyba-auth-divider">
                <span>YOUR COMMUNITY, YOUR VOICE</span>
            </div>

            <p class="neyba-auth-footer">
                By creating an account, you agree to use NEYBA responsibly and respectfully.
            </p>

            <div class="neyba-auth-login">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </div>

        </div>

        <div class="neyba-auth-bottom">
            <span><i class="bi bi-shield-check"></i> Your information is protected</span>
            <span>© {{ date('Y') }} NEYBA</span>
        </div>
    </div>
@endsection