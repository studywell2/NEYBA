@extends('layouts.guest')

@section('title', 'Sign In | NEYBA')

@section('content')

        <style>
            .neyba-login-page {
                min-height: calc(100vh - 80px);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 35px 20px;
                background: #F5F4FA;
            }

            .neyba-login-container {
                width: 100%;
                max-width: 1120px;
                min-height: 680px;
                display: grid;
                grid-template-columns: 0.9fr 1.1fr;
                background: #fff;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 15px 50px rgba(39, 15, 82, .10);
            }

            .neyba-login-brand-panel {
                position: relative;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                padding: 55px 45px;
                color: #fff;
                background: linear-gradient(145deg, #35116F 0%, #4B1FA8 55%, #7047D7 100%);
            }

            .neyba-login-brand-panel::before,
            .neyba-login-brand-panel::after {
                content: "";
                position: absolute;
                border: 1px solid rgba(255,255,255,.09);
                border-radius: 50%;
                pointer-events: none;
            }

            .neyba-login-brand-panel::before {
                width: 380px;
                height: 380px;
                right: -190px;
                top: -150px;
            }

            .neyba-login-brand-panel::after {
                width: 280px;
                height: 280px;
                right: -140px;
                top: -100px;
            }

            .neyba-login-brand-content,
            .neyba-login-brand-footer {
                position: relative;
                z-index: 1;
            }

            .neyba-login-brand {
                display: inline-flex;
                align-items: center;
                gap: 16px;
                color: #fff;
                text-decoration: none;
                margin-bottom: 65px;
            }

            .neyba-login-brand img {
                width: 76px;
                height: 76px;
                object-fit: contain;
            }

            .neyba-login-brand h2 {
                font-size: 29px;
                font-weight: 800;
                letter-spacing: 2px;
                margin: 0;
                color: #fff;
            }

            .neyba-login-eyebrow {
                display: inline-block;
                color: #D9C9FF;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 2.5px;
                margin-bottom: 17px;
            }

            .neyba-login-brand-panel h1 {
                color: #fff;
                font-size: clamp(30px, 3vw, 42px);
                font-weight: 800;
                line-height: 1.2;
                margin-bottom: 18px;
            }

            .neyba-login-intro {
                max-width: 390px;
                color: rgba(255,255,255,.82);
                font-size: 15px;
                line-height: 1.8;
            }

            .neyba-login-features {
                display: grid;
                gap: 23px;
                margin-top: 55px;
            }

            .neyba-login-feature {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .neyba-login-feature-icon {
                width: 47px;
                height: 47px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 14px;
                color: #fff;
                font-size: 19px;
                background: rgba(255,255,255,.13);
                border: 1px solid rgba(255,255,255,.12);
            }

            .neyba-login-feature strong {
                display: block;
                font-size: 14px;
                margin-bottom: 4px;
                color: #fff;
            }

            .neyba-login-feature span {
                display: block;
                color: rgba(255,255,255,.72);
                font-size: 12px;
            }

            .neyba-login-brand-footer {
                margin-top: 55px;
                color: rgba(255,255,255,.65);
                font-size: 12px;
            }

            .neyba-login-form-panel {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 65px 70px;
            }

            .neyba-login-form-content {
                width: 100%;
                max-width: 420px;
            }

            .neyba-login-mobile-brand {
                display: none;
            }

            .neyba-login-heading {
                margin-bottom: 35px;
            }

            .neyba-login-heading h2 {
                color: #242333;
                font-size: 32px;
                font-weight: 800;
                margin-bottom: 10px;
            }

            .neyba-login-heading p {
                color: #77758A;
                font-size: 14px;
                margin: 0;
            }

            .neyba-login-alert {
                border-radius: 12px;
                font-size: 13px;
            }

            .neyba-login-field {
                margin-bottom: 23px;
            }

            .neyba-login-field label {
                display: block;
                color: #29263B;
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 9px;
            }

            .neyba-login-input-wrap {
                position: relative;
            }

            .neyba-login-input {
                width: 100%;
                height: 54px;
                padding: 0 48px 0 16px;
                border: 1px solid #E5E2ED;
                border-radius: 11px;
                outline: none;
                color: #242333;
                background: #fff;
                font-size: 14px;
                transition: .2s ease;
            }

            .neyba-login-input:focus {
                border-color: #7047D7;
                box-shadow: 0 0 0 4px rgba(112,71,215,.10);
            }

            .neyba-login-input::placeholder {
                color: #A09DAE;
            }

            .neyba-password-toggle {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                border: 0;
                background: transparent;
                color: #77758A;
                padding: 5px;
                cursor: pointer;
            }

            .neyba-login-options {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                margin: 5px 0 28px;
                font-size: 13px;
            }

            .neyba-login-remember {
                display: flex;
                align-items: center;
                gap: 8px;
                color: #555267;
            }

            .neyba-login-remember input {
                width: 16px;
                height: 16px;
                accent-color: #7047D7;
            }

            .neyba-login-link {
                color: #7047D7;
                font-weight: 700;
                text-decoration: none;
            }

            .neyba-login-link:hover {
                color: #4B1FA8;
                text-decoration: underline;
            }

            .neyba-login-submit {
                width: 100%;
                height: 54px;
                border: 0;
                border-radius: 11px;
                background: linear-gradient(100deg, #7047D7, #4B1FA8);
                color: #fff;
                font-size: 15px;
                font-weight: 700;
                transition: .2s ease;
            }

            .neyba-login-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(75,31,168,.22);
            }

            .neyba-login-register {
                text-align: center;
                color: #77758A;
                font-size: 14px;
                margin-top: 30px;
            }

            .neyba-login-register a {
                color: #7047D7;
                font-weight: 800;
                text-decoration: none;
            }

            .neyba-login-register a:hover {
                text-decoration: underline;
            }

            .neyba-login-bottom {
                text-align: center;
                color: #9693A4;
                font-size: 11px;
                margin-top: 25px;
            }

            @media (max-width: 900px) {
                .neyba-login-container {
                    grid-template-columns: 0.85fr 1.15fr;
                }

                .neyba-login-brand-panel {
                    padding: 40px 30px;
                }

                .neyba-login-form-panel {
                    padding: 45px 35px;
                }
            }

            @media (max-width: 650px) {
                .neyba-login-page {
                    min-height: auto;
                    padding: 20px 12px;
                }

                .neyba-login-container {
                    display: block;
                    min-height: auto;
                    border-radius: 18px;
                }

                .neyba-login-brand-panel {
                    display: none;
                }

                .neyba-login-form-panel {
                    padding: 35px 24px;
                }

                .neyba-login-mobile-brand {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 12px;
                    margin-bottom: 35px;
                }

                .neyba-login-mobile-brand img {
                    width: 55px;
                    height: 55px;
                    object-fit: contain;
                }

                .neyba-login-mobile-brand h2 {
                    color: #35116F;
                    font-size: 24px;
                    font-weight: 800;
                    letter-spacing: 1.5px;
                    margin: 0;
                }

                .neyba-login-heading h2 {
                    font-size: 27px;
                }

                .neyba-login-options {
                    font-size: 12px;
                }
            }




            /* =========================================
       LOGIN FOOTER POSITIONING
    ========================================= */

    .neyba-login-bottom {
        margin-top: 65px;
        padding-bottom: 12px;
        text-align: center;
    }

    /* Mobile spacing */
    @media (max-width: 650px) {
        .neyba-login-bottom {
            margin-top: 65px;
            padding-bottom: 8px;
        }
    }
        </style>

        <div class="neyba-login-page">

            <div class="neyba-login-container">

                {{-- LEFT BRANDING PANEL --}}
                <section class="neyba-login-brand-panel">

                    <div class="neyba-login-brand-content">

                        <a href="{{ route('home') }}" class="neyba-login-brand">
                            <img src="{{ asset('images/brand/neyba-logo.png') }}" alt="NEYBA logo">
                            <h2>NEYBA</h2>
                        </a>

                        <span class="neyba-login-eyebrow">YOUR COMMUNITY. YOUR INFORMATION.</span>

                        <h1>Know what's happening around you.</h1>

                        <p class="neyba-login-intro">
                            Stay informed, share local updates, and connect with
                            the people and information that matter in your community.
                        </p>

                        <div class="neyba-login-features">

                            <div class="neyba-login-feature">
                                <div class="neyba-login-feature-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <strong>Local updates</strong>
                                    <span>Discover what's happening around your area.</span>
                                </div>
                            </div>

                            <div class="neyba-login-feature">
                                <div class="neyba-login-feature-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div>
                                    <strong>Community reports</strong>
                                    <span>Share information and keep others informed.</span>
                                </div>
                            </div>

                            <div class="neyba-login-feature">
                                <div class="neyba-login-feature-icon">
                                    <i class="bi bi-broadcast"></i>
                                </div>
                                <div>
                                    <strong>Stay connected</strong>
                                    <span>Access important information from your area.</span>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="neyba-login-brand-footer">
                        Your local intelligence platform.
                    </div>

                </section>


                {{-- RIGHT LOGIN FORM --}}
                <section class="neyba-login-form-panel">

                    <div class="neyba-login-form-content">

                        {{-- MOBILE BRAND --}}
                        <a href="{{ route('home') }}"
                           class="neyba-login-mobile-brand text-decoration-none">

                            <img src="{{ asset('images/brand/neyba-logo.png') }}" alt="NEYBA logo">
                            <h2>NEYBA</h2>

                        </a>

                        <div class="neyba-login-heading">
                            <h2>Welcome back!</h2>
                            <p>Sign in to your NEYBA account to continue.</p>
                        </div>


                        {{-- SUCCESS MESSAGE --}}
                        @if (session('status'))
                            <div class="alert alert-success neyba-login-alert">
                                {{ session('status') }}
                            </div>
                        @endif


                        {{-- VALIDATION ERRORS --}}
                        @if ($errors->any())
                            <div class="alert alert-danger neyba-login-alert">
                                {{ $errors->first() }}
                            </div>
                        @endif


                        <form method="POST" action="{{ route('login.store') }}">
                            @csrf

                            {{-- EMAIL --}}
                            <div class="neyba-login-field">

                                <label for="email">Email address</label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="neyba-login-input"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email address"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >

                            </div>


                            {{-- PASSWORD --}}
                            <div class="neyba-login-field">

                                <label for="password">Password</label>

                                <div class="neyba-login-input-wrap">

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="neyba-login-input"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="neyba-password-toggle"
                                        id="togglePassword"
                                        aria-label="Show password"
                                    >
                                        <i class="bi bi-eye" id="passwordEye"></i>
                                    </button>

                                </div>

                            </div>


                            {{-- LOGIN OPTIONS --}}
                            <div class="neyba-login-options">

                                <label class="neyba-login-remember">
                                    <input
                                        type="checkbox"
                                        name="remember"
                                        value="1"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >
                                    <span>Remember me</span>
                                </label>

                                <a href="{{ route('password.setup.recovery') }}"
                                   class="neyba-login-link">
                                    Forgot password?
                                </a>

                            </div>


                            {{-- SUBMIT --}}
                            <button type="submit" class="neyba-login-submit">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Sign In
                            </button>

                        </form>


                        {{-- REGISTRATION --}}
                        <div class="neyba-login-register">

                            Don't have an account?

                            <a href="{{ route('register') }}">
                                Join NEYBA
                            </a>

                        </div>


                        <div class="neyba-login-bottom">
                            © {{ date('Y') }} NEYBA. All rights reserved.
                        </div>

                    </div>

                </section>

            </div>

        </div>


        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggleButton = document.getElementById('togglePassword');
                const passwordInput = document.getElementById('password');
                const passwordEye = document.getElementById('passwordEye');

                if (toggleButton && passwordInput && passwordEye) {
                    toggleButton.addEventListener('click', function () {
                        const isPassword = passwordInput.type === 'password';

                        passwordInput.type = isPassword ? 'text' : 'password';

                        passwordEye.classList.toggle('bi-eye', !isPassword);
                        passwordEye.classList.toggle('bi-eye-slash', isPassword);

                        toggleButton.setAttribute(
                            'aria-label',
                            isPassword ? 'Hide password' : 'Show password'
                        );
                    });
                }
            });
        </script>
        @endpush

@endsection
