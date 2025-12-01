@extends('bash')
@push('meta_title')
    View Shift
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Shift</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('shifts') }}">Shifts</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Shift</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('shifts.edit', $shift->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Shift
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('shifts') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Shifts
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Shift Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Shift Name</label>
                            <p class="form-control-plaintext">{{ $shift->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Shift Code</label>
                            <p class="form-control-plaintext">{{ $shift->code }}</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <p class="form-control-plaintext">
                                @if($shift->is_deleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center">
                                        <i class="ti ti-trash me-1"></i>Deleted
                                    </span>
                                @elseif($shift->status == 1)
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
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Night Shift</label>
                            <p class="form-control-plaintext">
                                @if($shift->is_night_shift)
                                    <span class="badge badge-warning d-inline-flex align-items-center">
                                        <i class="ti ti-moon-stars me-1"></i>Yes
                                    </span>
                                @else
                                    <span class="badge badge-light d-inline-flex align-items-center">
                                        <i class="ti ti-sun me-1"></i>No
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Cut-off Time</label>
                            <p class="form-control-plaintext">
                                @if($shift->set_cutoff && $shift->cutoff_time)
                                    @if(is_object($shift->cutoff_time))
                                        {{ $shift->cutoff_time->format('h:i A') }}
                                    @else
                                        {{ $shift->cutoff_time }}
                                    @endif
                                @else
                                    <span class="text-muted">Not Set</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Timing</label>
                            <p class="form-control-plaintext mb-1">
                                {{ $shift->in_time ? $shift->in_time->format('h:i A') : '-' }} - {{ $shift->out_time ? $shift->out_time->format('h:i A') : '-' }}
                            </p>
                            <small class="text-muted d-block">
                                First Half Ends: {{ $shift->first_half_end_time ? $shift->first_half_end_time->format('h:i A') : '-' }}
                            </small>
                            <small class="text-muted d-block">
                                Second Half Starts: {{ $shift->second_half_start_time ? $shift->second_half_start_time->format('h:i A') : '-' }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Break / Auto</label>
                            <p class="form-control-plaintext mb-1">
                                Break: {{ $shift->brack_start_time ? $shift->brack_start_time->format('h:i A') : '-' }} - {{ $shift->brack_end_time ? $shift->brack_end_time->format('h:i A') : '-' }}
                            </p>
                            <small class="text-muted d-block">
                                Auto: {{ $shift->auto_from ? $shift->auto_from->format('h:i A') : '-' }} - {{ $shift->auto_to ? $shift->auto_to->format('h:i A') : '-' }}
                            </small>
                        </div>
                    </div>

                    <hr>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Associated Locations</label>
                            <div class="form-control-plaintext">
                                @php $locations = ($shift->locationCollection ?? collect()); @endphp
                                @if($locations->count() > 0)
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($locations as $location)
                                            <span class="badge badge-primary">{{ $location->name }} ({{ $location->code }})</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">No locations associated</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Associated Companies</label>
                            <div class="form-control-plaintext">
                                @php $companies = ($shift->companyCollection ?? collect()); @endphp
                                @if($companies->count() > 0)
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($companies as $company)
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
                            @if($shift->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $shift->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $shift->createdBy->code }}</small>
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
                            {{ $shift->created_at ? $shift->created_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated By</label>
                        <div class="form-control-plaintext">
                            @if($shift->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $shift->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $shift->updatedBy->code }}</small>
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
                            {{ $shift->updated_at ? $shift->updated_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    @if($shift->is_deleted && $shift->deletedBy)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted By</label>
                        <div class="form-control-plaintext">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs border avatar-rounded bg-danger text-white d-flex align-items-center justify-content-center me-2">
                                    <i class="ti ti-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $shift->deletedBy->name }}</h6>
                                    <small class="text-muted">{{ $shift->deletedBy->code }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deleted Date</label>
                        <p class="form-control-plaintext">
                            {{ $shift->deleted_at ? $shift->deleted_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

