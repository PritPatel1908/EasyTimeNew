@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Location' : 'Create Location' }}
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Location' : 'Create Location' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('locations') }}">Locations</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Location' : 'Create Location' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('locations') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Locations
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Location Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ session('cloned_data') ? 'Cloned Location Information' : 'Location Information' }}</h5>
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
                            <span>You are cloning a location. Please review and modify the details as needed before creating.</span>
                        </div>
                    @endif

                    <form action="{{ route('locations.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" value="{{ old('name', session('cloned_data.name')) }}" placeholder="Enter location name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', session('cloned_data.code')) }}" placeholder="Enter location code" required>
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Latitude</label>
                                    <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror"
                                           name="latitude" value="{{ old('latitude', session('cloned_data.latitude')) }}" placeholder="Enter latitude">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Longitude</label>
                                    <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror"
                                           name="longitude" value="{{ old('longitude', session('cloned_data.longitude')) }}" placeholder="Enter longitude">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Companies</label>
                                    <select class="select2" multiple="multiple" name="company_ids[]" id="company-select-all">
                                        <option value="all" class="select-all-option">Select All</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}"
                                                    {{ in_array($company->id, old('company_ids', session('cloned_data.company_ids', []))) ? 'selected' : '' }}>
                                                {{ $company->name }} ({{ $company->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select companies associated with this location</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('locations') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Location' : 'Create Location' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Create Location Form -->
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2
        const $companySelect = $('#company-select-all').select2({
            placeholder: 'Select companies',
            allowClear: true,
            width: '100%'
        });

        // Handle Select All functionality
        $('#company-select-all').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                // If "Select All" is clicked, select all real options
                const allCompanyIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allCompanyIds.push($(this).val());
                    }
                });
                $(this).val(allCompanyIds).trigger('change');
            }
        });

        // Remove "all" option from form submission if present
        $('form').on('submit', function() {
            const $selectAll = $('#company-select-all');
            let selected = $selectAll.val() || [];
            selected = selected.filter(id => id !== 'all');
            $selectAll.val(selected);
        });
    });
</script>
@endpush
