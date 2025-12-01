@extends('bash')
@push('meta_title')
    View Absent Rule
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Absent Rule</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('absent-rules') }}">Absent Rules</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Absent Rule</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('absent-rules.edit', $absentRule->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Absent Rule
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('absent-rules') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Absent Rules
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Absent Rule Details -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Absent Rule Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Code</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-primary">{{ $absentRule->code }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->status == 1)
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
                                <label class="form-label fw-semibold">Description</label>
                                <p class="form-control-plaintext">{{ $absentRule->description ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Work Hr Less Than (Minutes)</label>
                                <p class="form-control-plaintext">{{ $absentRule->work_hr_less_than_minutes ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Allow Single Punch</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->allow_single_punch)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-danger">No</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="mb-3">Late Coming Settings</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Late Coming Minutes</label>
                                <p class="form-control-plaintext">{{ $absentRule->late_coming_minutes ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. of Late</label>
                                <p class="form-control-plaintext">{{ $absentRule->no_of_late ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Consecutive Late Coming</label>
                                <p class="form-control-plaintext">{{ $absentRule->consecutive_late_coming ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Ignore Month End Late</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->ignore_month_end_late)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-danger">No</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="mb-3">Early Going Settings</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Early Going Minutes</label>
                                <p class="form-control-plaintext">{{ $absentRule->early_going_minutes ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. of Early</label>
                                <p class="form-control-plaintext">{{ $absentRule->no_of_early ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Consecutive Early Going</label>
                                <p class="form-control-plaintext">{{ $absentRule->consecutive_early_going ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Ignore Month End Early</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->ignore_month_end_early)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-danger">No</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Created By</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->createdBy)
                                        {{ $absentRule->createdBy->name }} ({{ $absentRule->createdBy->code }})
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Created Date</label>
                                <p class="form-control-plaintext">{{ $absentRule->created_at ? $absentRule->created_at->format('d M Y, h:i A') : '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Updated By</label>
                                <p class="form-control-plaintext">
                                    @if($absentRule->updatedBy)
                                        {{ $absentRule->updatedBy->name }} ({{ $absentRule->updatedBy->code }})
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Last Updated</label>
                                <p class="form-control-plaintext">{{ $absentRule->updated_at ? $absentRule->updated_at->format('d M Y, h:i A') : '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Absent Rule Details -->
</div>
@endsection
