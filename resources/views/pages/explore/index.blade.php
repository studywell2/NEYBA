@extends('layouts.app')

@section('title', 'Explore - NEYBA')

@section('content')

            <main class="container py-4 explore-page">

                {{-- PAGE HEADER --}}
                <section class="mb-4">
                    <span class="text-primary fw-semibold small">
                        <i class="bi bi-compass me-1"></i>
                        DISCOVER YOUR SURROUNDINGS
                    </span>

                    <h2 class="fw-bold mt-2 mb-1">Explore NEYBA</h2>

                    <p class="text-muted mb-0">
                        Discover what's happening across neighbourhoods and communities.
                    </p>
                </section>


                {{-- SEARCH --}}
                <section class="mb-4">
                    <form action="{{ route('explore.index') }}" method="GET">
                        <div class="input-group explore-search">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input
                                type="search"
                                name="q"
                                class="form-control border-start-0"
                                placeholder="Search reports, categories or locations..."
                                value="{{ request('q') }}"
                            >

                            <button class="btn btn-primary px-4" type="submit">
                                Search
                            </button>
                        </div>
                    </form>
                </section>


                {{-- CATEGORIES --}}
                <section class="mb-5">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Browse Categories</h5>
                            <p class="text-muted small mb-0">
                                Explore updates by topic.
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">

                        @forelse($categories as $category)

                            <div class="col-6 col-md-4 col-lg-3">

                                <a
                                    href="{{ route('categories.show', $category->slug) }}"
                                    class="text-decoration-none text-dark"
                                >
                                    <div class="explore-category-card h-100">

                                        <div class="explore-category-icon">
                                            <i class="bi bi-{{ $category->icon ?? 'grid' }}"></i>
                                        </div>

                                        <h6 class="fw-semibold mb-1">
                                            {{ $category->name }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $category->reports_count }}
                                            {{ Str::plural('report', $category->reports_count) }}
                                        </small>

                                    </div>
                                </a>

                            </div>

                        @empty

                            <div class="col-12">
                                <div class="report-card">
                                    <p class="text-muted mb-0">
                                        No active categories are available yet.
                                    </p>
                                </div>
                            </div>

                        @endforelse

                    </div>

                </section>



        {{-- LOCATION DISCOVERY --}}
        <section class="mb-5">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">Discover Locations</h5>
                <p class="text-muted small mb-0">
                    Explore updates from different areas.
                </p>
            </div>

            {{-- Location Search --}}
            <form action="{{ route('explore.index') }}" method="GET" class="mb-3">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <input type="hidden" name="lga" value="{{ request('lga') }}">
                <input type="hidden" name="neighbourhood" value="{{ request('neighbourhood') }}">

                <div class="input-group explore-search">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-geo-alt text-muted"></i>
                    </span>

                    <input
                        type="search"
                        name="location"
                        class="form-control border-start-0"
                        placeholder="Search neighbourhood or LGA..."
                        value="{{ request('location') }}"
                    >

                    <button class="btn btn-primary" type="submit">
                        Search
                    </button>
                </div>
            </form>

            <div class="row g-3">

                @forelse($neighbourhoods as $neighbourhood)

                    <div class="col-12 col-md-6">

                        <a
                            href="{{ route('neighbourhoods.show', [
            'lga' => $neighbourhood->lga->slug,
            'neighbourhood' => $neighbourhood->slug
        ]) }}"
                            class="text-decoration-none text-dark">

                            <div class="explore-location-card">

                                <div class="explore-location-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <div class="flex-grow-1">

                                    <h6 class="fw-semibold mb-1">
                                        {{ $neighbourhood->name }}
                                    </h6>

                                    <small class="text-muted">
                                        {{ $neighbourhood->lga?->name ?? 'Location' }}
                                    </small>

                                </div>

                                <div class="text-end">
                                    <span class="fw-semibold small">
                                        {{ $neighbourhood->reports_count }}
                                    </span>

                                    <small class="text-muted d-block">
                                        Reports
                                    </small>
                                </div>

                                <i class="bi bi-chevron-right text-muted ms-2"></i>

                            </div>
                        </a>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="report-card">
                            <p class="text-muted mb-0">
                                @if(request('location'))
                                    No neighbourhoods matched your search.
                                @else
                                    No active neighbourhoods are available yet.
                                @endif
                            </p>
                        </div>
                    </div>

                @endforelse

            </div>

        </section>

                {{-- FILTERS --}}
                <section class="mb-4">

                    <div class="mb-3">
                        <h5 class="fw-bold mb-1">Community Reports</h5>
                        <p class="text-muted small mb-0">
                            Find updates from across the community.
                        </p>
                    </div>
    <form action="{{ route('explore.index') }}" method="GET" id="explore-filter-form">

        <input type="hidden" name="q" value="{{ request('q') }}">
        <input type="hidden" name="location" value="{{ request('location') }}">

        <div class="row g-2">

            {{-- CATEGORY --}}
            <div class="col-12 col-md-3">
                <select name="category" class="form-select">
                    <option value="">All categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- LGA --}}
            <div class="col-12 col-md-3">
                <select name="lga" id="explore-lga-filter" class="form-select">
                    <option value="">All LGAs</option>

                    @foreach($lgas as $lga)
                        <option value="{{ $lga->slug }}" @selected(request('lga') === $lga->slug)>
                            {{ $lga->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- NEIGHBOURHOOD --}}
            <div class="col-12 col-md-3">
                <select name="neighbourhood" id="explore-neighbourhood-filter" class="form-select">
                    <option value="">All neighbourhoods</option>

                    @foreach($filterNeighbourhoods as $neighbourhood)
                        <option value="{{ $neighbourhood->id }}" data-lga-slug="{{ $neighbourhood->lga?->slug }}"
                            @selected((string) request('neighbourhood') === (string) $neighbourhood->id)>
                            {{ $neighbourhood->name }} — {{ $neighbourhood->lga?->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ACTIONS --}}
            <div class="col-12 col-md-3 d-flex gap-2">

                <button class="btn btn-primary flex-grow-1" type="submit">
                    <i class="bi bi-funnel me-1"></i>
                    Apply
                </button>

                <a href="{{ route('explore.index') }}" class="btn btn-light border">
                    Reset
                </a>

            </div>

        </div>

    </form>

    <script>
        (function () {
            const lgaFilter = document.getElementById('explore-lga-filter');
            const neighbourhoodFilter = document.getElementById('explore-neighbourhood-filter');

            if (!lgaFilter || !neighbourhoodFilter) return;

            function filterNeighbourhoods(resetInvalidSelection = false) {
                const selectedLga = lgaFilter.value;
                const selectedNeighbourhood = neighbourhoodFilter.value;

                Array.from(neighbourhoodFilter.options).forEach(option => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const matchesLga =
                        !selectedLga || option.dataset.lgaSlug === selectedLga;

                    option.hidden = !matchesLga;
                });

                const selectedOption = neighbourhoodFilter.selectedOptions[0];

                if (
                    resetInvalidSelection &&
                    selectedOption &&
                    selectedOption.value &&
                    selectedOption.hidden
                ) {
                    neighbourhoodFilter.value = '';
                }
            }

            lgaFilter.addEventListener('change', function () {
                filterNeighbourhoods(true);
            });

            filterNeighbourhoods(false);
        })();
    </script>

                </section>


                {{-- REPORT LIST --}}
                <section class="mb-4">

                    @forelse($reports as $report)

                        <a
                            href="{{ route('reports.show', $report) }}"
                            class="text-decoration-none text-dark"
                        >

                            <div class="report-card mb-3">

                                <div class="report-icon">
                                    <i class="bi bi-{{ $report->category?->icon ?? 'geo-alt' }}"></i>
                                </div>

                                <div class="report-details flex-grow-1">

                                    <div class="d-flex justify-content-between gap-2">

                                        <h6 class="fw-semibold">
                                            {{ $report->title }}
                                        </h6>

                                        <small class="text-muted text-nowrap">
                                            {{ $report->reported_at?->diffForHumans() }}
                                        </small>

                                    </div>

                                    <p>
                                        {{ $report->neighbourhood?->name ?? 'Unknown neighbourhood' }}
                                        @if($report->neighbourhood?->lga)
                                            , {{ $report->neighbourhood->lga->name }}
                                        @endif
                                    </p>

                                    <small class="text-muted">
                                        {{ $report->category?->name ?? 'Community update' }}
                                        &bull;
                                        {{ ucfirst($report->condition ?? 'Update reported') }}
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

                        </a>

                    @empty

                        <div class="report-card text-center py-4">

                            <i class="bi bi-search fs-2 text-muted"></i>

                            <h6 class="fw-semibold mt-3">
                                No reports found
                            </h6>

                            <p class="text-muted small mb-0">
                                Try another search or adjust your filters.
                            </p>

                        </div>

                    @endforelse

                    <div class="mt-4">
                        {{ $reports->links() }}
                    </div>

                </section>


                {{-- QUICK REPORT --}}
                <section class="quick-report">

                    <div>
                        <h5>Know something happening?</h5>
                        <p>Share a useful update with your community.</p>
                    </div>

                    <a
                        href="{{ auth()->check() ? route('reports.create') : route('login') }}"
                        class="neyba-button text-decoration-none"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Report
                    </a>

                </section>

            </main>

@endsection
