@extends('layouts.app')

@section('title', 'Saved Locations | NEYBA')

@section('content')
    <div class="container py-4 py-lg-5">

        {{-- PAGE HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Saved Locations</h3>
                <p class="text-muted mb-0">
                    Manage the neighbourhoods you follow on NEYBA.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('status') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ADD LOCATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-3 p-3 me-3" style="background:#f0eafa;color:#35116F;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Add a Location</h5>
                        <p class="text-muted small mb-0">
                            Save another neighbourhood to follow.
                        </p>
                    </div>
                </div>

                @if ($availableNeighbourhoods->isNotEmpty())

                    <form action="{{ route('saved-locations.store') }}" method="POST">

                        @csrf

                        <div class="row g-3 align-items-end">

                            <div class="col-md-9">
                                <label for="neighbourhood_id" class="form-label fw-semibold">
                                    Select Neighbourhood
                                </label>

                                <select name="neighbourhood_id" id="neighbourhood_id" class="form-select" required>
                                    <option value="">Search for a neighbourhood...</option>

                                    {{-- GROUP NEIGHBOURHOODS BY LGA --}}
                                    @foreach ($groupedNeighbourhoods as $lgaName => $neighbourhoods)

                                        <optgroup label="{{ $lgaName }}">

                                            @foreach ($neighbourhoods as $neighbourhood)

                                                <option value="{{ $neighbourhood->id }}" data-lga="{{ $lgaName }}"
                                                    @selected(old('neighbourhood_id') == $neighbourhood->id)>
                                                    {{ $neighbourhood->name }}
                                                </option>

                                            @endforeach

                                        </optgroup>

                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn text-white w-100" style="background:#35116F;">

                                    <i class="bi bi-plus-lg me-1"></i>
                                    Save Location

                                </button>
                            </div>

                        </div>

                    </form>

                @else

                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        You have saved all currently available neighbourhoods.
                    </div>

                @endif

            </div>
        </div>

        {{-- SAVED LOCATIONS HEADER --}}
        <div class="mb-3">
            <h5 class="fw-bold mb-1">Your Locations</h5>

            <p class="text-muted small mb-0">
                {{ $savedLocations->total() }}
                {{ Str::plural('location', $savedLocations->total()) }} saved
            </p>
        </div>

        {{-- SAVED LOCATIONS LIST --}}
        @forelse ($savedLocations as $savedLocation)

            <div class="card border-0 shadow-sm rounded-4 mb-3">

                <div class="card-body p-3 p-md-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        {{-- LOCATION DETAILS --}}
                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 p-3" style="background:#f0eafa;color:#35116F;">
                                <i class="bi bi-geo-alt-fill fs-4"></i>
                            </div>

                            <div>

                                <div class="d-flex flex-wrap align-items-center gap-2">

                                    <h6 class="fw-bold mb-1">
                                        {{ $savedLocation->neighbourhood->name }}
                                    </h6>

                                    {{-- PREFERRED LOCATION BADGE --}}
                                    @if ($savedLocation->is_default)

                                        <span class="badge rounded-pill" style="background:#e9f7ef;color:#198754;">

                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Preferred Location

                                        </span>

                                    @endif

                                </div>

                                <p class="text-muted small mb-0">
                                    {{ $savedLocation->neighbourhood->lga->name }}
                                </p>

                            </div>

                        </div>

                        {{-- LOCATION ACTIONS --}}
                        <div class="d-flex flex-wrap gap-2">

                            {{-- SET DEFAULT --}}
                            @unless ($savedLocation->is_default)

                                <form action="{{ route('saved-locations.default', $savedLocation) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-star me-1"></i>
                                        Set as Preferred

                                    </button>

                                </form>

                            @endunless

                            {{-- REMOVE LOCATION --}}
                            <form action="{{ route('saved-locations.destroy', $savedLocation) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to remove this saved location?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">

                                    <i class="bi bi-trash me-1"></i>
                                    Remove

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            {{-- EMPTY STATE --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body text-center py-5">

                    <i class="bi bi-geo-alt display-4" style="color:#35116F;"></i>

                    <h5 class="fw-bold mt-3">
                        No Saved Locations Yet
                    </h5>

                    <p class="text-muted mb-0">
                        Add your first neighbourhood above to start following
                        local updates on NEYBA.
                    </p>

                </div>

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if ($savedLocations->hasPages())

            <div class="mt-4">
                {{ $savedLocations->links() }}
            </div>

        @endif

    </div>
@endsection