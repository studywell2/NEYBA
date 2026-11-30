@extends('layouts.guest')

@section('title', 'Recover Password Setup - NEYBA')

@section('content')
    <div class="neyba-auth-wrapper">
        <div class="neyba-auth-card">

            <div class="neyba-auth-brand">
                <div class="neyba-auth-logo">N</div>
                <span>NEYBA</span>
            </div>

            <div class="neyba-auth-heading">
                <span class="neyba-auth-eyebrow">ACCOUNT RECOVERY</span>
                <h1>Need another setup link?</h1>
                <p>
                    If you already verified your email but couldn't create your password,
                    enter your email address below.
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.setup.recovery.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label">Email address</label>

                    <input type="email" name="email" id="email" class="form-control" placeholder="you@example.com"
                        value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <button type="submit" class="btn neyba-auth-submit w-100">
                    Send a new setup link
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="neyba-auth-login">
                <a href="{{ route('register') }}">Back to registration</a>
            </div>

        </div>

        <div class="neyba-auth-bottom">
            <span><i class="bi bi-shield-check"></i> Secure account recovery</span>
            <span>© {{ date('Y') }} NEYBA</span>
        </div>
    </div>
@endsection