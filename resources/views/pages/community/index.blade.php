
@extends('layouts.app')

@section('title', 'Community - NEYBA')

@section('content')

<main class="container py-4">

    {{-- HEADER --}}
    <section class="mb-4">
        <span class="text-primary fw-semibold small">
            <i class="bi bi-people-fill me-1"></i>
            YOUR COMMUNITY
        </span>

        <h2 class="fw-bold mt-2 mb-1">Community</h2>

        <p class="text-muted mb-0">
            See how people are working together to keep their communities informed.
        </p>
    </section>

    {{-- COMMUNITY STATISTICS --}}
    <section class="row g-3 mb-4">

        <div class="col-4">
            <div class="pulse-card h-100">
                <i class="bi bi-patch-check-fill text-success"></i>
                <h4 class="fw-bold mt-2">{{ number_format($verifiedReportsCount) }}</h4>
                <small class="text-muted">Verified reports</small>
            </div>
        </div>

        <div class="col-4">
            <div class="pulse-card h-100">
                <i class="bi bi-hand-thumbs-up text-primary"></i>
                <h4 class="fw-bold mt-2">{{ number_format($confirmationCount) }}</h4>
                <small class="text-muted">Confirmations</small>
            </div>
        </div>

        <div class="col-4">
            <div class="pulse-card h-100">
                <i class="bi bi-exclamation-triangle text-warning"></i>
                <h4 class="fw-bold mt-2">{{ number_format($disputeCount) }}</h4>
                <small class="text-muted">Disputes</small>
            </div>
        </div>

    </section>

    {{-- RECENT VERIFIED REPORTS --}}
    <section class="mb-4">

        <div class="section-heading">
            <h4>Community Verified</h4>
            <span class="text-muted small">Trusted community updates</span>
        </div>

        @forelse($recentVerifiedReports as $report)

            <a href="{{ route('reports.show', $report) }}"
               class="text-decoration-none text-dark">

                <div class="report-card mb-3">

                    <div class="report-icon">
                        <i class="bi bi-patch-check-fill text-success"></i>
                    </div>

                    <div class="report-details">

                        <h6>{{ $report->title }}</h6>

                        <p>
                            {{ $report->neighbourhood?->name }}
                            @if($report->neighbourhood?->lga)
                                , {{ $report->neighbourhood->lga->name }}
                            @endif
                        </p>

                        <small class="text-muted">
                            {{ $report->reported_at?->diffForHumans() }}
                        </small>

                        <div class="mt-2">
                            <span class="badge bg-success">
                                <i class="bi bi-patch-check-fill me-1"></i>
                                Community verified
                            </span>
                        </div>

                    </div>

                </div>

            </a>

        @empty

            <div class="report-card">
                <h6>No verified reports yet</h6>
                <p class="text-muted mb-0">
                    Community-verified updates will appear here.
                </p>
            </div>

        @endforelse

    </section>

    {{-- COMMUNITY ACTIVITY --}}
    <section class="mb-4">

        <div class="section-heading">
            <h4>Latest Community Activity</h4>
            <span class="text-muted small">Recent reports</span>
        </div>

        @forelse($reports as $report)

            <a href="{{ route('reports.show', $report) }}"
               class="text-decoration-none text-dark">

                <div class="report-card mb-3">

                    <div class="report-icon">
                        <i class="bi bi-{{ $report->category?->icon ?? 'geo-alt' }}"></i>
                    </div>

                    <div class="report-details">

                        <h6>{{ $report->title }}</h6>

                        <p>
                            {{ $report->neighbourhood?->name }}
                            @if($report->neighbourhood?->lga)
                                , {{ $report->neighbourhood->lga->name }}
                            @endif
                        </p>

                        <small class="text-muted">
                            {{ $report->reported_at?->diffForHumans() }}
                            &bull;
                            {{ number_format($report->confirmation_count) }} confirmations
                            &bull;
                            {{ number_format($report->dispute_count) }} disputes
                        </small>

                        <div class="mt-2">

                            @if($report->verification_status === 'community_verified')
                                <span class="badge bg-success">Community verified</span>
                            @elseif($report->verification_status === 'disputed')
                                <span class="badge bg-warning text-dark">Disputed</span>
                            @else
                                <span class="badge bg-secondary">Unverified</span>
                            @endif

                        </div>

                    </div>

                </div>

            </a>

        @empty

            <div class="report-card">
                <h6>No community activity yet</h6>
                <p class="text-muted mb-0">
                    Reports shared by your community will appear here.
                </p>
            </div>

        @endforelse

        <div class="mt-4">
            {{ $reports->links() }}
        </div>

    </section>

    {{-- CONTRIBUTE --}}
    <section class="quick-report">

        <div>
            <h5>Make a difference</h5>
            <p>Share useful information with your community.</p>
        </div>

        <a href="{{ auth()->check() ? route('reports.create') : route('login') }}"
           class="neyba-button text-decoration-none">
            <i class="bi bi-plus-lg"></i>
            Report
        </a>

    </section>

</main>

@endsection
