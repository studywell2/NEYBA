@extends('layouts.app')

@section('title', 'Account Security - NEYBA')

@section('content')

@php
    $twoFactorEnabled = $user->hasTwoFactorEnabled();
@endphp

<main class="container py-4 neyba-profile-page">

    <style>
        .security-hero {
            background: linear-gradient(120deg, #35116F, #7047D7);
            border-radius: 20px;
            padding: 32px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .security-hero::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -65px;
            top: -90px;
        }

        .security-hero-content {
            position: relative;
            z-index: 1;
        }

        .security-hero-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
            border-radius: 18px;
            font-size: 30px;
        }

        .security-feature-card {
            background: #fff;
            border: 1px solid #ECEAF2;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .security-feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(53,17,111,.07);
        }

        .security-feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EEE8FC;
            color: #7047D7;
            border-radius: 13px;
            font-size: 21px;
            margin-bottom: 16px;
        }

        .security-main-card {
            background: #fff;
            border: 1px solid #ECEAF2;
            border-radius: 18px;
            padding: 26px;
        }

        .security-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px;
            background: #F8F6FC;
            border-radius: 11px;
            margin-bottom: 10px;
        }

        .security-step-icon {
            color: #7047D7;
            font-size: 18px;
        }

        .security-primary-btn {
            background: #7047D7;
            border: 1px solid #7047D7;
            color: #fff;
            padding: 13px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: background .2s ease;
        }

        .security-primary-btn:hover {
            background: #4B1FA8;
            border-color: #4B1FA8;
            color: #fff;
        }

        .security-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .security-status-enabled {
            color: #168653;
            background: #E7F7EF;
        }

        .security-status-disabled {
            color: #77758A;
            background: #F0EFF4;
        }

        .security-status-warning {
            color: #9A6700;
            background: #FFF5D9;
        }

        .security-code {
            display: block;
            background: #F7F6FA;
            border: 1px solid #ECEAF2;
            border-radius: 10px;
            padding: 14px 8px;
            text-align: center;
            color: #242333;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        @media(max-width: 576px) {
            .security-hero {
                padding: 23px;
            }

            .security-main-card {
                padding: 19px;
            }

            .security-hero-icon {
                width: 52px;
                height: 52px;
                font-size: 24px;
            }
        }
    </style>

    {{-- PAGE HEADING --}}
    <section class="profile-page-heading mb-4">
        <div>
            <span class="profile-eyebrow">YOUR ACCOUNT</span>
            <h2>Account Security</h2>
            <p>Manage your password protection and two-factor authentication.</p>
        </div>
    </section>

    {{-- ALERTS --}}
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('status') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- BACK TO PROFILE --}}
    <div class="mb-4">
        <a href="{{ route('profile.show') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-2"></i>
            Back to My Profile
        </a>
    </div>

    {{-- SECURITY HERO --}}
    <section class="security-hero mb-4">
        <div class="security-hero-content">

            <div class="d-flex flex-column flex-md-row
                        align-items-md-center justify-content-between gap-4">

                <div>
                    <span class="small fw-bold text-uppercase"
                          style="letter-spacing:2px;color:#D9C8FF;">
                        NEYBA ACCOUNT PROTECTION
                    </span>

                    <h2 class="fw-bold mt-3 mb-2 text-white">
                        Your security matters.
                    </h2>

                    <p class="mb-3"
                       style="color:#E9DDFB;max-width:560px;">
                        Protect your NEYBA account with an additional
                        layer of authentication and secure recovery options.
                    </p>

                    @if($twoFactorEnabled)
                        <span class="security-status security-status-enabled">
                            <i class="bi bi-shield-check"></i>
                            Two-factor protection active
                        </span>
                    @else
                        <span class="security-status security-status-warning">
                            <i class="bi bi-shield-exclamation"></i>
                            Additional protection not enabled
                        </span>
                    @endif
                </div>

                <div class="security-hero-icon flex-shrink-0">
                    <i class="bi bi-shield-lock"></i>
                </div>

            </div>
        </div>
    </section>

    {{-- FEATURE CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="security-feature-card">
                <div class="security-feature-icon">
                    <i class="bi bi-phone"></i>
                </div>

                <h6 class="fw-bold">Authenticator app</h6>

                <p class="text-muted small mb-0">
                    Generate secure, time-based verification codes
                    using Google Authenticator or Microsoft Authenticator.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="security-feature-card">
                <div class="security-feature-icon">
                    <i class="bi bi-key"></i>
                </div>

                <h6 class="fw-bold">Recovery codes</h6>

                <p class="text-muted small mb-0">
                    Keep backup codes available so you can regain access
                    if you cannot use your authenticator app.
                </p>
            </div>
        </div>

    </div>

    {{-- MAIN TWO-FACTOR CARD --}}
    <section class="security-main-card mb-4">

        <div class="d-flex justify-content-between
                    align-items-start gap-3 mb-4">

            <div>
                <span class="profile-eyebrow">ACCOUNT PROTECTION</span>
                <h4 class="fw-bold mt-2 mb-1">
                    Two-Factor Authentication
                </h4>

                <p class="text-muted small mb-0">
                    An additional verification step when signing in.
                </p>
            </div>

            <div class="security-feature-icon mb-0 flex-shrink-0">
                <i class="bi bi-shield-check"></i>
            </div>

        </div>

        @if($twoFactorEnabled)

            {{-- ENABLED STATE --}}
            <div class="p-3 rounded-3 mb-4"
                 style="background:#EAF8F1;border:1px solid #CDEBDD;">

                <div class="d-flex align-items-center gap-3">

                    <div class="security-feature-icon mb-0"
                         style="background:#D7F2E4;color:#168653;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold text-success mb-1">
                            Your account is protected
                        </h6>

                        <p class="text-muted small mb-0">
                            Your authenticator has been confirmed.
                            Additional verification is required when signing in.
                        </p>

                        @if($user->two_factor_confirmed_at)
                            <small class="text-muted">
                                Enabled on
                                {{ $user->two_factor_confirmed_at->format('M d, Y') }}
                            </small>
                        @endif
                    </div>

                </div>
            </div>

        @else

            {{-- DISABLED STATE --}}
            <div class="mb-4">
                <span class="security-status security-status-disabled">
                    <i class="bi bi-shield-x"></i>
                    Not enabled
                </span>

                <h5 class="fw-bold mt-3 mb-2">
                    Add another layer of protection
                </h5>

                <p class="text-muted">
                    Your password is currently your primary sign-in
                    protection. An authenticator app adds another
                    verification step to help secure your account.
                </p>
            </div>

            {{-- SETUP CHECKLIST --}}
            <div class="mb-4">

                <h6 class="fw-bold mb-3">
                    What you'll do during setup
                </h6>

                <div class="security-step">
                    <i class="bi bi-qr-code security-step-icon"></i>
                    <div>
                        <div class="fw-semibold small">
                            Scan your personal QR code
                        </div>
                        <small class="text-muted">
                            Connect your NEYBA account to your authenticator app.
                        </small>
                    </div>
                </div>

                <div class="security-step">
                    <i class="bi bi-patch-check security-step-icon"></i>
                    <div>
                        <div class="fw-semibold small">
                            Verify your authenticator
                        </div>
                        <small class="text-muted">
                            Enter the six-digit code generated by your app.
                        </small>
                    </div>
                </div>

                <div class="security-step mb-0">
                    <i class="bi bi-key security-step-icon"></i>
                    <div>
                        <div class="fw-semibold small">
                            Save your recovery codes
                        </div>
                        <small class="text-muted">
                            Keep your backup codes somewhere safe.
                        </small>
                    </div>
                </div>

            </div>

            <a href="{{ route('profile.security.setup') }}"
               class="security-primary-btn text-decoration-none d-inline-flex
                      align-items-center justify-content-center gap-2">

                <i class="bi bi-shield-plus"></i>
                Set Up Two-Factor Authentication

            </a>

        @endif

    </section>

    {{-- RECOVERY CODES: SHOWN ONLY AFTER SUCCESSFUL SETUP --}}
    @if(session()->has('recovery_codes'))

        <section class="security-main-card mb-4">

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="security-feature-icon mb-0">
                    <i class="bi bi-key"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Save Your Recovery Codes
                    </h5>

                    <p class="text-muted small mb-0">
                        Keep these codes somewhere safe.
                    </p>
                </div>
            </div>

            <div class="alert alert-warning rounded-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                These codes are displayed only once. Save them securely
                before leaving this page.
            </div>

            <div class="row g-2 mb-3" id="neyba-recovery-codes">
                @foreach(session('recovery_codes') as $code)
                    <div class="col-6 col-md-3">
                        <span class="security-code">
                            {{ $code }}
                        </span>
                    </div>
                @endforeach
            </div>

            <button type="button"
                    class="security-primary-btn"
                    onclick="copyNeybaRecoveryCodes()">

                <i class="bi bi-clipboard me-1"></i>
                Copy Recovery Codes

            </button>

        </section>

    @endif

    {{-- DISABLE TWO-FACTOR AUTHENTICATION --}}
    @if($twoFactorEnabled)

        <section class="security-main-card">

            <div class="d-flex align-items-center gap-3 mb-3">

                <div class="security-feature-icon mb-0"
                     style="background:#FCECEC;color:#DC3545;">
                    <i class="bi bi-shield-x"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Disable Two-Factor Authentication
                    </h5>

                    <p class="text-muted small mb-0">
                        Remove the additional authentication requirement.
                    </p>
                </div>

            </div>

            <div class="alert alert-warning rounded-3">
                Disabling two-factor authentication will remove
                the additional protection provided by your authenticator app.
            </div>

            <form method="POST"
                  action="{{ route('profile.security.disable') }}"
                  onsubmit="return confirm('Are you sure you want to disable two-factor authentication?');">

                @csrf
                @method('DELETE')

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Confirm your password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your current password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-shield-minus me-1"></i>
                    Disable Two-Factor Authentication
                </button>

            </form>

        </section>

    @endif

</main>

{{-- COPY RECOVERY CODES --}}
@if(session()->has('recovery_codes'))

    <script>
        function copyNeybaRecoveryCodes() {
            const codes = @json(session('recovery_codes'));

            const copyText = codes.join('\n');

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(copyText)
                    .then(() => {
                        alert('Recovery codes copied successfully.');
                    })
                    .catch(() => {
                        alert('Unable to copy codes. Please copy them manually.');
                    });

                return;
            }

            const textarea = document.createElement('textarea');
            textarea.value = copyText;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';

            document.body.appendChild(textarea);
            textarea.select();

            try {
                document.execCommand('copy');
                alert('Recovery codes copied successfully.');
            } catch (error) {
                alert('Unable to copy codes. Please copy them manually.');
            }

            textarea.remove();
        }
    </script>

@endif

@endsection
