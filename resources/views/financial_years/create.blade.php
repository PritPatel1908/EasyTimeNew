@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Financial Year' : 'Create Financial Year' }}
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Financial Year' : 'Create Financial Year' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('financial_years') }}">Financial Years</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Financial Year' : 'Create Financial Year' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('financial_years') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Financial Years
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Financial Year Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ session('cloned_data') ? 'Cloned Financial Year Information' : 'Financial Year Information' }}</h5>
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
                            <span>You are cloning a financial year. Please review and modify the details as needed before creating.</span>
                        </div>
                    @endif

                    <form action="{{ route('financial_years.store') }}" method="POST">
                        @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                    <label class="form-label">Financial Year Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', session('cloned_data.name')) }}" placeholder="Enter financial year name" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                    <label class="form-label">Financial Year Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ old('code', session('cloned_data.code')) }}" placeholder="Enter financial year code" required>
                                            @error('code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" name="start_date" value="{{ old('start_date', session('cloned_data.start_date')) }}" required>
                                    @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" name="end_date" value="{{ old('end_date', session('cloned_data.end_date')) }}" required>
                                    @error('end_date')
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
                                            <label class="form-label">Associated Locations</label>
                                            <select class="select2" multiple="multiple" name="location_id[]" id="location-select-all">
                                                <option value="all" class="select-all-option">Select All</option>
                                                @foreach(($locations ?? \App\Models\Location::query()->select('id','name','code')->orderBy('name')->get()) as $location)
                                                    <option value="{{ $location->id }}" {{ in_array($location->id, old('location_id', session('cloned_data.location_id', []))) ? 'selected' : '' }}>
                                                        {{ $location->name }} ({{ $location->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                    <small class="form-text text-muted">Select locations associated with this financial year</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Associated Companies</label>
                                            <select class="select2" multiple="multiple" name="company_id[]" id="company-select-all">
                                                <option value="all" class="select-all-option">Select All</option>
                                                @foreach(($companies ?? \App\Models\Company::query()->select('id','name','code')->orderBy('name')->get()) as $company)
                                                    <option value="{{ $company->id }}" {{ in_array($company->id, old('company_id', session('cloned_data.company_id', []))) ? 'selected' : '' }}>
                                                        {{ $company->name }} ({{ $company->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                    <small class="form-text text-muted">Select companies associated with this financial year</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('financial_years') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Financial Year' : 'Create Financial Year' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Create Financial Year Form -->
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
        $('#company-select-all').on('change', function() {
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

        // Remove "all" option from form submission if present
        $('form').on('submit', function() {
            $('#location-select-all, #company-select-all').each(function() {
                let selected = $(this).val() || [];
                selected = selected.filter(id => id !== 'all');
                $(this).val(selected);
            });
        });
    });
</script>
@endpush
