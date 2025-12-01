@extends('bash')
@push('meta_title')
    View Sub-Department
@endpush
@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">View Sub-Department</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sub-departments') }}">Sub-Departments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Sub-Department</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2"><a href="{{ route('sub-departments.edit', $sd->id) }}" class="btn btn-primary d-flex align-items-center"><i class="ti ti-edit me-2"></i>Edit Sub-Department</a></div>
            <div class="mb-2"><a href="{{ route('sub-departments') }}" class="btn btn-secondary d-flex align-items-center"><i class="ti ti-arrow-left me-2"></i>Back to Sub-Departments</a></div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header"><h5 class="card-title">Sub-Department Information</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label class="form-label fw-semibold">Name</label><p class="form-control-plaintext">{{ $sd->name }}</p></div></div>
                        <div class="col-md-6"><div class="mb-3"><label class="form-label fw-semibold">Code</label><p class="form-control-plaintext">{{ $sd->code }}</p></div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label class="form-label fw-semibold">Email</label><p class="form-control-plaintext">@if($sd->email)<a href="mailto:{{ $sd->email }}" class="text-primary">{{ $sd->email }}</a>@else<span class="text-muted">-</span>@endif</p></div></div>
                        <div class="col-md-6"><div class="mb-3"><label class="form-label fw-semibold">Status</label><p class="form-control-plaintext">@if($sd->status == 1)<span class="badge badge-success d-inline-flex align-items-center"><i class="ti ti-point-filled me-1"></i>Active</span>@else<span class="badge badge-danger d-inline-flex align-items-center"><i class="ti ti-point-filled me-1"></i>Inactive</span>@endif</p></div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><div class="mb-3"><label class="form-label fw-semibold">Associated Departments</label><div class="form-control-plaintext">@php $deptIds = collect($sd->department_id ?? []); @endphp @if($deptIds->count()>0)<div class="d-flex flex-wrap gap-2">@foreach($deptIds as $deptId) @php $dept = \App\Models\Department::find($deptId); @endphp @if($dept)<span class="badge badge-primary">{{ $dept->name }} ({{ $dept->code }})</span>@endif @endforeach</div>@else<span class="text-muted">No departments associated</span>@endif</div></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h5 class="card-title">Audit Information</h5></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label fw-semibold">Created By</label><div class="form-control-plaintext">@if($sd->createdBy)<div class="d-flex align-items-center"><div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2"><i class="ti ti-user"></i></div><div><h6 class="mb-0 fw-medium">{{ $sd->createdBy->name }}</h6><small class="text-muted">{{ $sd->createdBy->code }}</small></div></div>@else<span class="text-muted">-</span>@endif</div></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Created Date</label><p class="form-control-plaintext">{{ $sd->created_at ? $sd->created_at->format('d M Y, h:i A') : '-' }}</p></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Updated By</label><div class="form-control-plaintext">@if($sd->updatedBy)<div class="d-flex align-items-center"><div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2"><i class="ti ti-user"></i></div><div><h6 class="mb-0 fw-medium">{{ $sd->updatedBy->name }}</h6><small class="text-muted">{{ $sd->updatedBy->code }}</small></div></div>@else<span class="text-muted">-</span>@endif</div></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Updated Date</label><p class="form-control-plaintext">{{ $sd->updated_at ? $sd->updated_at->format('d M Y, h:i A') : '-' }}</p></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


