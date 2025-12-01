@extends('bash')
@push('meta_title')
    View Category
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Category</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories') }}">Categories</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Category</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Category
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('categories') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Categories
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Category Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Category Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Category Name</label>
                                <p class="form-control-plaintext">{{ $category->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Category Code</label>
                                <p class="form-control-plaintext">{{ $category->code }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <p class="form-control-plaintext">
                                    @if($category->email)
                                        <a href="mailto:{{ $category->email }}" class="text-primary">{{ $category->email }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($category->is_deleted)
                                        <span class="badge badge-secondary d-inline-flex align-items-center">
                                            <i class="ti ti-trash me-1"></i>Deleted
                                        </span>
                                    @elseif($category->status == 1)
                                        <span class="badge badge-success d-inline-flex align-items-center">
                                            <i class="ti ti-point-filled me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="badge badge-danger d-inline-flex align-items-center">
                                            <i class="ti ti-point-filled me-1"></i>Inactive
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Associated Locations</label>
                                <div class="form-control-plaintext">
                                    @php $locationIds = (array)($category->location_id ?? []); @endphp
                                    @if(!empty($locationIds))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach(($locations ?? collect())->whereIn('id', $locationIds) as $location)
                                                <span class="badge badge-primary">{{ $location->name }} ({{ $location->code }})</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">No locations associated</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Associated Companies</label>
                                <div class="form-control-plaintext">
                                    @php $companyIds = (array)($category->company_id ?? []); @endphp
                                    @if(!empty($companyIds))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach(($companies ?? collect())->whereIn('id', $companyIds) as $company)
                                                <span class="badge badge-success">{{ $company->name }} ({{ $company->code }})</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">No companies associated</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-uppercase text-muted mb-3">Attendance Settings</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Single Punch Allowed (Present)</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->single_punch_allowed_present ? 'success' : 'secondary' }}">
                                            {{ $category->single_punch_allowed_present ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Single Punch Allowed (Half Day)</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->single_punch_allowed_half_day ? 'success' : 'secondary' }}">
                                            {{ $category->single_punch_allowed_half_day ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Need Approval for Overtime</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->need_approval_for_overtime ? 'success' : 'secondary' }}">
                                            {{ $category->need_approval_for_overtime ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Regular OT Allowed on Week Off</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->regular_ot_on_wo ? 'success' : 'secondary' }}">
                                            {{ $category->regular_ot_on_wo ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Skip Overtime Until</label>
                                    <p class="form-control-plaintext">
                                        {{ $category->skip_overtime ? \Carbon\Carbon::parse($category->skip_overtime)->format('H:i') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-uppercase text-muted mb-3">Short Leave Rules</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Max Minutes / Month</label>
                                    <p class="form-control-plaintext">{{ $category->max_short_leave_minutes_per_month ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Max Minutes / Application</label>
                                    <p class="form-control-plaintext">{{ $category->max_short_leave_minutes_per_application ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Max Occurrence in Month</label>
                                    <p class="form-control-plaintext">{{ $category->max_occurance_of_short_leave_in_month ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Advance Application (Days)</label>
                                    <p class="form-control-plaintext">{{ $category->advance_short_leave_application ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-uppercase text-muted mb-3">Holiday & Week Off</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Is Week Off Paid?</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->is_week_off_paid ? 'success' : 'secondary' }}">
                                            {{ $category->is_week_off_paid ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Is Holiday Paid?</label>
                                    <p class="form-control-plaintext">
                                        <span class="badge badge-{{ $category->is_holiday_paid ? 'success' : 'secondary' }}">
                                            {{ $category->is_holiday_paid ? 'Yes' : 'No' }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-uppercase text-muted mb-3">Comp-Off & Leave</h6>
                        @if($category->is_eligible_for_c_off)
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Allow Half-day C-Off?</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-{{ $category->allow_halfday_c_off ? 'success' : 'secondary' }}">
                                                {{ $category->allow_halfday_c_off ? 'Yes' : 'No' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Allow Backdated Leave?</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge badge-{{ $category->allow_backdated_leave ? 'success' : 'secondary' }}">
                                                {{ $category->allow_backdated_leave ? 'Yes' : 'No' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Backdated Day Limit</label>
                                        <p class="form-control-plaintext">
                                            {{ $category->allow_backdated_leave ? ($category->backdated_day_limit ?? '-') : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Advance Day Limit</label>
                                        <p class="form-control-plaintext">{{ $category->advance_day_limit ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">C-Off Lapse in Days</label>
                                        <p class="form-control-plaintext">{{ $category->c_off_lapse_in_days ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Maximum Accumulation</label>
                                        <p class="form-control-plaintext">{{ $category->maximum_accumulation ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Max Requests / Month</label>
                                        <p class="form-control-plaintext">{{ $category->maximum_request_in_a_month ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Max Requests / Year</label>
                                        <p class="form-control-plaintext">{{ $category->maximum_request_in_a_year ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Min / Max Avail</label>
                                        <p class="form-control-plaintext">
                                            {{ $category->min_avail !== null ? $category->min_avail : '-' }} /
                                            {{ $category->max_avail !== null ? $category->max_avail : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Leave Not to be Clubbed</label>
                                        <div class="form-control-plaintext">
                                            @php $leaveTypeIds = (array)($category->leave_type_id ?? []); @endphp
                                            @if(!empty($leaveTypeIds))
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach(($leaveTypes ?? collect())->whereIn('id', $leaveTypeIds) as $leaveType)
                                                        <span class="badge badge-info">{{ $leaveType->code }} - {{ $leaveType->description }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">No restrictions configured</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($category->c_off_against_wo_hl_slabs && count($category->c_off_against_wo_hl_slabs) > 0)
                                <div class="mt-3">
                                    <label class="form-label fw-semibold">C-Off Against WO / HL Slabs</label>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>From Time</th>
                                                    <th>To Time</th>
                                                    <th>Credit Days</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($category->c_off_against_wo_hl_slabs as $slab)
                                                <tr>
                                                    <td>{{ $slab->from_time ? \Carbon\Carbon::parse($slab->from_time)->format('H:i') : '-' }}</td>
                                                    <td>{{ $slab->to_time ? \Carbon\Carbon::parse($slab->to_time)->format('H:i') : '-' }}</td>
                                                    <td>{{ $slab->credit_days ?? '-' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        @else
                            <p class="text-muted">This category is not eligible for Comp-Off.</p>
                        @endif
                    </div>

                    @if($category->overtime_slabs && count($category->overtime_slabs) > 0)
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-uppercase text-muted mb-3">Overtime Slabs</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Value From</th>
                                        <th>Value To</th>
                                        <th>Head Value</th>
                                        <th>Decimal Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->overtime_slabs as $slab)
                                    <tr>
                                        <td>{{ $slab->value_from ? substr($slab->value_from, 0, 5) : '-' }}</td>
                                        <td>{{ $slab->value_to ? substr($slab->value_to, 0, 5) : '-' }}</td>
                                        <td>{{ $slab->head_value ? substr($slab->head_value, 0, 5) : '-' }}</td>
                                        <td>{{ $slab->decimal_value ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Audit Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Created By</label>
                        <div class="form-control-plaintext">
                            @if($category->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $category->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $category->createdBy->code }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Created Date</label>
                        <p class="form-control-plaintext">
                            {{ $category->created_at ? $category->created_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated By</label>
                        <div class="form-control-plaintext">
                            @if($category->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $category->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $category->updatedBy->code }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated Date</label>
                        <p class="form-control-plaintext">
                            {{ $category->updated_at ? $category->updated_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    @if($category->is_deleted && $category->deletedBy)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted By</label>
                        <div class="form-control-plaintext">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs border avatar-rounded bg-danger text-white d-flex align-items-center justify-content-center me-2">
                                    <i class="ti ti-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $category->deletedBy->name }}</h6>
                                    <small class="text-muted">{{ $category->deletedBy->code }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted Date</label>
                        <p class="form-control-plaintext">
                            {{ $category->deleted_at ? $category->deleted_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /Category Details -->
</div>
@endsection
