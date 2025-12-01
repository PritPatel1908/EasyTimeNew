@extends('bash')
@push('meta_title')
    View Designation
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Designation</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('designations') }}">Designations</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Designation</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('designations.edit', $designation->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Designation
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('designations') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Designations
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Designation Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Designation Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Designation Name</label>
                                <p class="form-control-plaintext">{{ $designation->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Designation Code</label>
                                <p class="form-control-plaintext">{{ $designation->code }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($designation->is_deleted)
                                        <span class="badge badge-secondary d-inline-flex align-items-center">
                                            <i class="ti ti-trash me-1"></i>Deleted
                                        </span>
                                    @elseif($designation->status == 1)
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
                                    @php
                                        $locations = $designation->locations();
                                    @endphp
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
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Associated Companies</label>
                                <div class="form-control-plaintext">
                                    @php
                                        $companies = $designation->companies();
                                    @endphp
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

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Associated Categories</label>
                                <div class="form-control-plaintext">
                                    @php
                                        $categories = $designation->categories();
                                    @endphp
                                    @if($categories->count() > 0)
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($categories as $category)
                                                <span class="badge badge-info">{{ $category->name }} ({{ $category->code }})</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">No categories associated</span>
                                    @endif
                                </div>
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
                            @if($designation->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $designation->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $designation->createdBy->code }}</small>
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
                            {{ $designation->created_at ? $designation->created_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated By</label>
                        <div class="form-control-plaintext">
                            @if($designation->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $designation->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $designation->updatedBy->code }}</small>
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
                            {{ $designation->updated_at ? $designation->updated_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    @if($designation->is_deleted && $designation->deletedBy)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted By</label>
                        <div class="form-control-plaintext">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs border avatar-rounded bg-danger text-white d-flex align-items-center justify-content-center me-2">
                                    <i class="ti ti-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $designation->deletedBy->name }}</h6>
                                    <small class="text-muted">{{ $designation->deletedBy->code }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted Date</label>
                        <p class="form-control-plaintext">
                            {{ $designation->deleted_at ? $designation->deleted_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /Designation Details -->
</div>
@endsection

