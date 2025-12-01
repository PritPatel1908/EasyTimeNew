@extends('bash')
@push('meta_title')
    Edit Category
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Edit Category</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories') }}">Categories</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Category</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('categories') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Categories
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Edit Category Form -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Category Information</h5>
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

                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-bs-toggle="tab" href="#tab-basic" role="tab">Basic</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-attendance" role="tab">Attendance</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-shortleave" role="tab">Short Leave</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-holiday" role="tab">Holiday & Week Off</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-coff-leave" role="tab">C-Off & Leave</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#tab-overtime-slabs" role="tab">Overtime Slabs</a>
                            </li>
                        </ul>

                        <div class="tab-content pt-3">
                            <!-- Basic -->
                            <div class="tab-pane fade show active" id="tab-basic" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $category->name) }}" placeholder="Enter category name" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category Code <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ old('code', $category->code) }}" placeholder="Enter category code" required>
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
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $category->email) }}" placeholder="Enter email address">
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
                                                <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Inactive</option>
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
                                                    <option value="{{ $location->id }}" {{ in_array($location->id, old('location_id', (array)($category->location_id ?? []))) ? 'selected' : '' }}>
                                                        {{ $location->name }} ({{ $location->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Select locations associated with this category</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Associated Companies</label>
                                            <select class="select2" multiple="multiple" name="company_id[]" id="company-select-all">
                                                <option value="all" class="select-all-option">Select All</option>
                                                @foreach(($companies ?? \App\Models\Company::query()->select('id','name','code')->orderBy('name')->get()) as $company)
                                                    <option value="{{ $company->id }}" {{ in_array($company->id, old('company_id', (array)($category->company_id ?? []))) ? 'selected' : '' }}>
                                                        {{ $company->name }} ({{ $company->code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Select companies associated with this category</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Attendance -->
                            <div class="tab-pane fade" id="tab-attendance" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Single Punch Allowed (Present)</label>
                                            <input type="hidden" name="single_punch_allowed_present" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('single_punch_allowed_present') is-invalid @enderror" type="checkbox" id="single_punch_allowed_present" name="single_punch_allowed_present" value="1" {{ old('single_punch_allowed_present', $category->single_punch_allowed_present) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="single_punch_allowed_present">Yes</label>
                                            </div>
                                            @error('single_punch_allowed_present')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Single Punch Allowed (Half Day)</label>
                                            <input type="hidden" name="single_punch_allowed_half_day" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('single_punch_allowed_half_day') is-invalid @enderror" type="checkbox" id="single_punch_allowed_half_day" name="single_punch_allowed_half_day" value="1" {{ old('single_punch_allowed_half_day', $category->single_punch_allowed_half_day) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="single_punch_allowed_half_day">Yes</label>
                                            </div>
                                            @error('single_punch_allowed_half_day')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Need Approval for Overtime?</label>
                                            <input type="hidden" name="need_approval_for_overtime" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('need_approval_for_overtime') is-invalid @enderror" type="checkbox" id="need_approval_for_overtime" name="need_approval_for_overtime" value="1" {{ old('need_approval_for_overtime', $category->need_approval_for_overtime) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="need_approval_for_overtime">Yes</label>
                                            </div>
                                            @error('need_approval_for_overtime')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Regular OT Allowed on Week Off?</label>
                                            <input type="hidden" name="regular_ot_on_wo" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('regular_ot_on_wo') is-invalid @enderror" type="checkbox" id="regular_ot_on_wo" name="regular_ot_on_wo" value="1" {{ old('regular_ot_on_wo', $category->regular_ot_on_wo) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="regular_ot_on_wo">Yes</label>
                                            </div>
                                            @error('regular_ot_on_wo')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Skip Overtime Until</label>
                                            <input type="time" class="form-control @error('skip_overtime') is-invalid @enderror" name="skip_overtime" value="{{ old('skip_overtime', $category->skip_overtime) ? \Carbon\Carbon::parse(old('skip_overtime', $category->skip_overtime))->format('H:i') : '' }}">
                                            @error('skip_overtime')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Short Leave -->
                            <div class="tab-pane fade" id="tab-shortleave" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Max Short Leave Minutes / Month</label>
                                            <input type="number" min="0" class="form-control @error('max_short_leave_minutes_per_month') is-invalid @enderror" name="max_short_leave_minutes_per_month" value="{{ old('max_short_leave_minutes_per_month', $category->max_short_leave_minutes_per_month) }}">
                                            @error('max_short_leave_minutes_per_month')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Max Minutes / Application</label>
                                            <input type="number" min="0" class="form-control @error('max_short_leave_minutes_per_application') is-invalid @enderror" name="max_short_leave_minutes_per_application" value="{{ old('max_short_leave_minutes_per_application', $category->max_short_leave_minutes_per_application) }}">
                                            @error('max_short_leave_minutes_per_application')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Max Occurrence in Month</label>
                                            <input type="number" min="0" class="form-control @error('max_occurance_of_short_leave_in_month') is-invalid @enderror" name="max_occurance_of_short_leave_in_month" value="{{ old('max_occurance_of_short_leave_in_month', $category->max_occurance_of_short_leave_in_month) }}">
                                            @error('max_occurance_of_short_leave_in_month')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Advance Application (days)</label>
                                            <input type="number" min="0" class="form-control @error('advance_short_leave_application') is-invalid @enderror" name="advance_short_leave_application" value="{{ old('advance_short_leave_application', $category->advance_short_leave_application) }}">
                                            @error('advance_short_leave_application')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Holiday & Week Off -->
                            <div class="tab-pane fade" id="tab-holiday" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Is Week Off Paid?</label>
                                            <input type="hidden" name="is_week_off_paid" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('is_week_off_paid') is-invalid @enderror" type="checkbox" id="is_week_off_paid" name="is_week_off_paid" value="1" {{ old('is_week_off_paid', $category->is_week_off_paid) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_week_off_paid">Yes</label>
                                            </div>
                                            @error('is_week_off_paid')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Is Holiday Paid?</label>
                                            <input type="hidden" name="is_holiday_paid" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('is_holiday_paid') is-invalid @enderror" type="checkbox" id="is_holiday_paid" name="is_holiday_paid" value="1" {{ old('is_holiday_paid', $category->is_holiday_paid) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_holiday_paid">Yes</label>
                                            </div>
                                            @error('is_holiday_paid')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- C-Off & Leave -->
                            <div class="tab-pane fade" id="tab-coff-leave" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Eligible for C-Off?</label>
                                            <input type="hidden" name="is_eligible_for_c_off" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('is_eligible_for_c_off') is-invalid @enderror" type="checkbox" id="is_eligible_for_c_off" name="is_eligible_for_c_off" value="1" {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_eligible_for_c_off">Yes</label>
                                            </div>
                                            @error('is_eligible_for_c_off')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label d-block">Allow Half-day C-Off?</label>
                                            <input type="hidden" name="allow_halfday_c_off" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('allow_halfday_c_off') is-invalid @enderror" type="checkbox" id="allow_halfday_c_off" name="allow_halfday_c_off" value="1" {{ old('allow_halfday_c_off', $category->allow_halfday_c_off) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="allow_halfday_c_off">Yes</label>
                                            </div>
                                            @error('allow_halfday_c_off')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label d-block">Allow Backdated Leave?</label>
                                            <input type="hidden" name="allow_backdated_leave" value="0">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input @error('allow_backdated_leave') is-invalid @enderror" type="checkbox" id="allow_backdated_leave" name="allow_backdated_leave" value="1" {{ old('allow_backdated_leave', $category->allow_backdated_leave) == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="allow_backdated_leave">Yes</label>
                                            </div>
                                            @error('allow_backdated_leave')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 backdated-leave-col" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' && old('allow_backdated_leave', $category->allow_backdated_leave) == '1' ? 'block' : 'none' }};">
                                        <div class="mb-3 coff-tab-field backdated-leave-field">
                                            <label class="form-label">Backdated Day Limit <small class="text-muted">(0 for No-limit)</small></label>
                                            <input type="number" min="0" class="form-control @error('backdated_day_limit') is-invalid @enderror" name="backdated_day_limit" value="{{ old('backdated_day_limit', $category->backdated_day_limit) }}">
                                            @error('backdated_day_limit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4 advance-day-limit-col" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                        <div class="mb-3 coff-tab-field">
                                            <label class="form-label">Advance Day Limit <small class="text-muted">(0 for No-limit)</small></label>
                                            <input type="number" min="0" class="form-control @error('advance_day_limit') is-invalid @enderror" name="advance_day_limit" value="{{ old('advance_day_limit', $category->advance_day_limit) }}">
                                            @error('advance_day_limit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4 coff-lapse-col" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                        <div class="mb-3 coff-tab-field">
                                            <label class="form-label">C-Off Lapse in Days <small class="text-muted">(0 for No-limit)</small></label>
                                            <input type="number" min="0" class="form-control @error('c_off_lapse_in_days') is-invalid @enderror" name="c_off_lapse_in_days" value="{{ old('c_off_lapse_in_days', $category->c_off_lapse_in_days) }}">
                                            @error('c_off_lapse_in_days')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Maximum Accumulation</label>
                                            <input type="number" min="0" class="form-control @error('maximum_accumulation') is-invalid @enderror" name="maximum_accumulation" value="{{ old('maximum_accumulation', $category->maximum_accumulation) }}">
                                            @error('maximum_accumulation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Maximum Request in a Month <small class="text-muted">(0 for unrestricted)</small></label>
                                            <input type="number" min="0" class="form-control @error('maximum_request_in_a_month') is-invalid @enderror" name="maximum_request_in_a_month" value="{{ old('maximum_request_in_a_month', $category->maximum_request_in_a_month) }}">
                                            @error('maximum_request_in_a_month')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Maximum Request in a Year <small class="text-muted">(0 for unrestricted)</small></label>
                                            <input type="number" min="0" class="form-control @error('maximum_request_in_a_year') is-invalid @enderror" name="maximum_request_in_a_year" value="{{ old('maximum_request_in_a_year', $category->maximum_request_in_a_year) }}">
                                            @error('maximum_request_in_a_year')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Leave not to be clubbed</label>
                                            <select class="select2" multiple="multiple" name="leave_type_id[]" id="leave-type-select">
                                                <option value="all" class="select-all-option">Select All</option>
                                                @foreach($leaveTypes as $leaveType)
                                                    <option value="{{ $leaveType->id }}" {{ in_array($leaveType->id, old('leave_type_id', (array)($category->leave_type_id ?? []))) ? 'selected' : '' }}>
                                                        {{ $leaveType->code }} - {{ $leaveType->description }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('leave_type_id')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Min Avail</label>
                                            <input type="number" step="0.01" min="0" class="form-control @error('min_avail') is-invalid @enderror" name="min_avail" value="{{ old('min_avail', $category->min_avail) }}">
                                            @error('min_avail')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3 coff-tab-field" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                            <label class="form-label">Max Avail</label>
                                            <input type="number" step="0.01" min="0" class="form-control @error('max_avail') is-invalid @enderror" name="max_avail" value="{{ old('max_avail', $category->max_avail) }}">
                                            @error('max_avail')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row coff-wo-hl-section" style="display: {{ old('is_eligible_for_c_off', $category->is_eligible_for_c_off) == '1' ? 'block' : 'none' }};">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">C-Off Against WO/HL Slabs</h6>
                                                <button type="button" class="btn btn-sm btn-primary" id="add-coff-wohl-slab">
                                                    <i class="ti ti-plus me-1"></i>Add Slab
                                                </button>
                                            </div>
                                            <div class="card-body">
                                                <p class="text-muted small mb-3">Define time slabs earned against working on week-off / holiday and corresponding credit days.</p>
                                                <div id="coff-wohl-slabs-container"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Overtime Slabs -->
                            <div class="tab-pane fade" id="tab-overtime-slabs" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Overtime Slabs</h6>
                                            <button type="button" class="btn btn-sm btn-primary" id="add-overtime-slab">
                                                <i class="ti ti-plus me-1"></i>Add Slab
                                            </button>
                                        </div>
                                        <div id="overtime-slabs-container">
                                            <!-- Overtime slabs will be added here dynamically -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('categories') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i>Update Category
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Edit Category Form -->
</div>
@endsection

@push('scripts')
@php
    $formatCoffTime = function ($value) {
        if (!$value) {
            return null;
        }
        if ($value instanceof \Carbon\CarbonInterface) {
            return $value->format('H:i');
        }
        $valueString = (string) $value;
        if (preg_match('/(\d{2}:\d{2})/', $valueString, $matches)) {
            return $matches[1];
        }
        return null;
    };

    $existingCoffWohlSlabs = old('coff_wo_hl_slabs', $category->c_off_against_wo_hl_slabs->map(function ($slab) use ($formatCoffTime) {
        return [
            'from_time' => $formatCoffTime($slab->from_time),
            'to_time' => $formatCoffTime($slab->to_time),
            'credit_days' => $slab->credit_days,
        ];
    })->values()->toArray());
@endphp
<script>
    $(document).ready(function() {
        $('.select2').select2({ placeholder: 'Select options', allowClear: true, width: '100%' });

        // Initialize leave type select2
        $('#leave-type-select').select2({ placeholder: 'Select leave types', allowClear: true, width: '100%' });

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

        // Handle Select All functionality for Leave Types
        $('#leave-type-select').on('change', function() {
            const selected = $(this).val();
            if (selected && selected.includes('all')) {
                const allLeaveTypeIds = [];
                $(this).find('option').each(function() {
                    if ($(this).val() !== 'all') {
                        allLeaveTypeIds.push($(this).val());
                    }
                });
                $(this).val(allLeaveTypeIds).trigger('change');
            }
        });

        // Remove "all" option from form submission if present
        $('form').on('submit', function() {
            $('#location-select-all, #company-select-all, #leave-type-select').each(function() {
                let selected = $(this).val() || [];
                selected = selected.filter(id => id !== 'all');
                $(this).val(selected);
            });
        });

        // Overtime Slabs Management
        let slabIndex = 0;

        function addOvertimeSlabRow(slab = null) {
            const index = slabIndex++;
            const valueFrom = slab && slab.value_from ? slab.value_from.substring(0, 5) : '';
            const valueTo = slab && slab.value_to ? slab.value_to.substring(0, 5) : '';
            const headValue = slab && slab.head_value ? slab.head_value.substring(0, 5) : '';
            const decimalValue = slab && slab.decimal_value ? slab.decimal_value : '';

            const slabHtml = `
                <div class="card mb-3 overtime-slab-row" data-index="${index}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 slab-number">Slab ${index + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger remove-overtime-slab">
                                <i class="ti ti-trash me-1"></i>Remove
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Value From (Time)</label>
                                    <input type="time" class="form-control slab-value-from" name="overtime_slabs[${index}][value_from]" value="${valueFrom}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Value To (Time)</label>
                                    <input type="time" class="form-control slab-value-to" name="overtime_slabs[${index}][value_to]" value="${valueTo}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Head Value (Time)</label>
                                    <input type="time" class="form-control slab-head-value" name="overtime_slabs[${index}][head_value]" value="${headValue}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Decimal Value</label>
                                    <input type="number" step="0.01" class="form-control slab-decimal-value" name="overtime_slabs[${index}][decimal_value]" value="${decimalValue}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#overtime-slabs-container').append(slabHtml);
            reSequenceSlabs();
        }

        function reSequenceSlabs() {
            $('.overtime-slab-row').each(function(index) {
                const newIndex = index;
                $(this).attr('data-index', newIndex);
                $(this).find('.slab-number').text(`Slab ${newIndex + 1}`);
                $(this).find('.slab-value-from').attr('name', `overtime_slabs[${newIndex}][value_from]`);
                $(this).find('.slab-value-to').attr('name', `overtime_slabs[${newIndex}][value_to]`);
                $(this).find('.slab-head-value').attr('name', `overtime_slabs[${newIndex}][head_value]`);
                $(this).find('.slab-decimal-value').attr('name', `overtime_slabs[${newIndex}][decimal_value]`);
            });
        }

        // Load existing overtime slabs
        @if($category->overtime_slabs && count($category->overtime_slabs) > 0)
            @foreach($category->overtime_slabs as $slab)
                addOvertimeSlabRow({
                    value_from: '{{ $slab->value_from ? substr($slab->value_from, 0, 5) : '' }}',
                    value_to: '{{ $slab->value_to ? substr($slab->value_to, 0, 5) : '' }}',
                    head_value: '{{ $slab->head_value ? substr($slab->head_value, 0, 5) : '' }}',
                    decimal_value: '{{ $slab->decimal_value ?? '' }}'
                });
            @endforeach
        @endif

        $('#add-overtime-slab').on('click', function() {
            addOvertimeSlabRow();
        });

        $(document).on('click', '.remove-overtime-slab', function() {
            $(this).closest('.overtime-slab-row').remove();
            reSequenceSlabs();
        });

        // C-Off Against WO/HL Slabs Management
        let coffWohlSlabIndex = 0;

        function normalizeTimeValue(value) {
            if (!value) {
                return '';
            }
            const str = value.toString();
            if (/^\d{2}:\d{2}$/.test(str)) {
                return str;
            }
            if (/^\d{2}:\d{2}:\d{2}$/.test(str)) {
                return str.substring(0, 5);
            }
            const match = str.match(/(\d{2}:\d{2})/);
            return match ? match[1] : '';
        }

        function addCoffWohlSlabRow(slab = null) {
            const index = coffWohlSlabIndex++;
            const slabFromTime = slab && slab.from_time ? slab.from_time : '';
            const slabToTime = slab && slab.to_time ? slab.to_time : '';
            const slabCreditDays = slab && typeof slab.credit_days !== 'undefined' ? slab.credit_days : '';
            const fromTime = normalizeTimeValue(slabFromTime);
            const toTime = normalizeTimeValue(slabToTime);
            const creditDays = slabCreditDays;

            const slabHtml = `
                <div class="card mb-3 coff-wohl-slab-row" data-index="${index}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 coff-wohl-slab-number">Slab ${index + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger remove-coff-wohl-slab">
                                <i class="ti ti-trash me-1"></i>Remove
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">From Time</label>
                                    <input type="time" class="form-control coff-wohl-from-time" name="coff_wo_hl_slabs[${index}][from_time]" value="${fromTime}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">To Time</label>
                                    <input type="time" class="form-control coff-wohl-to-time" name="coff_wo_hl_slabs[${index}][to_time]" value="${toTime}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Credit Days</label>
                                    <input type="number" step="0.01" min="0" class="form-control coff-wohl-credit-days" name="coff_wo_hl_slabs[${index}][credit_days]" value="${creditDays}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#coff-wohl-slabs-container').append(slabHtml);
            reSequenceCoffWohlSlabs();
        }

        function reSequenceCoffWohlSlabs() {
            $('.coff-wohl-slab-row').each(function(rowIndex) {
                $(this).attr('data-index', rowIndex);
                $(this).find('.coff-wohl-slab-number').text(`Slab ${rowIndex + 1}`);
                $(this).find('.coff-wohl-from-time').attr('name', `coff_wo_hl_slabs[${rowIndex}][from_time]`);
                $(this).find('.coff-wohl-to-time').attr('name', `coff_wo_hl_slabs[${rowIndex}][to_time]`);
                $(this).find('.coff-wohl-credit-days').attr('name', `coff_wo_hl_slabs[${rowIndex}][credit_days]`);
            });
        }

        function ensureCoffWohlSectionHasRow() {
            if ($('.coff-wo-hl-section:visible').length > 0 && $('.coff-wohl-slab-row').length === 0) {
                addCoffWohlSlabRow();
            }
        }

        const initialCoffWohlSlabs = @json($existingCoffWohlSlabs);

        if (initialCoffWohlSlabs.length > 0) {
            initialCoffWohlSlabs.forEach(function(slab) {
                addCoffWohlSlabRow(slab);
            });
        }

        $('#add-coff-wohl-slab').on('click', function() {
            addCoffWohlSlabRow();
        });

        $(document).on('click', '.remove-coff-wohl-slab', function() {
            $(this).closest('.coff-wohl-slab-row').remove();
            reSequenceCoffWohlSlabs();
        });

        // Handle C-Off tab field visibility - hide all fields except "Eligible for C-Off?" when it's off
        function toggleCoffTabFields() {
            const isEligible = $('#is_eligible_for_c_off').is(':checked');
            $('.coff-tab-field').toggle(isEligible);
            $('.backdated-leave-col').toggle(isEligible);
            $('.advance-day-limit-col').toggle(isEligible);
            $('.coff-lapse-col').toggle(isEligible);
            $('.coff-wo-hl-section').toggle(isEligible);

            // Also handle backdated leave field visibility (it depends on both conditions)
            if (isEligible) {
                toggleBackdatedLeaveField();
                ensureCoffWohlSectionHasRow();
            } else {
                $('.backdated-leave-field').hide();
                $('.backdated-leave-col').hide();
                $('.advance-day-limit-col, .coff-lapse-col').removeClass('col-md-4 col-md-12').addClass('col-md-6');
            }
        }

        // Handle Backdated Leave field visibility
        function toggleBackdatedLeaveField() {
            const allowBackdated = $('#allow_backdated_leave').is(':checked');
            const isEligible = $('#is_eligible_for_c_off').is(':checked');
            const shouldShow = allowBackdated && isEligible;

            // Toggle the field and column visibility
            $('.backdated-leave-field').toggle(shouldShow);
            $('.backdated-leave-col').toggle(shouldShow);

            // Adjust Advance Day Limit column width dynamically
            if (shouldShow) {
                $('.advance-day-limit-col, .coff-lapse-col').removeClass('col-md-6 col-md-12').addClass('col-md-4');
            } else {
                $('.advance-day-limit-col, .coff-lapse-col').removeClass('col-md-4 col-md-12').addClass('col-md-6');
            }
        }

        // Initialize visibility on page load
        toggleCoffTabFields();

        // Adjust Advance Day Limit column width on initial load
        const allowBackdated = $('#allow_backdated_leave').is(':checked');
        const isEligible = $('#is_eligible_for_c_off').is(':checked');
        if (allowBackdated && isEligible) {
            $('.advance-day-limit-col, .coff-lapse-col').removeClass('col-md-6 col-md-12').addClass('col-md-4');
        } else {
            $('.advance-day-limit-col, .coff-lapse-col').removeClass('col-md-4 col-md-12').addClass('col-md-6');
        }
        if (isEligible && initialCoffWohlSlabs.length === 0) {
            ensureCoffWohlSectionHasRow();
        }

        // Handle checkbox changes
        $('#is_eligible_for_c_off').on('change', function() {
            toggleCoffTabFields();
        });

        $('#allow_backdated_leave').on('change', function() {
            toggleBackdatedLeaveField();
        });
    });
</script>
@endpush
