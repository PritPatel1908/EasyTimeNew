@extends('bash')
@push('meta_title')
    View Financial Year
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Financial Year</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('financial_years') }}">Financial Years</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">View Financial Year</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="{{ route('financial_years.edit', $financialYear->id) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-edit me-2"></i>Edit Financial Year
                </a>
            </div>
            <div class="mb-2">
                <a href="{{ route('financial_years') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Financial Years
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Financial Year Details -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Financial Year Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Financial Year Name</label>
                                <p class="form-control-plaintext">{{ $financialYear->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Financial Year Code</label>
                                <p class="form-control-plaintext">{{ $financialYear->code }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Start Date</label>
                                <p class="form-control-plaintext">{{ $financialYear->start_date ? $financialYear->start_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">End Date</label>
                                <p class="form-control-plaintext">{{ $financialYear->end_date ? $financialYear->end_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($financialYear->is_deleted)
                                        <span class="badge badge-secondary d-inline-flex align-items-center">
                                            <i class="ti ti-trash me-1"></i>Deleted
                                        </span>
                                    @elseif($financialYear->status == 1)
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Is Started</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-{{ $financialYear->is_started ? 'success' : 'secondary' }}">
                                        {{ $financialYear->is_started ? 'Yes' : 'No' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Is Closed</label>
                                <p class="form-control-plaintext">
                                    <span class="badge badge-{{ $financialYear->is_closed ? 'warning' : 'secondary' }}">
                                        {{ $financialYear->is_closed ? 'Yes' : 'No' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Associated Locations</label>
                                <div class="form-control-plaintext">
                                    @php $locationIds = (array)($financialYear->location_id ?? []); @endphp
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
                                    @php $companyIds = (array)($financialYear->company_id ?? []); @endphp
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
                            @if($financialYear->createdBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $financialYear->createdBy->name }}</h6>
                                        <small class="text-muted">{{ $financialYear->createdBy->code }}</small>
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
                            {{ $financialYear->created_at ? $financialYear->created_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Updated By</label>
                        <div class="form-control-plaintext">
                            @if($financialYear->updatedBy)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                        <i class="ti ti-user"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-medium">{{ $financialYear->updatedBy->name }}</h6>
                                        <small class="text-muted">{{ $financialYear->updatedBy->code }}</small>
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
                            {{ $financialYear->updated_at ? $financialYear->updated_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>

                    @if($financialYear->is_deleted && $financialYear->deletedBy)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted By</label>
                        <div class="form-control-plaintext">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs border avatar-rounded bg-danger text-white d-flex align-items-center justify-content-center me-2">
                                    <i class="ti ti-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $financialYear->deletedBy->name }}</h6>
                                    <small class="text-muted">{{ $financialYear->deletedBy->code }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deleted Date</label>
                        <p class="form-control-plaintext">
                            {{ $financialYear->deleted_at ? $financialYear->deleted_at->format('d M Y, h:i A') : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /Financial Year Details -->
</div>
@endsection
