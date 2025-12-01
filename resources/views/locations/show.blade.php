@extends('bash')
@push('meta_title')
    View Location
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Location</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('locations') }}">Locations</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Location</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Location
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('locations') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Locations
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Location Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Location Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Location Name</label>
                                <p class="form-control-plaintext">{{ $location->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Location Code</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-primary">{{ $location->code }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <p class="form-control-plaintext">
                                    @if($location->email)
                                        <a href="mailto:{{ $location->email }}" class="text-primary">{{ $location->email }}</a>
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
                                    @if($location->status == 1)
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Latitude</label>
                                <p class="form-control-plaintext">
                                    @if($location->latitude)
                                        {{ number_format($location->latitude, 6) }}
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Longitude</label>
                                <p class="form-control-plaintext">
                                    @if($location->longitude)
                                        {{ number_format($location->longitude, 6) }}
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($location->latitude && $location->longitude)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Map Location</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="d-flex align-items-center">
                                        <i class="ti ti-map-pin text-primary me-2"></i>
                                        <span class="text-muted">{{ number_format($location->latitude, 4) }}, {{ number_format($location->longitude, 4) }}</span>
                                        <a href="https://www.google.com/maps?q={{ $location->latitude }},{{ $location->longitude }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary ms-auto">
                                            <i class="ti ti-external-link me-1"></i>View on Map
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Associated Companies -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Associated Companies</h5>
                </div>
                <div class="card-body">
                    @if($location->companies->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($location->companies as $company)
                                <div class="d-flex align-items-center p-2 border rounded">
                                    <div class="avatar avatar-sm border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-building"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $company->name }}</h6>
                                        <small class="text-muted">{{ $company->code }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti ti-building text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 mt-2">No companies associated</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Location Details -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Additional Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created By:</span>
                            @if($location->createdBy)
                            <span class="fw-medium">{{ $location->createdBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created Date:</span>
                            <span class="fw-medium">{{ $location->created_at ? $location->created_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Updated By:</span>
                            @if($location->updatedBy)
                            <span class="fw-medium">{{ $location->updatedBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Last Updated:</span>
                            <span class="fw-medium">{{ $location->updated_at ? $location->updated_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Companies:</span>
                            <span class="fw-medium badge badge-primary">{{ $location->companies->count() }}</span>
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
                            @if($location->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $location->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $location->createdBy->email }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted">Updated By:</span>
                            @if($location->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $location->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $location->updatedBy->email }}</small>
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
    <!-- /Location Details -->
</div>
@endsection
