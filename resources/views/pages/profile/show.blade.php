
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

        {{-- =====================================
             PROFILE SIDEBAR
        ====================================== --}}
        <div class="col-lg-4">

            <section class="profile-overview-card">

                {{-- PROFILE PHOTO --}}
                <div class="profile-photo-wrapper">

                    @if($user->profile_photo_url)
                        <img
                            src="{{ $user->profile_photo_url }}"
                            alt="{{ $user->name }}'s profile picture"
                            class="profile-avatar-large profile-avatar-image"
                        >
                    @else
                        <div class="profile-avatar-large">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                </div>

                <h4>{{ $user->name }}</h4>

                <p>{{ $user->email }}</p>

                {{-- PHOTO UPLOAD FORM --}}
                <form
                    method="POST"
                    action="{{ route('profile.photo.update') }}"
                    enctype="multipart/form-data"
                    class="profile-photo-form"
                >
                    @csrf

                    <label
                        for="profile_photo"
                        class="profile-photo-upload-btn"
                    >
                        <i class="bi bi-camera"></i>

                        {{ $user->profile_photo_path ? 'Change Photo' : 'Upload Photo' }}
                    </label>

                    <input
                        type="file"
                        name="profile_photo"
                        id="profile_photo"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="d-none"
                        required
                    >

                    {{-- OPEN PHOTO EDITOR --}}
                    <div
                        id="profilePhotoPreviewContainer"
                        class="mt-3 d-none"
                    >
                        <button
                            type="button"
                            class="profile-save-btn mt-2"
                            data-bs-toggle="modal"
                            data-bs-target="#profilePhotoCropModal"
                        >
                            <i class="bi bi-crop"></i>
                            Crop and position photo
                        </button>
                    </div>

                    <small class="profile-field-hint d-block mt-2">
                        JPG, PNG or WebP. Maximum size: 2 MB.
                    </small>

                    @error('profile_photo')
                        <small class="text-danger d-block mt-2">
                            {{ $message }}
                        </small>
                    @enderror

                </form>

                {{-- REMOVE PHOTO --}}
                @if($user->profile_photo_path)

                    <form
                        method="POST"
                        action="{{ route('profile.photo.remove') }}"
                        class="mt-2"
                        onsubmit="return confirm('Are you sure you want to remove your profile picture?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="profile-photo-remove-btn"
                        >
                            <i class="bi bi-trash3"></i>
                            Remove Photo
                        </button>
                    </form>

                @endif

                {{-- EMAIL STATUS --}}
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

        {{-- =====================================
             PROFILE INFORMATION
        ====================================== --}}
        <div class="col-lg-8">

            {{-- PERSONAL INFORMATION --}}
            <section class="profile-information-card">

                <div class="profile-card-heading">
                    <div>
                        <h4>Personal Information</h4>
                        <p>
                            Update the personal information associated with your account.
                        </p>
                    </div>

                    <span class="profile-heading-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </span>
                </div>

                <form
                    method="POST"
                    action="{{ route('profile.update') }}"
                >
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
                            <small class="text-danger">
                                {{ $message }}
                            </small>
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

                        <button
                            type="submit"
                            class="profile-save-btn"
                        >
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

                {{-- ACCOUNT STATUS --}}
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

                {{-- EMAIL VERIFICATION --}}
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

                {{-- TWO-FACTOR AUTHENTICATION --}}
                <div class="profile-account-row">
                    <div>
                        <strong>Two-factor authentication</strong>
                        <small>Additional protection for your account</small>
                    </div>

                    @if($user->hasTwoFactorEnabled())
                        <span class="profile-status-active">
                            <i class="bi bi-shield-check"></i>
                            Enabled
                        </span>
                    @else
                        <span class="profile-status-neutral">
                            Not enabled
                        </span>
                    @endif
                </div>

                {{-- ACCOUNT CREATED --}}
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

            {{-- ACCOUNT SECURITY --}}
            <section class="profile-information-card mt-4">

                <div class="profile-card-heading">
                    <div>
                        <h4>Account Security</h4>
                        <p>
                            Protect your NEYBA account against unauthorized access.
                        </p>
                    </div>

                    <span class="profile-heading-icon">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                </div>

                <div class="profile-account-row">

                    <div>
                        <strong>Two-factor authentication</strong>

                        <small>
                            Manage your authenticator app and recovery codes.
                        </small>
                    </div>

                    <a
                        href="{{ route('profile.security') }}"
                        class="profile-save-btn text-decoration-none"
                    >
                        <i class="bi bi-gear"></i>
                        Manage
                    </a>

                </div>

            </section>

        </div>

    </div>

</main>


{{-- =========================================
     PROFILE PHOTO CROP EDITOR
========================================= --}}

<div
    class="modal fade"
    id="profilePhotoCropModal"
    tabindex="-1"
    aria-labelledby="profilePhotoCropTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- MODAL HEADER --}}
            <div class="modal-header">

                <h5 class="modal-title" id="profilePhotoCropTitle">
                    <i class="bi bi-crop me-2"></i>
                    Edit profile picture
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            {{-- MODAL BODY --}}
            <div class="modal-body">

                <p class="text-muted small">
                    Drag your image to position it. Resize the selection
                    to choose how your profile picture should appear.
                </p>

                <div
                    id="profileCropperStage"
                    class="profile-cropper-stage"
                ></div>

                {{-- ZOOM CONTROLS --}}
                <div class="d-flex justify-content-center gap-2 mt-3">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="profileCropZoomOut"
                        aria-label="Zoom out"
                    >
                        <i class="bi bi-zoom-out"></i>
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="profileCropZoomIn"
                        aria-label="Zoom in"
                    >
                        <i class="bi bi-zoom-in"></i>
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="profileCropReset"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>

                </div>

            </div>

            {{-- MODAL FOOTER --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="profile-save-btn"
                    id="profileCropSave"
                >
                    <i class="bi bi-check2"></i>
                    Apply and upload
                </button>

            </div>

        </div>

    </div>
</div>

@endsection
