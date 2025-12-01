@extends('bash')
@push('meta_title')
    View Shift Rotation
@endpush
@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Shift Rotation</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('shift-rotations') }}">Shift Rotations</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Shift Rotation</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('shift-rotations.edit', $rotation->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Shift Rotation
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('shift-rotations') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Shift Rotations
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Shift Rotation Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Rotation Code</label>
                            <p class="form-control-plaintext">{{ $rotation->code }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Start Date</label>
                            <p class="form-control-plaintext">
                                {{ $rotation->start_date ? $rotation->start_date->format('d M Y') : '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <p class="form-control-plaintext">
                                @php
                                    $isDeleted = $rotation->deleted_at !== null || (!empty($rotation->is_deleted) && $rotation->is_deleted);
                                @endphp
                                @if($isDeleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center">
                                        <i class="ti ti-trash me-1"></i>Deleted
                                    </span>
                                @elseif($rotation->shift_status)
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
                            <label class="form-label fw-semibold">Skip Days on Month End</label>
                            <p class="form-control-plaintext">
                                @if($rotation->skip_days_on_month_end)
                                    <span class="badge badge-success d-inline-flex align-items-center">
                                        <i class="ti ti-check me-1"></i>Yes
                                    </span>
                                @else
                                    <span class="badge badge-light d-inline-flex align-items-center">
                                        <i class="ti ti-x me-1"></i>No
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Skip Days on Year End</label>
                            <p class="form-control-plaintext">
                                @if($rotation->skip_days_on_year_end)
                                    <span class="badge badge-success d-inline-flex align-items-center">
                                        <i class="ti ti-check me-1"></i>Yes
                                    </span>
                                @else
                                    <span class="badge badge-light d-inline-flex align-items-center">
                                        <i class="ti ti-x me-1"></i>No
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Rotation Values</h5>
                    @if(($rotation->rotation_values ?? collect())->count() > 0)
                        <span class="badge badge-primary badge-sm">
                            {{ $rotation->rotation_values->count() }} Values
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    @if(($rotation->rotation_values ?? collect())->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Shift</th>
                                        <th>Shift Code</th>
                                        <th>Days</th>
                                        <th>Created Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rotation->rotation_values as $index => $value)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if($value->shift)
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                                            <i class="ti ti-stopwatch"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0 fw-medium">{{ $value->shift->name }}</h6>
                                                            <small class="text-muted">ID: {{ $value->shift->id }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Shift not available</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($value->shift?->code)
                                                    <span class="badge badge-primary">{{ $value->shift->code }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ $value->days }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    {{ $value->created_at ? $value->created_at->format('d M Y') : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti ti-arrows-shuffle text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 mt-2">No rotation values linked with this rotation.</p>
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
                            @if($rotation->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $rotation->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $rotation->createdBy->code }}</small>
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
                            {{ $rotation->created_at ? $rotation->created_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated By</label>
                        <div class="form-control-plaintext">
                            @if($rotation->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $rotation->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $rotation->updatedBy->code }}</small>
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
                            {{ $rotation->updated_at ? $rotation->updated_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    @if(($rotation->deleted_at || (!empty($rotation->is_deleted) && $rotation->is_deleted)) && $rotation->deletedBy)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted By</label>
                        <div class="form-control-plaintext">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs border avatar-rounded bg-danger text-white d-flex align-items-center justify-content-center me-2">
                                    <i class="ti ti-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $rotation->deletedBy->name }}</h6>
                                    <small class="text-muted">{{ $rotation->deletedBy->code }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deleted Date</label>
                        <p class="form-control-plaintext">
                            {{ $rotation->deleted_at ? $rotation->deleted_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


