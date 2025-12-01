@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Half Day Rule' : 'Create Half Day Rule' }}
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Half Day Rule' : 'Create Half Day Rule' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('half-day-rules') }}">Half Day Rules</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Half Day Rule' : 'Create Half Day Rule' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('half-day-rules') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Half Day Rules
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Create Half Day Rule Form -->
    <div class="row">
        <div class="col-xl-12">
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('cloned_data'))
                <div class="alert alert-info d-flex align-items-center mb-3">
                    <i class="ti ti-info-circle me-2"></i>
                    <span>You are cloning a half day rule. Please review and modify the details as needed before creating.</span>
                </div>
            @endif

            <form action="{{ route('half-day-rules.store') }}" method="POST">
                @csrf

                <!-- Card 1: Half Day Rule Information -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">{{ session('cloned_data') ? 'Cloned Half Day Rule Information' : 'Half Day Rule Information' }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Half Day Rule Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror"
                                           name="code" value="{{ old('code', session('cloned_data.code')) }}" placeholder="Enter code" required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="1" {{ old('status', session('cloned_data.status', 1)) == '1' ? 'selected' : '' }}>Active</option>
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
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              name="description" rows="3" placeholder="Enter description">{{ old('description', session('cloned_data.description')) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Work Hr Less Than (Minutes)</label>
                                    <input type="number" class="form-control @error('work_hr_less_than_minutes') is-invalid @enderror"
                                           name="work_hr_less_than_minutes" value="{{ old('work_hr_less_than_minutes', session('cloned_data.work_hr_less_than_minutes', 0)) }}" placeholder="Enter minutes" min="0">
                                    @error('work_hr_less_than_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Allow Single Punch</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="single_punch_allowed" value="1"
                                               {{ old('single_punch_allowed', session('cloned_data.single_punch_allowed')) ? 'checked' : '' }}>
                                        <label class="form-check-label">Enable for single punch</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Late Coming Settings -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Late Coming Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Late Coming Minutes</label>
                                    <input type="number" class="form-control @error('late_coming_minutes') is-invalid @enderror"
                                           name="late_coming_minutes" value="{{ old('late_coming_minutes', session('cloned_data.late_coming_minutes', 0)) }}" placeholder="Enter minutes" min="0">
                                    @error('late_coming_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">No. of Late In (Month)</label>
                                    <input type="number" step="0.1" class="form-control @error('no_of_late') is-invalid @enderror"
                                           name="no_of_late" value="{{ old('no_of_late', session('cloned_data.no_of_late')) }}" placeholder="Enter number" min="0">
                                    @error('no_of_late')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Consecutive Late Coming</label>
                                    <input type="number" class="form-control @error('consecutive_late_coming') is-invalid @enderror"
                                           name="consecutive_late_coming" value="{{ old('consecutive_late_coming', session('cloned_data.consecutive_late_coming')) }}" placeholder="Enter number" min="0">
                                    @error('consecutive_late_coming')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Ignore Month End Late</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="ignore_month_end_late" value="1"
                                               {{ old('ignore_month_end_late', session('cloned_data.ignore_month_end_late')) ? 'checked' : '' }}>
                                        <label class="form-check-label">Ignore month end late</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Early Going Settings -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title">Early Going Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Early Going Minutes</label>
                                    <input type="number" class="form-control @error('early_going_minutes') is-invalid @enderror"
                                           name="early_going_minutes" value="{{ old('early_going_minutes', session('cloned_data.early_going_minutes', 0)) }}" placeholder="Enter minutes" min="0">
                                    @error('early_going_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">No. of Early In (Month)</label>
                                    <input type="number" step="0.1" class="form-control @error('no_of_early') is-invalid @enderror"
                                           name="no_of_early" value="{{ old('no_of_early', session('cloned_data.no_of_early')) }}" placeholder="Enter number" min="0">
                                    @error('no_of_early')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Consecutive Early Going</label>
                                    <input type="number" step="0.1" class="form-control @error('consecutive_early_going') is-invalid @enderror"
                                           name="consecutive_early_going" value="{{ old('consecutive_early_going', session('cloned_data.consecutive_early_going')) }}" placeholder="Enter number" min="0">
                                    @error('consecutive_early_going')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Ignore Month End Early</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="ignore_month_end_early" value="1"
                                               {{ old('ignore_month_end_early', session('cloned_data.ignore_month_end_early')) ? 'checked' : '' }}>
                                        <label class="form-check-label">Ignore month end early</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('half-day-rules') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Half Day Rule' : 'Create Half Day Rule' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- /Create Half Day Rule Form -->
</div>
@endsection
