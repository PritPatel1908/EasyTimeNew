@extends('bash')
@push('meta_title')
    Edit Shift
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Edit Shift</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('shifts') }}">Shifts</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Shift</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('shifts') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Shifts
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Shift Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Shift Information</h5>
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

                    <form action="{{ route('shifts.update', $shift->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @php
                            $locationSelections = old('location_ids', is_array($shift->location_id) ? $shift->location_id : []);
                            $companySelections = old('company_ids', is_array($shift->company_id) ? $shift->company_id : []);
                            // Format cutoff_time for display (remove leading zeros from hours)
                            $cutoffTimeDisplay = '';
                            if ($shift->cutoff_time) {
                                if (is_object($shift->cutoff_time)) {
                                    $cutoffTimeDisplay = $shift->cutoff_time->format('H:i');
                                } else {
                                    $parts = explode(':', $shift->cutoff_time);
                                    if (count($parts) >= 2) {
                                        $hours = (int)$parts[0];
                                        $minutes = $parts[1];
                                        $cutoffTimeDisplay = $hours . ':' . $minutes;
                                    }
                                }
                            }
                            $cutoffTimeDisplay = old('cutoff_time', $cutoffTimeDisplay);
                        @endphp
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Shift Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', $shift->name) }}" placeholder="Enter shift name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Shift Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror"
                                       name="code" value="{{ old('code', $shift->code) }}" placeholder="Enter shift code" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label d-block">Set Cut-off</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="cutoff-toggle" name="set_cutoff" value="1"
                                           {{ old('set_cutoff', $shift->set_cutoff) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cutoff-toggle">Enable cut-off time</label>
                                </div>
                                <div class="mt-2" id="cutoff-time-wrapper" style="display: {{ old('set_cutoff', $shift->set_cutoff) ? 'block' : 'none' }};">
                                    <label class="form-label">Cut-off Time</label>
                                    <input type="text" class="form-control @error('cutoff_time') is-invalid @enderror"
                                           name="cutoff_time" id="cutoff-time-input"
                                           placeholder="e.g., 45:00, 55:00"
                                           pattern="[0-9]{1,3}:[0-5][0-9]"
                                           value="{{ $cutoffTimeDisplay }}">
                                    <small class="form-text text-muted">Format: MM:SS or HH:MM (e.g., 45:00, 55:00)</small>
                                    @error('cutoff_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label d-block">Night Shift</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="night-shift-toggle" name="is_night_shift" value="1"
                                           {{ old('is_night_shift', $shift->is_night_shift) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="night-shift-toggle">Enable night shift</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="1" {{ old('status', $shift->status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $shift->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Associated Locations</label>
                                <select class="select2" multiple="multiple" name="location_ids[]" id="location-select-all">
                                    <option value="all" class="select-all-option">Select All</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}"
                                                {{ in_array($location->id, $locationSelections) ? 'selected' : '' }}>
                                            {{ $location->name }} ({{ $location->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Select locations associated with this shift</small>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-12">
                                <label class="form-label">Associated Companies</label>
                                <select class="select2" multiple="multiple" name="company_ids[]" id="company-select">
                                    <option value="all" class="select-all-option">Select All</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}"
                                                data-location-ids="{{ $company->locations?->pluck('id')->implode(',') }}"
                                                {{ in_array($company->id, $companySelections) ? 'selected' : '' }}>
                                            {{ $company->name }} ({{ $company->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Companies can be filtered based on selected locations</small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-semibold mb-3">Timing Configuration</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">In Time</label>
                                <input type="time" step="60" name="in_time" class="form-control @error('in_time') is-invalid @enderror"
                                       value="{{ old('in_time', $shift->in_time ? $shift->in_time->format('H:i') : '') }}">
                                @error('in_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Out Time</label>
                                <input type="time" step="60" name="out_time" class="form-control @error('out_time') is-invalid @enderror"
                                       value="{{ old('out_time', $shift->out_time ? $shift->out_time->format('H:i') : '') }}">
                                @error('out_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">First Half End</label>
                                <input type="time" step="60" name="first_half_end_time" class="form-control @error('first_half_end_time') is-invalid @enderror"
                                       value="{{ old('first_half_end_time', $shift->first_half_end_time ? $shift->first_half_end_time->format('H:i') : '') }}">
                                @error('first_half_end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Second Half Start</label>
                                <input type="time" step="60" name="second_half_start_time" class="form-control @error('second_half_start_time') is-invalid @enderror"
                                       value="{{ old('second_half_start_time', $shift->second_half_start_time ? $shift->second_half_start_time->format('H:i') : '') }}">
                                @error('second_half_start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label">Break Start</label>
                                <input type="time" step="60" name="break_start_time" class="form-control @error('break_start_time') is-invalid @enderror"
                                       value="{{ old('break_start_time', $shift->brack_start_time ? $shift->brack_start_time->format('H:i') : '') }}">
                                @error('break_start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Break End</label>
                                <input type="time" step="60" name="break_end_time" class="form-control @error('break_end_time') is-invalid @enderror"
                                       value="{{ old('break_end_time', $shift->brack_end_time ? $shift->brack_end_time->format('H:i') : '') }}">
                                @error('break_end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Auto From</label>
                                <input type="time" step="60" name="auto_from" class="form-control @error('auto_from') is-invalid @enderror"
                                       value="{{ old('auto_from', $shift->auto_from ? $shift->auto_from->format('H:i') : '') }}">
                                @error('auto_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Auto To</label>
                                <input type="time" step="60" name="auto_to" class="form-control @error('auto_to') is-invalid @enderror"
                                       value="{{ old('auto_to', $shift->auto_to ? $shift->auto_to->format('H:i') : '') }}">
                                @error('auto_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('shifts') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>Update Shift
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Create Shift Form -->
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({ placeholder: 'Select options', allowClear: true, width: '100%' });

        // Handle Select All functionality for Locations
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

        // Handle Select All functionality for Companies
        $('#company-select').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                const allCompanyIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allCompanyIds.push($(this).val());
                    }
                });
                $(this).val(allCompanyIds).trigger('change');
            }
        });

        function filterCompaniesByLocations() {
            const selectedLocationIds = ($('select[name="location_ids[]"]').val() || []).map(id => parseInt(id, 10));
            const $companySelect = $('#company-select');
            const previouslySelected = $companySelect.val() || [];

            // Show/hide options based on data-location-ids
            $companySelect.find('option').each(function() {
                if ($(this).val() === 'all') return; // Skip the "Select All" option
                const data = $(this).attr('data-location-ids');
                const companyLocationIds = (data ? data.split(',').filter(Boolean).map(n => parseInt(n, 10)) : []);

                // If no locations selected, show all
                if (selectedLocationIds.length === 0) {
                    $(this).prop('disabled', false).show();
                    return;
                }

                // Show if company has any of the selected locations
                const hasMatch = companyLocationIds.some(id => selectedLocationIds.includes(id));
                if (hasMatch) {
                    $(this).prop('disabled', false).show();
                } else {
                    $(this).prop('disabled', true).prop('selected', false).hide();
                }
            });

            // Refresh Select2 to apply changes
            $companySelect.trigger('change.select2');
        }

        // Initial filter in case locations are preselected (clone/old input)
        filterCompaniesByLocations();

        // On locations change
        $('select[name="location_ids[]"]').on('change', filterCompaniesByLocations);

        // Remove "all" option from form submission if present
        $('form').on('submit', function() {
            $('#location-select-all, #company-select').each(function() {
                let selected = $(this).val() || [];
                selected = selected.filter(id => id !== 'all');
                $(this).val(selected);
            });
        });

        const $cutoffToggle = $('#cutoff-toggle');
        const $cutoffWrapper = $('#cutoff-time-wrapper');
        const updateCutoffState = () => {
            const isEnabled = $cutoffToggle.is(':checked');
            if (isEnabled) {
                $cutoffWrapper.slideDown(200);
            } else {
                $cutoffWrapper.slideUp(200);
            }
        };
        updateCutoffState();
        $cutoffToggle.on('change', updateCutoffState);
    });
</script>
@endpush
