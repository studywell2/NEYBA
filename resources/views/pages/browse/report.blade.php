
@extends('layouts.app')

@section('title', $report->title . ' - NEYBA')

@section('content')

@php
    $isVerified = $report->verification_status === 'community_verified';
    $isDisputed = $report->verification_status === 'disputed';
    $needsInvestigation = (bool) $report->needs_investigation;
    $isOwner = auth()->check() && auth()->id() === $report->user_id;

    $isExpired = $report->expires_at && $report->expires_at->isPast();

    $canRespond = auth()->check()
        && !$isOwner
        && $report->visibility === 'public'
        && $report->status !== 'rejected'
        && !$isExpired;
@endphp

<main class="container py-4 neyba-report-page">

    {{-- BREADCRUMB --}}
    <nav class="report-breadcrumb mb-3" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <i class="bi bi-chevron-right"></i>
        <span>Community report</span>
    </nav>

    {{-- REPORT HEADER --}}
    <section class="report-hero mb-4">

        <div class="report-hero-content">

            <div class="report-hero-top">

                <span class="report-category-label">
                    <i class="bi bi-{{ $report->category?->icon ?? 'broadcast' }}"></i>
                    {{ $report->category?->name ?? 'Community report' }}
                </span>

                @include('pages.browse.partials.verification-badge', [
                    'report' => $report
                ])

            </div>

            <h1>{{ $report->title }}</h1>

            <div class="report-location-line">
                <i class="bi bi-geo-alt-fill"></i>

                <span>
                    {{ $report->neighbourhood?->name ?? 'Unknown neighbourhood' }},
                    {{ $report->neighbourhood?->lga?->name ?? 'Lagos' }}, Lagos
                </span>
            </div>

            <div class="report-meta-line">

                <span>
                    <i class="bi bi-clock"></i>
                    Reported {{ $report->reported_at?->diffForHumans() }}
                </span>

                <span class="report-meta-dot">•</span>

                <span>
                    <i class="bi bi-eye"></i>
                    Community report
                </span>

            </div>

        </div>

    </section>


    <div class="row g-4">

        {{-- MAIN CONTENT --}}
        <div class="col-lg-8">

            {{-- REPORT IMAGES --}}
            @if($report->images->isNotEmpty())

                <section class="report-panel report-gallery-panel mb-4">

                    <div class="report-panel-heading">

                        <div>
                            <h4>Report photos</h4>
                            <p>Images shared by the reporter</p>
                        </div>

                        <span class="report-image-count">
                            <i class="bi bi-images"></i>
                            {{ $report->images->count() }}
                        </span>

                    </div>

                    <div class="report-image-grid">

                        @foreach($report->images as $image)

                            <a
                                href="{{ asset('storage/' . $image->image_path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="report-image-link"
                                aria-label="Open report image"
                            >

                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="Photo attached to {{ $report->title }}"
                                    loading="lazy"
                                >

                                <span class="report-image-overlay">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </span>

                            </a>

                        @endforeach

                    </div>

                </section>

            @endif


            {{-- DESCRIPTION --}}
            <section class="report-panel mb-4">

                <div class="report-panel-heading">

                    <div>
                        <h4>What's happening?</h4>
                        <p>Details provided with this community report</p>
                    </div>

                    <span class="report-heading-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </span>

                </div>

                <div class="report-description">
                    {{ $report->description ?: 'No additional description was provided.' }}
                </div>

            </section>


            {{-- COMMUNITY VERIFICATION --}}
            <section class="report-panel mb-4">

                <div class="report-panel-heading">

                    <div>
                        <h4>Community verification</h4>
                        <p>
                            Help the community understand whether this update is accurate
                        </p>
                    </div>

                    <span class="report-heading-icon">
                        <i class="bi bi-shield-check"></i>
                    </span>

                </div>


                {{-- VERIFICATION STATUS --}}
                <div class="verification-status-banner
                    {{ $isVerified ? 'is-verified' : ($isDisputed ? 'is-disputed' : 'is-unverified') }}">

                    <div class="verification-status-icon">

                        @if($isVerified)

                            <i class="bi bi-patch-check-fill"></i>

                        @elseif($isDisputed)

                            <i class="bi bi-exclamation-triangle-fill"></i>

                        @else

                            <i class="bi bi-clock-history"></i>

                        @endif

                    </div>

                    <div>

                        <strong>

                            @if($isVerified)

                                Community verified

                            @elseif($isDisputed)

                                Community disputed

                            @else

                                Awaiting community verification

                            @endif

                        </strong>

                        <p>

                            @if($isVerified)

                                Community members have confirmed this update.

                            @elseif($isDisputed)

                                This report has received significant conflicting feedback and requires further investigation.

                            @else

                                This report has not yet received enough community verification.

                            @endif

                        </p>

                    </div>

                </div>


                {{-- INVESTIGATION NOTICE --}}
                @if($needsInvestigation)

                    <div class="report-investigation-notice mt-3">

                        <div class="report-investigation-icon">
                            <i class="bi bi-shield-exclamation"></i>
                        </div>

                        <div>
                            <strong>Community investigation in progress</strong>

                            <p>
                                This report has received three or more disputes.
                                NEYBA has flagged it for further investigation.
                                Additional community responses are still welcome.
                            </p>
                        </div>

                    </div>

                @endif


                {{-- COMMUNITY STATISTICS --}}
                <div class="row g-3 mt-2">

                    <div class="col-6">

                        <div class="community-stat-card confirmation-stat">

                            <div class="community-stat-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <strong>
                                {{ number_format($report->confirmation_count) }}
                            </strong>

                            <span>Confirmations</span>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="community-stat-card dispute-stat">

                            <div class="community-stat-icon">
                                <i class="bi bi-exclamation-circle-fill"></i>
                            </div>

                            <strong>
                                {{ number_format($report->dispute_count) }}
                            </strong>

                            <span>Disputes</span>

                        </div>

                    </div>

                </div>


                {{-- COMMUNITY RESPONSE --}}
                <div class="community-response mt-4">

                    <h5>Have you experienced this?</h5>

                    <p>
                        Your response helps other people in this community make informed decisions.
                    </p>


                    {{-- SUCCESS MESSAGE --}}
                    @if(session('status'))

                        <div class="alert alert-success small">
                            {{ session('status') }}
                        </div>

                    @endif


                    {{-- VALIDATION MESSAGE --}}
                    @if($errors->has('type'))

                        <div class="alert alert-warning small">
                            {{ $errors->first('type') }}
                        </div>

                    @endif


                    @auth

                        {{-- REPORT OWNER --}}
                        @if($isOwner)

                            <div class="report-owner-notice">

                                <i class="bi bi-info-circle"></i>

                                <span>
                                    You submitted this report, so you cannot confirm or dispute it.
                                </span>

                            </div>


                        {{-- USER HAS ALREADY RESPONDED --}}
                        @elseif($userResponse)

                            <div class="previous-response-card
                                {{ $userResponse->type === 'confirm'
                                    ? 'previous-confirmation'
                                    : 'previous-dispute' }}">

                                <div class="previous-response-icon">

                                    @if($userResponse->type === 'confirm')

                                        <i class="bi bi-check-circle-fill"></i>

                                    @else

                                        <i class="bi bi-exclamation-circle-fill"></i>

                                    @endif

                                </div>

                                <div class="previous-response-content">

                                    <strong>

                                        @if($userResponse->type === 'confirm')

                                            You confirmed this report

                                        @else

                                            You disputed this report

                                        @endif

                                    </strong>

                                    <small>
                                        Your response was submitted
                                        {{ $userResponse->created_at->diffForHumans() }}.
                                    </small>

                                    @if($userResponse->comment)

                                        <p>{{ $userResponse->comment }}</p>

                                    @endif

                                    <span class="response-recorded-label">
                                        <i class="bi bi-shield-check"></i>
                                        Response recorded
                                    </span>

                                </div>

                            </div>


                        {{-- REPORT IS NOT ACCEPTING RESPONSES --}}
                        @elseif(
                            $report->visibility !== 'public' ||
                            $report->status === 'rejected' ||
                            $isExpired
                        )

                            <div class="report-owner-notice">

                                <i class="bi bi-info-circle"></i>

                                <span>
                                    This report is currently not accepting community responses.
                                </span>

                            </div>


                        {{-- USER CAN RESPOND --}}
                        @else

                            <form
                                method="POST"
                                action="{{ route('reports.confirmations.store', $report) }}"
                            >

                                @csrf

                                <div class="response-options">

                                    {{-- CONFIRM --}}
                                    <label class="response-option response-confirm">

                                        <input
                                            type="radio"
                                            name="type"
                                            value="confirm"
                                            required
                                            {{ old('type') === 'confirm' ? 'checked' : '' }}
                                        >

                                        <span class="response-option-content">

                                            <i class="bi bi-check-circle-fill"></i>

                                            <span>
                                                <strong>Confirm report</strong>
                                                <small>I've experienced this too</small>
                                            </span>

                                        </span>

                                    </label>


                                    {{-- DISPUTE --}}
                                    <label class="response-option response-dispute">

                                        <input
                                            type="radio"
                                            name="type"
                                            value="dispute"
                                            required
                                            {{ old('type') === 'dispute' ? 'checked' : '' }}
                                        >

                                        <span class="response-option-content">

                                            <i class="bi bi-exclamation-circle-fill"></i>

                                            <span>
                                                <strong>Dispute report</strong>
                                                <small>This information may be inaccurate</small>
                                            </span>

                                        </span>

                                    </label>

                                </div>


                                {{-- OPTIONAL COMMENT --}}
                                <div class="mt-3">

                                    <label
                                        for="communityComment"
                                        class="form-label"
                                    >
                                        Additional comment
                                        <span class="text-muted">(Optional)</span>
                                    </label>

                                    <textarea
                                        id="communityComment"
                                        name="comment"
                                        class="form-control report-comment-input"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Share more information with your community..."
                                    >{{ old('comment') }}</textarea>

                                </div>


                                <button type="submit" class="neyba-button mt-3">

                                    Submit response

                                    <i class="bi bi-arrow-right ms-2"></i>

                                </button>

                            </form>

                        @endif


                    @else

                        {{-- GUEST USER --}}
                        <div class="report-login-prompt">

                            <div>
                                <strong>Join the conversation</strong>

                                <p>
                                    Sign in to confirm or dispute this community report.
                                </p>
                            </div>

                            <a href="{{ route('login') }}" class="neyba-button">
                                Sign in
                            </a>

                        </div>

                    @endauth

                </div>

            </section>

        </div>


        {{-- SIDEBAR --}}
        <div class="col-lg-4">


            {{-- REPORT DETAILS --}}
            <section class="report-panel report-sidebar-panel mb-4">

                <h4>Report details</h4>


                <div class="report-detail-item">

                    <span class="report-detail-icon">
                        <i class="bi bi-grid"></i>
                    </span>

                    <div>
                        <small>Category</small>
                        <strong>
                            {{ $report->category?->name ?? 'Community report' }}
                        </strong>
                    </div>

                </div>


                <div class="report-detail-item">

                    <span class="report-detail-icon">
                        <i class="bi bi-activity"></i>
                    </span>

                    <div>
                        <small>Current condition</small>
                        <strong>
                            {{ ucfirst($report->condition ?? 'Update reported') }}
                        </strong>
                    </div>

                </div>


                <div class="report-detail-item">

                    <span class="report-detail-icon">
                        <i class="bi bi-geo-alt"></i>
                    </span>

                    <div>
                        <small>Neighbourhood</small>
                        <strong>
                            {{ $report->neighbourhood?->name ?? 'Unknown' }}
                        </strong>
                    </div>

                </div>


                <div class="report-detail-item">

                    <span class="report-detail-icon">
                        <i class="bi bi-map"></i>
                    </span>

                    <div>
                        <small>Local Government</small>
                        <strong>
                            {{ $report->neighbourhood?->lga?->name ?? 'Lagos' }}
                        </strong>
                    </div>

                </div>


                <div class="report-detail-item">

                    <span class="report-detail-icon">
                        <i class="bi bi-calendar-event"></i>
                    </span>

                    <div>
                        <small>Date reported</small>
                        <strong>
                            {{ $report->reported_at?->format('M d, Y') }}
                        </strong>
                    </div>

                </div>


                @if($report->expires_at)

                    <div class="report-detail-item">

                        <span class="report-detail-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </span>

                        <div>
                            <small>Report expiry</small>
                            <strong>
                                {{ $report->expires_at->format('M d, Y h:i A') }}
                            </strong>
                        </div>

                    </div>

                @endif

            </section>


            {{-- REPORT FRESHNESS --}}
            @if($report->expires_at)

                <section class="report-expiry-card mb-4">

                    <i class="bi bi-info-circle-fill"></i>

                    <div>

                        <strong>Report freshness</strong>

                        <p>

                            @if($report->expires_at->isFuture())

                                This report is scheduled to expire
                                {{ $report->expires_at->diffForHumans() }}.

                            @else

                                This report has passed its expiry time.

                            @endif

                        </p>

                    </div>

                </section>

            @endif


            {{-- BACK TO HOMEPAGE --}}
            <a
                href="{{ route('home') }}"
                class="report-back-link"
            >

                <i class="bi bi-arrow-left"></i>

                Back to NEYBA homepage

            </a>

        </div>

    </div>

</main>

@endsection
