
@extends('layouts.app')

@section('title', $category->name . ' Updates - NEYBA')

@section('content')

<main class="container py-4">

    <section class="welcome-section mb-4">
        <h2>
            <i class="bi bi-{{ $category->icon ?? 'grid' }} me-2"></i>
            {{ $category->name }}
        </h2>

        <p>Explore community updates related to {{ strtolower($category->name) }} across Lagos.</p>
    </section>

    <section class="reports-section mb-4">

        <div class="section-heading">
            <h4>{{ $category->name }} Reports</h4>
            <span class="text-muted small">
                {{ $reports->total() }} report(s)
            </span>
        </div>

        @forelse($reports as $report)

            <a href="{{ route('reports.show', $report) }}"
               class="report-card mb-3 text-decoration-none text-reset d-flex">

                <div class="report-icon">
                    <i class="bi bi-{{ $category->icon ?? 'grid' }}"></i>
                </div>

                <div class="report-details">

                    <h6>{{ $report->title }}</h6>

                    <p>
                        {{ $report->neighbourhood?->name ?? 'Unknown neighbourhood' }},
                        {{ $report->neighbourhood?->lga?->name ?? 'Lagos' }}
                    </p>

                    <small>
                        {{ ucfirst($report->condition ?? 'Update reported') }}
                        &bull;
                        {{ $report->reported_at?->diffForHumans() }}
                    </small>

                    <div class="mt-2">
                        @include('pages.browse.partials.verification-badge', ['report' => $report])
                    </div>

                </div>

            </a>

        @empty

            <div class="report-card">
                <div class="report-icon">
                    <i class="bi bi-broadcast"></i>
                </div>
                <div class="report-details">
                    <h6>No reports in this category yet</h6>
                    <p>Community updates will appear here when available.</p>
                </div>
            </div>

        @endforelse

        <div class="mt-3">
            {{ $reports->links() }}
        </div>

    </section>

</main>

@endsection
