
@extends('layouts.app')

@section('title', 'My Profile - NEYBA')

@section('content')

<main class="container py-4 neyba-profile-page">

    {{-- PAGE HEADING --}}
    <section class="profile-page-heading mb-4">
        <div>
            <span class="profile-eyebrow">YOUR ACCOUNT</span>
            <h2>My Profile</h2>
            <p>Manage your personal information and account details.</p>
        </div>
    </section>


    {{-- SUCCESS MESSAGE --}}
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('status') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="row g-4">

        {{-- PROFILE SIDEBAR --}}
        <div class="col-lg-4">

            <section class="profile-overview-card">

                <div class="profile-avatar-large">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>

                <h4>{{ $user->name }}</h4>

                <p>{{ $user->email }}</p>

                @if($user->hasVerifiedEmail())
                    <span class="profile-verification-badge">
                        <i class="bi bi-patch-check-fill"></i>
                        Verified account
                    </span>
                @else
                    <span class="profile-unverified-badge">
                        <i class="bi bi-exclamation-circle"></i>
                        Email not verified
                    </span>
                @endif

                <div class="profile-joined">
                    <i class="bi bi-calendar3"></i>
                    Member since {{ $user->created_at->format('M Y') }}
                </div>

                <div class="profile-overview-divider"></div>

                <div class="profile-mini-stat">
                    <span>Reports submitted</span>
                    <strong>{{ number_format($stats['total_reports']) }}</strong>
                </div>

                <div class="profile-mini-stat">
                    <span>Verified reports</span>
                    <strong>{{ number_format($stats['verified_reports']) }}</strong>
                </div>

                <div class="profile-mini-stat">
                    <span>Community responses</span>
                    <strong>{{ number_format($stats['community_responses']) }}</strong>
                </div>

            </section>

        </div>


        {{-- PROFILE INFORMATION --}}
        <div class="col-lg-8">

            <section class="profile-information-card">

                <div class="profile-card-heading">
                    <div>
                        <h4>Personal Information</h4>
                        <p>Update the personal information associated with your account.</p>
                    </div>

                    <span class="profile-heading-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </span>
                </div>


                <form method="POST" action="{{ route('profile.update') }}">

                    @csrf
                    @method('PATCH')

                    {{-- FULL NAME --}}
                    <div class="profile-form-group">

                        <label for="name">Full Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Enter your full name"
                            minlength="2"
                            maxlength="255"
                            required
                        >

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>


                    {{-- EMAIL ADDRESS --}}
                    <div class="profile-form-group">

                        <label for="email">Email Address</label>

                        <div class="profile-readonly-field">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                value="{{ $user->email }}"
                                readonly
                                disabled
                            >

                            @if($user->hasVerifiedEmail())
                                <i class="bi bi-patch-check-fill text-success"></i>
                            @endif

                        </div>

                        <small class="profile-field-hint">
                            Your email address cannot be changed from this page.
                        </small>

                    </div>


                    {{-- SUBMIT --}}
                    <div class="profile-form-actions">

                        <button type="submit" class="profile-save-btn">
                            <i class="bi bi-check2"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </section>


            {{-- ACCOUNT INFORMATION --}}
            <section class="profile-information-card mt-4">

                <div class="profile-card-heading">
                    <div>
                        <h4>Account Information</h4>
                        <p>Details about your NEYBA account.</p>
                    </div>

                    <span class="profile-heading-icon">
                        <i class="bi bi-shield-check"></i>
                    </span>
                </div>


                <div class="profile-account-row">
                    <div>
                        <strong>Account status</strong>
                        <small>Your account registration status</small>
                    </div>

                    <span class="profile-status-active">
                        <i class="bi bi-check-circle-fill"></i>
                        Active
                    </span>
                </div>


                <div class="profile-account-row">
                    <div>
                        <strong>Email verification</strong>
                        <small>Verification of your email address</small>
                    </div>

                    @if($user->hasVerifiedEmail())
                        <span class="profile-status-active">
                            Verified
                        </span>
                    @else
                        <span class="profile-status-warning">
                            Not verified
                        </span>
                    @endif
                </div>


                <div class="profile-account-row">
                    <div>
                        <strong>Two-factor authentication</strong>
                        <small>Additional protection for your account</small>
                    </div>

                    @if($user->two_factor_confirmed_at)
                        <span class="profile-status-active">
                            Enabled
                        </span>
                    @else
                        <span class="profile-status-neutral">
                            Not enabled
                        </span>
                    @endif
                </div>


                <div class="profile-account-row">
                    <div>
                        <strong>Account created</strong>
                        <small>Your registration date</small>
                    </div>

                    <span class="profile-account-date">
                        {{ $user->created_at->format('M d, Y') }}
                    </span>
                </div>

            </section>

        </div>

    </div>

</main>

@endsection
