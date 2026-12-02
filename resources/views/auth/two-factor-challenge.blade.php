@extends('layouts.app')

@section('title', 'Two-Factor Verification - NEYBA')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <div
                            class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width:65px;height:65px;background:#EEE8FC;color:#7047D7;"
                        >
                            <i class="bi bi-shield-lock fs-2"></i>
                        </div>

                        <h3 class="fw-bold mb-2">Two-factor verification</h3>

                        <p class="text-muted mb-0">
                            Verify your identity to continue to your NEYBA account.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- AUTHENTICATOR CODE --}}
                    <form method="POST" action="{{ route('login.two-factor.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="code" class="form-label fw-semibold">
                                Authenticator code
                            </label>

                            <input
                                type="text"
                                name="code"
                                id="code"
                                class="form-control form-control-lg text-center"
                                placeholder="000000"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                required
                                autofocus
                                style="letter-spacing:8px;font-weight:700;"
                            >

                            @error('code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 rounded-3"
                            style="background:#7047D7;border-color:#7047D7;"
                        >
                            Verify and continue
                        </button>
                    </form>

                    <div class="text-center my-4">
                        <span class="text-muted small">OR</span>
                    </div>

                    {{-- RECOVERY CODE --}}
                    <form method="POST" action="{{ route('login.two-factor.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="recovery_code" class="form-label fw-semibold">
                                Use a recovery code
                            </label>

                            <input
                                type="text"
                                name="recovery_code"
                                id="recovery_code"
                                class="form-control"
                                placeholder="Enter your recovery code"
                                autocomplete="off"
                                maxlength="64"
                            >

                            @error('recovery_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="btn btn-outline-secondary w-100 rounded-3"
                        >
                            Verify with recovery code
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            Back to login
                        </a>
                    </div>

                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                Keep your authentication and recovery codes private.
                Never share them with anyone.
            </p>

        </div>
    </div>
</div>

@endsection
