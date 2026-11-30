@extends('layouts.app')

@section('title', 'Report an Update - NEYBA')

@section('content')

    <div class="container py-4 py-lg-5">

        {{-- PAGE INTRODUCTION --}}
        <section class="report-page-intro mb-4">

            <div class="report-back-wrapper">
                <a href="{{ route('home') }}" class="report-back-button">
                    <span class="report-back-icon">
                        <i class="bi bi-arrow-left"></i>
                    </span>
                    <span>Back to dashboard</span>
                </a>
            </div>

            <div class="report-title-wrapper">

                <div class="report-eyebrow">
                    <span class="report-eyebrow-icon">
                        <i class="bi bi-broadcast-pin"></i>
                    </span>
                    COMMUNITY CONTRIBUTION
                </div>

                <h1>Report an Update</h1>

                <p>
                    Share what's happening around your neighbourhood.
                    Help your community stay informed and make better everyday decisions.
                </p>

            </div>

        </section>

        {{-- REPORT FORM AND SIDEBAR --}}
        <div class="row g-4">

            {{-- MAIN FORM --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-md-4">

                        <form id="reportForm"method="POST"
                                action="{{ route('reports.store') }}"
                                enctype="multipart/form-data"
                            >

                                @csrf

                                {{-- SUCCESS MESSAGE --}}
                                @if(session('status'))
                                    <div class="alert alert-success rounded-3 mb-4">
                                        <i class="bi bi-check-circle-fill me-2"></i>
                                        {{ session('status') }}
                                    </div>
                                @endif

                                {{-- VALIDATION ERRORS --}}
                                @if($errors->any())
                                    <div class="alert alert-danger rounded-3 mb-4">

                                        <strong>
                                            Please correct the following errors:
                                        </strong>

                                        <ul class="mb-0 mt-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>

                                    </div>
                                @endif

                                {{-- CATEGORY --}}
                                <div class="mb-4">

                                    <h5 class="fw-bold mb-1">
                                        1. What are you reporting?
                                    </h5>

                                    <p class="text-muted small mb-3">
                                        Select one category for this report.
                                    </p>

                                    <div class="row g-3">

                                        @foreach($categories as $category)

                                            <div class="col-6 col-md-4">

                                                <label class="report-category-option w-100">

                                                    <input
                                                        type="radio"
                                                        name="report_category_id"
                                                        value="{{ $category->id }}"
                                                        required
                                                        {{ old('report_category_id') == $category->id ? 'checked' : '' }}
                                                    >

                                                    <span class="report-category-card">

                                                        <i class="bi bi-{{ $category->icon }} fs-3"></i>

                                                        <span class="fw-semibold d-block mt-2">
                                                            {{ $category->name }}
                                                        </span>

                                                    </span>

                                                </label>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                                <hr class="my-4">

                                {{-- LOCATION --}}
                                <div class="mb-4">

                                    <h5 class="fw-bold mb-1">
                                        2. Where is it happening?
                                    </h5>

                                    <p class="text-muted small mb-3">
                                        Select the location where the situation was observed.
                                    </p>

                                    <div class="mb-3">

                                        <label for="lga_id" class="form-label fw-semibold">
                                            Local Government Area
                                        </label>

                                        <select
                                            id="lga_id"
                                            name="lga_id"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">Select an LGA</option>

                                            @foreach($lgas as $lga)

                                                <option
                                                    value="{{ $lga->id }}"
                                                    {{ old('lga_id') == $lga->id ? 'selected' : '' }}
                                                >
                                                    {{ $lga->name }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label for="neighbourhood_id" class="form-label fw-semibold">
                                            Neighbourhood
                                        </label>

                                        <select
                                            id="neighbourhood_id"
                                            name="neighbourhood_id"
                                            class="form-select"
                                            required
                                            disabled
                                        >

                                            <option value="">
                                                Select an LGA first
                                            </option>

                                        </select>

                                    </div>

                                </div>

                                <hr class="my-4">

                                {{-- REPORT DETAILS --}}
                                <div class="mb-4">

                                    <h5 class="fw-bold mb-1">
                                        3. Report details
                                    </h5>

                                    <p class="text-muted small mb-3">
                                        Describe what you observed.
                                    </p>

                                    <div class="mb-3">

                                        <label for="title" class="form-label fw-semibold">
                                            Report title
                                        </label>

                                        <input
                                            type="text"
                                            id="title"
                                            name="title"
                                            class="form-control"
                                            maxlength="150"
                                            value="{{ old('title') }}"
                                            placeholder="e.g. Power outage in Ikeja"
                                            required
                                        >

                                    </div>

                                    <div class="mb-3">

                                        <label for="condition" class="form-label fw-semibold">
                                            Current condition
                                        </label>

                                        <select
                                            id="condition"
                                            name="condition"
                                            class="form-select"
                                            required
                                        >

                                            <option value="">Select condition</option>

                                            <option value="available" {{ old('condition') === 'available' ? 'selected' : '' }}>
                                                Available
                                            </option>

                                            <option value="unavailable" {{ old('condition') === 'unavailable' ? 'selected' : '' }}>
                                                Unavailable
                                            </option>

                                            <option value="disrupted" {{ old('condition') === 'disrupted' ? 'selected' : '' }}>
                                                Disrupted
                                            </option>

                                            <option value="restored" {{ old('condition') === 'restored' ? 'selected' : '' }}>
                                                Restored
                                            </option>

                                            <option value="busy" {{ old('condition') === 'busy' ? 'selected' : '' }}>
                                                Busy
                                            </option>

                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label for="description" class="form-label fw-semibold">
                                            Description
                                        </label>

                                        <textarea
                                            id="description"
                                            name="description"
                                            class="form-control"
                                            rows="4"
                                            maxlength="2000"
                                            placeholder="Tell the community what is happening..."
                                        >{{ old('description') }}</textarea>

                                    </div>

                                </div>

                                <hr class="my-4">

                                {{-- PHOTO UPLOAD --}}
                                <div class="mb-4">

                                    <h5 class="fw-bold mb-1">
                                        4. Add photos
                                    </h5>

                                    <p class="text-muted small mb-3">
                                        Photos are optional but can help others understand your update.
                                    </p>

                                    <label for="images" class="report-upload-area w-100">

                                        <i class="bi bi-cloud-arrow-up fs-1"></i>

                                        <span class="d-block fw-semibold mt-2">
                                            Choose photos
                                        </span>

                                        <span class="text-muted small">
                                            JPG, PNG or WEBP. Maximum 5MB each. Up to 5 photos.
                                        </span>

                                    </label>

                                    <input
                                        type="file"
                                        id="images"
                                        name="images[]"
                                        class="d-none"
                                        accept="image/jpeg,image/png,image/webp"
                                        multiple
                                    >

                                    <div id="imagePreview" class="row g-2 mt-2"></div>

                                </div>

                                {{-- SUBMIT --}}
                                <div class="d-grid d-md-flex justify-content-md-end">

                                    <button
                                        type="submit"
                                        id="submitReportButton"
                                        class="btn btn-primary px-4 py-2 rounded-3"
                                    >

                                        Submit report

                                        <i class="bi bi-arrow-right ms-2"></i>

                                    </button>

                                </div>

                                <p class="text-muted small mt-3 mb-0">

                                    Please share accurate information. Reports may be reviewed
                                    and confirmed by other community members.

                                </p>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- INFORMATION SIDEBAR --}}
                <div class="col-lg-4 report-sidebar">

                    {{-- COMMUNITY CARD --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3">

                        <div class="card-body p-4">

                            <div class="report-info-icon mb-3">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>

                            <h5 class="fw-bold">
                                Help your community
                            </h5>

                            <p class="text-muted small mb-0">

                                Your local updates help people understand what's happening
                                around them and plan their day better.

                            </p>

                        </div>

                    </div>

                    {{-- SUBMISSION GUIDELINES --}}
                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-body p-4">

                            <h6 class="fw-bold mb-3">
                                Before submitting
                            </h6>

                            <ul class="list-unstyled small text-muted mb-0">

                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Make sure your information is accurate.
                                </li>

                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Select the correct neighbourhood.
                                </li>

                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Add a photo when it helps explain the situation.
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Avoid sharing private or sensitive information.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

@endsection

@push('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const lgaSelect = document.getElementById('lga_id');
            const neighbourhoodSelect = document.getElementById('neighbourhood_id');
            const imageInput = document.getElementById('images');
            const imagePreview = document.getElementById('imagePreview');
            const reportForm = document.getElementById('reportForm');
            const submitButton = document.getElementById('submitReportButton');

            const previousLga = @json(old('lga_id'));
            const previousNeighbourhood = @json(old('neighbourhood_id'));

            // LOAD NEIGHBOURHOODS
            async function loadNeighbourhoods(lgaId, selectedNeighbourhood = null) {

                neighbourhoodSelect.innerHTML =
                    '<option value="">Loading neighbourhoods...</option>';

                neighbourhoodSelect.disabled = true;

                if (!lgaId) {

                    neighbourhoodSelect.innerHTML =
                        '<option value="">Select an LGA first</option>';

                    return;
                }

                try {

                    const response = await fetch(
                        `/lgas/${encodeURIComponent(lgaId)}/neighbourhoods`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Unable to load neighbourhoods.');
                    }

                    const neighbourhoods = await response.json();

                    neighbourhoodSelect.innerHTML =
                        '<option value="">Select a neighbourhood</option>';

                    if (neighbourhoods.length === 0) {

                        neighbourhoodSelect.innerHTML =
                            '<option value="">No neighbourhoods available yet</option>';

                        return;
                    }

                    neighbourhoods.forEach(function (neighbourhood) {

                        const option = document.createElement('option');

                        option.value = neighbourhood.id;
                        option.textContent = neighbourhood.name;

                        if (String(neighbourhood.id) === String(selectedNeighbourhood)) {
                            option.selected = true;
                        }

                        neighbourhoodSelect.appendChild(option);

                    });

                    neighbourhoodSelect.disabled = false;

                } catch (error) {

                    neighbourhoodSelect.innerHTML =
                        '<option value="">Unable to load neighbourhoods</option>';

                    console.error(error);

                }

            }

            lgaSelect.addEventListener('change', function () {

                loadNeighbourhoods(this.value);

            });

            // RESTORE LOCATION AFTER VALIDATION ERROR
            if (previousLga) {
                loadNeighbourhoods(previousLga, previousNeighbourhood);
            }

            // IMAGE PREVIEW AND VALIDATION
            imageInput.addEventListener('change', function () {

                imagePreview.innerHTML = '';

                const files = Array.from(this.files);

                if (files.length > 5) {

                    alert('You can upload a maximum of 5 photos.');

                    this.value = '';
                    return;

                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                const invalidFiles = files.filter(function (file) {

                    return file.size > 5 * 1024 * 1024 ||
                        !allowedTypes.includes(file.type);

                });

                if (invalidFiles.length > 0) {

                    alert(
                        'One or more images are invalid. Please select JPG, PNG or WEBP images under 5MB each.'
                    );

                    this.value = '';
                    imagePreview.innerHTML = '';

                    return;

                }

                files.forEach(function (file) {

                    const reader = new FileReader();

                    reader.onload = function (event) {

                        const wrapper = document.createElement('div');

                        wrapper.className = 'col-4 col-md-3';

                        const image = document.createElement('img');

                        image.src = event.target.result;
                        image.alt = 'Selected report photo';
                        image.className = 'img-fluid rounded-3';

                        image.style.height = '100px';
                        image.style.width = '100%';
                        image.style.objectFit = 'cover';

                        wrapper.appendChild(image);

                        imagePreview.appendChild(wrapper);

                    };

                    reader.readAsDataURL(file);

                });

            });

            // PREVENT DOUBLE SUBMISSION
            reportForm.addEventListener('submit', function () {

                if (!reportForm.checkValidity()) {
                    return;
                }

                submitButton.disabled = true;

                submitButton.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2"
                        aria-hidden="true"></span>
                    Submitting report...
                `;

            });

        });
    </script>

@endpush
