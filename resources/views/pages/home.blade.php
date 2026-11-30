
@extends('layouts.app')

@section('title', 'Home - NEYBA')

@section('content')

<main class="container py-4">

    {{-- WELCOME --}}
    <section class="welcome-section mb-4">

        <h2>
            Good morning! 👋
        </h2>

        <p>
            What's happening around you?
        </p>

    </section>


    {{-- LOCAL PULSE --}}
    <section class="pulse-section mb-4">

        <div class="section-heading">

            <h4>Local Pulse</h4>

            <span class="text-muted small">
                Latest community updates
            </span>

        </div>

        <div class="row g-3">

            @foreach($pulseItems as $item)

                <div class="col-4">

                    <div class="pulse-card">

                        <i class="bi bi-{{ $item['icon'] }} 
                            {{ $item['name'] === 'Water' ? 'text-primary' : 'text-success' }}">
                        </i>

                        <h6>
                            {{ $item['name'] }}
                        </h6>

                        <span class="{{ $item['condition_class'] }}">
                            {{ $item['condition'] }}
                        </span>

                        @if($item['report'])

                            <div class="mt-2">

                                <small class="text-muted d-block">
                                    {{ $item['verification'] }}
                                </small>

                                <small class="text-muted">
                                    {{ $item['report']->reported_at?->diffForHumans() }}
                                </small>

                            </div>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    </section>


    {{-- RECENT REPORTS --}}
    <section class="reports-section mb-4">

        <div class="section-heading">

            <h4>Recent Reports</h4>

            <span class="text-muted small">
                Latest community activity
            </span>

        </div>


        @forelse($recentReports as $report)

            <div class="report-card mb-3">

                <div class="report-icon">

                    <i class="bi bi-{{ $report->category?->icon ?? 'geo-alt' }}"></i>

                </div>

                <div class="report-details">

                    <h6>
                        {{ $report->title }}
                    </h6>

                    <p>

                        {{ $report->neighbourhood?->name ?? 'Unknown neighbourhood' }}

                        @if($report->neighbourhood?->lga)
                            , {{ $report->neighbourhood->lga->name }}
                        @endif

                    </p>

                    <small>

                        {{ ucfirst($report->condition ?? 'Update reported') }}

                        &bull;

                        {{ $report->reported_at?->diffForHumans() }}

                    </small>

                    <div class="mt-2">

                        @if($report->verification_status === 'community_verified')

                            <span class="badge bg-success">
                                <i class="bi bi-patch-check-fill me-1"></i>
                                Community verified
                            </span>

                        @elseif($report->verification_status === 'disputed')

                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Disputed
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                <i class="bi bi-clock me-1"></i>
                                Unverified
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="report-card">

                <div class="report-icon">
                    <i class="bi bi-broadcast"></i>
                </div>

                <div class="report-details">

                    <h6>No recent reports yet</h6>

                    <p>
                        Your community's updates will appear here.
                    </p>

                    <small>
                        Be the first to share what's happening around you.
                    </small>

                </div>

            </div>

        @endforelse

    </section>


    {{-- QUICK REPORT --}}
    <section class="quick-report">

        <div>

            <h5>
                What's happening around you?
            </h5>

            <p>
                Share a local update with your community.
            </p>

        </div>

        <a
            href="{{ route('reports.create') }}"
            class="neyba-button text-decoration-none"
        >

            <i class="bi bi-plus-lg"></i>

            Report

        </a>

    </section>

</main>

@endsection
