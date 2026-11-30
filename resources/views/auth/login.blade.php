@extends('layouts.guest')

@section('title', 'Sign In | NEYBA')

@section('content')
    <div class="neyba-auth-wrapper">
        <div class="neyba-auth-card">

            <a href="{{ route('home') }}" class="neyba-auth-brand">
                <span class="neyba-auth-logo">N</span>
                <span>NEYBA</span>
            </a>

            <div class="neyba-auth-heading">
                <span class="neyba-auth-eyebrow">WELCOME BACK</span>
                <h1>Sign in to NEYBA</h1>
                <p>Stay connected with what's happening around you.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>

                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}"
                        placeholder="Enter your email address" autocomplete="email" required autofocus>
                </div>

                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Enter your password" autocomplete="current-password" required>

                    <div class="mt-2">
                        <a href="{{ route('password.setup.recovery') }}" class="neyba-auth-login">
                            Didn't receive your password setup link?
                        </a>
                    </div>

                </div>

                <div class="mb-4">
                    <label class="d-flex align-items-center gap-2">
                        <input type="checkbox" name="remember" value="1">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="neyba-auth-submit w-100">
                    Sign In
                </button>
            </form>

            <div class="neyba-auth-divider">
                <span>NEW TO NEYBA?</span>
            </div>

            <p class="text-center mb-0">
                Don't have an account?

                <a href="{{ route('register') }}" class="neyba-auth-login">
                    Create an account
                </a>
            </p>

        </div>

        <div class="neyba-auth-bottom">
            © {{ date('Y') }} NEYBA. All rights reserved.
        </div>
    </div>
@endsection