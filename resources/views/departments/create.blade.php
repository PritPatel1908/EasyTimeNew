@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Department' : 'Create Department' }}
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Department' : 'Create Department' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('departments') }}">Departments</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Department' : 'Create Department' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('departments') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Departments
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Department Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ session('cloned_data') ? 'Cloned Department Information' : 'Department Information' }}</h5>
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
                            <span>You are cloning a department. Please review and modify the details as needed before creating.</span>
                        </div>
                    @endif

                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Department Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', session('cloned_data.name')) }}" placeholder="Enter department name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Department Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', session('cloned_data.code')) }}" placeholder="Enter department code" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email', session('cloned_data.email')) }}" placeholder="Enter email address">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="1" {{ old('status', session('cloned_data.status')) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', session('cloned_data.status')) == '0' ? 'selected' : '' }}>Inactive</option>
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
                                    <small class="form-text text-muted">Select locations associated with this department</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Companies</label>
                                    <select class="select2" multiple="multiple" name="company_ids[]" id="company-select">
                                        <option value="all" class="select-all-option">Select All</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}"
                                                    data-location-ids="{{ $company->locations?->pluck('id')->implode(',') }}"
                                                    {{ in_array($company->id, old('company_ids', session('cloned_data.company_ids', []))) ? 'selected' : '' }}>
                                                {{ $company->name }} ({{ $company->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select companies associated with this department</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('departments') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Department' : 'Create Department' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Create Department Form -->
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
    });
</script>
@endpush
