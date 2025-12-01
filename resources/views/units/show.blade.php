@extends('bash')
@push('meta_title')
    View Unit
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Unit</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('units') }}">Units</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Unit</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Unit
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('units') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Units
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Unit Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Unit Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Unit Name</label>
                                <p class="form-control-plaintext">{{ $unit->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Unit Code</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-primary">{{ $unit->code }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <p class="form-control-plaintext">
                                    @if($unit->email)
                                        <a href="mailto:{{ $unit->email }}" class="text-primary">{{ $unit->email }}</a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($unit->status == 1)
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

                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Associated Locations -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Associated Locations</h5>
                </div>
                <div class="card-body">
                    @if($unit->locations->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($unit->locations as $location)
                                <div class="d-flex align-items-center p-2 border rounded">
                                    <div class="avatar avatar-sm border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-map-pin"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $location->name }}</h6>
                                        <small class="text-muted">{{ $location->code }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti ti-map-pin text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 mt-2">No locations associated</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Unit Details -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Additional Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created By:</span>
                            @if($unit->createdBy)
                            <span class="fw-medium">{{ $unit->createdBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created Date:</span>
                            <span class="fw-medium">{{ $unit->created_at ? $unit->created_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Updated By:</span>
                            @if($unit->updatedBy)
                            <span class="fw-medium">{{ $unit->updatedBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Last Updated:</span>
                            <span class="fw-medium">{{ $unit->updated_at ? $unit->updated_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Locations:</span>
                            <span class="fw-medium badge badge-primary">{{ $unit->locations->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            {{-- <div class="card">
                <div class="card-header">
                    <h5 class="card-title">User Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted">Created By:</span>
                            @if($unit->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $unit->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $unit->createdBy->email }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted">Updated By:</span>
                            @if($unit->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $unit->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $unit->updatedBy->email }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
    <!-- /Unit Details -->
</div>
@endsection
