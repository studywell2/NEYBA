
@extends('layouts.app')

@section('title', $neighbourhood->name . ' Community Updates - NEYBA')

@section('content')

<main class="container py-4 neighbourhood-page">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="{{ route('explore.index') }}">Explore</a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ route('lgas.show', $lga->slug) }}">
                    {{ $lga->name }}
                </a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                {{ $neighbourhood->name }}
            </li>
        </ol>
    </nav>

    {{-- NEIGHBOURHOOD HEADER --}}
    <section class="welcome-section mb-4">

        <span class="text-primary small fw-semibold">
            <i class="bi bi-geo-alt-fill me-1"></i>
            NEIGHBOURHOOD UPDATES
        </span>

        <h2 class="mt-2">
            {{ $neighbourhood->name }}
        </h2>

        <p>
            Community updates and local information from
            {{ $neighbourhood->name }}, {{ $lga->name }}.
        </p>

        <a href="{{ route('lgas.show', $lga->slug) }}"
           class="btn btn-light border btn-sm mt-2">
            <i class="bi bi-arrow-left me-1"></i>
            View all {{ $lga->name }} updates
        </a>

    </section>


    {{-- REPORT STATISTICS --}}
    <section class="pulse-section mb-4">

        <div class="section-heading">
            <h4>Local Activity</h4>
            <span class="text-muted small">
                This neighbourhood
            </span>
        </div>

        <div class="row g-3">

            <div class="col-6">
                <div class="pulse-card h-100">
                    <i class="bi bi-broadcast text-primary"></i>

                    <h4 class="fw-bold mt-2">
                        {{ number_format($reports->total()) }}
                    </h4>

                    <small class="text-muted">
                        Public reports
                    </small>
                </div>
            </div>

            <div class="col-6">
                <div class="pulse-card h-100">
                    <i class="bi bi-patch-check-fill text-success"></i>

                    <h4 class="fw-bold mt-2">
                        {{ number_format(
                            $reports->getCollection()->where(
                                'verification_status',
                                'community_verified'
                            )->count()
                        ) }}
                    </h4>

                    <small class="text-muted">
                        Verified on this page
                    </small>
                </div>
            </div>

        </div>

        <small class="text-muted d-block mt-2">
            Verified count above covers the currently displayed page of reports.
        </small>

    </section>


    {{-- COMMUNITY REPORTS --}}
    <section class="reports-section mb-4">

        <div class="section-heading">

            <h4>Community Reports</h4>

            <span class="text-muted small">
                {{ $reports->total() }} report(s)
            </span>

        </div>

        @forelse($reports as $report)

            <a href="{{ route('reports.show', $report) }}"
               class="report-card mb-3 text-decoration-none text-reset d-flex">

                <div class="report-icon">
                    <i class="bi bi-{{ $report->category?->icon ?? 'geo-alt' }}"></i>
                </div>

                <div class="report-details">

                    <h6>{{ $report->title }}</h6>

                    <p>
                        {{ $neighbourhood->name }},
                        {{ $lga->name }}
                    </p>

                    <small>
                        {{ ucfirst($report->condition ?? 'Update reported') }}
                        &bull;
                        {{ $report->reported_at?->diffForHumans() }}
                    </small>

                    <div class="mt-2">
                        @include(
                            'pages.browse.partials.verification-badge',
                            ['report' => $report]
                        )
                    </div>

                </div>

            </a>

        @empty

            <div class="report-card">

                <div class="report-icon">
                    <i class="bi bi-broadcast"></i>
                </div>

                <div class="report-details">

                    <h6>No community reports yet</h6>

                    <p>
                        There are no recent public reports for
                        {{ $neighbourhood->name }}.
                    </p>

                </div>

            </div>

        @endforelse

        <div class="mt-3">
            {{ $reports->links() }}
        </div>

    </section>


    {{-- QUICK REPORT --}}
    <section class="quick-report">

        <div>
            <h5>What's happening in {{ $neighbourhood->name }}?</h5>

            <p>
                Share a useful update with your neighbours.
            </p>
        </div>

        <a href="{{ auth()->check() ? route('reports.create') : route('login') }}"
           class="neyba-button text-decoration-none">

            <i class="bi bi-plus-lg"></i>
            Report

        </a>

    </section>

</main>

@endsection
