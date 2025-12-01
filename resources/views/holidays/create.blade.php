@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Holiday' : 'Create Holiday' }}
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Holiday' : 'Create Holiday' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('holidays') }}">Holidays</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Holiday' : 'Create Holiday' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('holidays') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Holidays
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Holiday Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ session('cloned_data') ? 'Cloned Holiday Information' : 'Holiday Information' }}</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('cloned_data'))
                        <div class="alert alert-info d-flex align-items-center">
                            <i class="ti ti-info-circle me-2"></i>
                            <span>You are cloning a holiday. Please review and modify the details as needed before creating.</span>
                        </div>
                    @endif

                    <form action="{{ route('holidays.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Holiday Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', session('cloned_data.name')) }}" placeholder="Enter holiday name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date') is-invalid @enderror"
                                           name="date" value="{{ old('date', session('cloned_data.date')) }}" required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="1" {{ old('status', session('cloned_data.status', 1)) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', session('cloned_data.status', 1)) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Locations</label>
                                    <select class="select2" multiple="multiple" name="location_ids[]" id="location-select-all">
                                        <option value="all" class="select-all-option">Select All</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}"
                                                    {{ in_array($location->id, old('location_ids', session('cloned_data.location_ids', []))) ? 'selected' : '' }}>
                                                {{ $location->name }} ({{ $location->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select locations associated with this holiday</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Categories</label>
                                    <select class="select2" multiple="multiple" name="category_ids[]" id="category-select-all">
                                        <option value="all" class="select-all-option">Select All</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    {{ in_array($category->id, old('category_ids', session('cloned_data.category_ids', []))) ? 'selected' : '' }}>
                                                {{ $category->name }} ({{ $category->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select categories associated with this holiday</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Shifts</label>
                                    <select class="select2" multiple="multiple" name="shift_ids[]" id="shift-select-all">
                                        <option value="all" class="select-all-option">Select All</option>
                                        @foreach($shifts as $shift)
                                            <option value="{{ $shift->id }}"
                                                    {{ in_array($shift->id, old('shift_ids', session('cloned_data.shift_ids', []))) ? 'selected' : '' }}>
                                                {{ $shift->name }} ({{ $shift->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select shifts associated with this holiday</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('holidays') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Holiday' : 'Create Holiday' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Create Holiday Form -->
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2 for locations
        const $locationSelect = $('#location-select-all').select2({
            placeholder: 'Select locations',
            allowClear: true,
            width: '100%'
        });

        // Initialize Select2 for categories
        const $categorySelect = $('#category-select-all').select2({
            placeholder: 'Select categories',
            allowClear: true,
            width: '100%'
        });

        // Initialize Select2 for shifts
        const $shiftSelect = $('#shift-select-all').select2({
            placeholder: 'Select shifts',
            allowClear: true,
            width: '100%'
        });

        // Handle Select All functionality for locations
        $('#location-select-all').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                const allLocationIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allLocationIds.push($(this).val());
                    }
                });
                $(this).val(allLocationIds).trigger('change');
            }
        });

        // Handle Select All functionality for categories
        $('#category-select-all').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                const allCategoryIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allCategoryIds.push($(this).val());
                    }
                });
                $(this).val(allCategoryIds).trigger('change');
            }
        });

        // Handle Select All functionality for shifts
        $('#shift-select-all').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                const allShiftIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allShiftIds.push($(this).val());
                    }
                });
                $(this).val(allShiftIds).trigger('change');
            }
        });

        // Remove "all" option from form submission if present
        $('form').on('submit', function() {
            const $selectAll = $('#location-select-all, #category-select-all, #shift-select-all');
            $selectAll.each(function() {
                let selected = $(this).val() || [];
                selected = selected.filter(id => id !== 'all');
                $(this).val(selected);
            });
        });
    });
</script>
@endpush

