@extends('layouts.app')

@section('title', 'My Dashboard - NEYBA')

@section('content')

@php
    $hour = now()->hour;

    $greeting = match (true) {
        $hour < 12 => 'Good morning',
        $hour < 17 => 'Good afternoon',
        default => 'Good evening',
    };
@endphp

<main class="container py-4 neyba-dashboard">

    {{-- DASHBOARD WELCOME --}}
    <section class="dashboard-welcome mb-4">

        <div>
            <span class="dashboard-eyebrow">
                YOUR NEYBA SPACE
            </span>

            <h2>
                {{ $greeting }}, {{ explode(' ', trim($user->name))[0] }}! 👋
            </h2>

            <p>
                Here's an overview of your community contributions.
            </p>
        </div>

        <a href="{{ route('reports.create') }}" class="dashboard-create-btn">
            <i class="bi bi-plus-lg"></i>
            Create a report
        </a>

    </section>


    {{-- STATISTICS --}}
    <section class="dashboard-stats mb-4">

        <div class="row g-3">

            {{-- TOTAL REPORTS --}}
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat-card">

                    <div class="dashboard-stat-icon purple">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <h3>{{ number_format($stats['total_reports']) }}</h3>

                    <p>Total reports</p>

                    <small>Reports you've submitted</small>

                </div>
            </div>


            {{-- VERIFIED REPORTS --}}
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat-card">

                    <div class="dashboard-stat-icon green">
                        <i class="bi bi-patch-check"></i>
                    </div>

                    <h3>{{ number_format($stats['verified_reports']) }}</h3>

                    <p>Verified reports</p>

                    <small>Community verified</small>

                </div>
            </div>


            {{-- CONFIRMATIONS RECEIVED --}}
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat-card">

                    <div class="dashboard-stat-icon blue">
                        <i class="bi bi-hand-thumbs-up"></i>
                    </div>

                    <h3>{{ number_format($stats['confirmations_received']) }}</h3>

                    <p>Confirmations</p>

                    <small>Received on your reports</small>

                </div>
            </div>


            {{-- DISPUTES RECEIVED --}}
            <div class="col-6 col-lg-3">
                <div class="dashboard-stat-card">

                    <div class="dashboard-stat-icon orange">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <h3>{{ number_format($stats['disputes_received']) }}</h3>

                    <p>Disputes</p>

                    <small>Received on your reports</small>

                </div>
            </div>

        </div>

    </section>


    {{-- ADDITIONAL CONTRIBUTION STATISTICS --}}
    <section class="dashboard-contribution-summary mb-4">

        <div class="row g-3">

            <div class="col-md-6">

                <div class="dashboard-summary-card">

                    <div class="dashboard-summary-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div>
                        <strong>
                            {{ number_format($stats['pending_reports']) }}
                        </strong>

                        <span>Reports awaiting moderation</span>
                    </div>

                </div>

            </div>


            <div class="col-md-6">

                <div class="dashboard-summary-card">

                    <div class="dashboard-summary-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <strong>
                            {{ number_format($stats['community_responses']) }}
                        </strong>

                        <span>Community responses submitted</span>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- RECENT REPORTS --}}
    <section class="dashboard-reports-section mb-4">

        <div class="dashboard-section-heading">

            <div>
                <h4>My Recent Reports</h4>

                <p>
                    Keep track of the updates you've shared.
                </p>
            </div>

            @if($stats['total_reports'] > 0)

                <span class="dashboard-report-count">
                    {{ $stats['total_reports'] }} reports
                </span>

            @endif

        </div>


        @forelse($recentReports as $report)

            @php
                $isExpired = $report->status === 'expired'
                    || (
                        $report->expires_at
                        && $report->expires_at->isPast()
                    );
            @endphp

            <article class="dashboard-report-card">

                <div class="dashboard-report-icon">
                    <i class="bi bi-{{ $report->category?->icon ?? 'geo-alt' }}"></i>
                </div>


                <div class="dashboard-report-content">

                    <a href="{{ route('reports.show', $report) }}"
                        class="dashboard-report-title">

                        {{ $report->title }}

                    </a>


                    <div class="dashboard-report-location">

                        <i class="bi bi-geo-alt"></i>

                        {{ $report->neighbourhood?->name ?? 'Unknown neighbourhood' }}

                        @if($report->neighbourhood?->lga)
                            , {{ $report->neighbourhood->lga->name }}
                        @endif

                    </div>


                    <div class="dashboard-report-meta">

                        <span>
                            {{ ucfirst(str_replace('_', ' ', $report->condition ?? 'Update reported')) }}
                        </span>

                        <span>•</span>

                        <span>
                            {{ $report->reported_at?->diffForHumans() ?? 'Date unavailable' }}
                        </span>

                    </div>


                    {{-- REPORT STATUS --}}
                    <div class="dashboard-report-badges">

                        {{-- MODERATION STATUS --}}
                        @if($report->status === 'rejected')

                            <span class="dashboard-badge danger">
                                <i class="bi bi-x-circle"></i>
                                Rejected
                            </span>

                        @elseif($isExpired)

                            <span class="dashboard-badge neutral">
                                <i class="bi bi-clock-history"></i>
                                Expired
                            </span>

                        @elseif($report->status === 'verified')

                            <span class="dashboard-badge success">
                                <i class="bi bi-check-circle"></i>
                                Approved
                            </span>

                        @else

                            <span class="dashboard-badge pending">
                                <i class="bi bi-clock"></i>
                                Pending moderation
                            </span>

                        @endif


                        {{-- COMMUNITY VERIFICATION --}}
                        @if($report->verification_status === 'community_verified')

                            <span class="dashboard-badge success">
                                <i class="bi bi-patch-check-fill"></i>
                                Community verified
                            </span>

                        @elseif($report->verification_status === 'disputed')

                            <span class="dashboard-badge warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                Disputed
                            </span>

                        @else

                            <span class="dashboard-badge neutral">
                                <i class="bi bi-hourglass-split"></i>
                                Unverified
                            </span>

                        @endif


                        {{-- INVESTIGATION FLAG --}}
                        @if($report->needs_investigation)

                            <span class="dashboard-badge warning">
                                <i class="bi bi-search"></i>
                                Under investigation
                            </span>

                        @endif

                    </div>

                </div>


                {{-- VIEW REPORT --}}
                <div class="dashboard-report-arrow">

                    <a href="{{ route('reports.show', $report) }}"
                        aria-label="View report">

                        <i class="bi bi-chevron-right"></i>

                    </a>

                </div>

            </article>

        @empty

            {{-- EMPTY STATE --}}
            <div class="dashboard-empty-state">

                <div class="dashboard-empty-icon">
                    <i class="bi bi-broadcast"></i>
                </div>

                <h5>You haven't submitted any reports yet.</h5>

                <p>
                    Help your community stay informed by sharing
                    what's happening around you.
                </p>

                <a href="{{ route('reports.create') }}"
                    class="dashboard-create-btn">

                    <i class="bi bi-plus-lg"></i>
                    Submit your first report

                </a>

            </div>

        @endforelse


        {{-- VIEW ALL REPORTS --}}
        @if($recentReports->isNotEmpty())

            <div class="dashboard-view-all">

                <span>
                    Showing your latest {{ $recentReports->count() }} reports
                </span>

                <a href="{{ route('my-reports.index') }}">
                    View all reports
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        @endif

    </section>


    {{-- COMMUNITY CONTRIBUTION --}}
    <section class="dashboard-community-card">

        <div class="dashboard-community-icon">
            <i class="bi bi-people-fill"></i>
        </div>

        <div class="dashboard-community-content">

            <h5>Your contribution matters.</h5>

            <p>
                Every report, confirmation and community response
                helps people make better decisions about their surroundings.
            </p>

            <a href="{{ route('reports.create') }}">
                Share another community update
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>

</main>

@endsection
