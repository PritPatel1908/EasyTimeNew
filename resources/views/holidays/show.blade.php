@extends('bash')
@push('meta_title')
    View Holiday
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Holiday</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('holidays') }}">Holidays</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Holiday</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('holidays.edit', $holiday->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Holiday
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('holidays') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Holidays
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Holiday Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Holiday Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Holiday Name</label>
                                <p class="form-control-plaintext">{{ $holiday->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Date</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-primary">{{ $holiday->date ? $holiday->date->format('d M Y') : '-' }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($holiday->status == 1)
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

            <!-- Associated Locations -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Associated Locations</h5>
                </div>
                <div class="card-body">
                    @if($holiday->locations->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($holiday->locations as $location)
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

            <!-- Associated Categories -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Associated Categories</h5>
                </div>
                <div class="card-body">
                    @if($holiday->categories->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($holiday->categories as $category)
                                <div class="d-flex align-items-center p-2 border rounded">
                                    <div class="avatar avatar-sm border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-category"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $category->name }}</h6>
                                        <small class="text-muted">{{ $category->code }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti ti-category text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 mt-2">No categories associated</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Associated Shifts -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Associated Shifts</h5>
                </div>
                <div class="card-body">
                    @if($holiday->shifts->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($holiday->shifts as $shift)
                                <div class="d-flex align-items-center p-2 border rounded">
                                    <div class="avatar avatar-sm border avatar-rounded bg-info text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-clock"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $shift->name }}</h6>
                                        <small class="text-muted">{{ $shift->code }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti ti-clock text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 mt-2">No shifts associated</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Additional Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Additional Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created By:</span>
                            @if($holiday->createdBy)
                            <span class="fw-medium">{{ $holiday->createdBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Created Date:</span>
                            <span class="fw-medium">{{ $holiday->created_at ? $holiday->created_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Updated By:</span>
                            @if($holiday->updatedBy)
                            <span class="fw-medium">{{ $holiday->updatedBy->name }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Last Updated:</span>
                            <span class="fw-medium">{{ $holiday->updated_at ? $holiday->updated_at->format('d M Y, h:i A') : '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Locations:</span>
                            <span class="fw-medium badge badge-primary">{{ $holiday->locations->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Categories:</span>
                            <span class="fw-medium badge badge-success">{{ $holiday->categories->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Shifts:</span>
                            <span class="fw-medium badge badge-info">{{ $holiday->shifts->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Holiday Details -->
</div>
@endsection

