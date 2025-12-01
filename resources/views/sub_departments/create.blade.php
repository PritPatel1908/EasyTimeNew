@extends('bash')
@push('meta_title')
    {{ session('cloned_data') ? 'Clone Sub-Department' : 'Create Sub-Department' }}
@endpush
@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">{{ session('cloned_data') ? 'Clone Sub-Department' : 'Create Sub-Department' }}</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sub-departments') }}">Sub-Departments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ session('cloned_data') ? 'Clone Sub-Department' : 'Create Sub-Department' }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('sub-departments') }}" class="btn btn-secondary d-flex align-items-center"><i class="ti ti-arrow-left me-2"></i>Back to Sub-Departments</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header"><h5 class="card-title">{{ session('cloned_data') ? 'Cloned Sub-Department Information' : 'Sub-Department Information' }}</h5></div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    @if(session('cloned_data'))
                        <div class="alert alert-info d-flex align-items-center"><i class="ti ti-info-circle me-2"></i><span>You are cloning a sub-department. Please review and modify the details as needed before creating.</span></div>
                    @endif

                    <form action="{{ route('sub-departments.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Sub-Department Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', session('cloned_data.name')) }}" placeholder="Enter sub-department name" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Sub-Department Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ old('code', session('cloned_data.code')) }}" placeholder="Enter sub-department code" required>
                                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', session('cloned_data.email')) }}" placeholder="Enter email address">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="1" {{ old('status', session('cloned_data.status')) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', session('cloned_data.status')) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Associated Department <span class="text-danger">*</span></label>
                                    <select class="select2" name="department_id" required>
                                        <option value="">Select Department</option>
                                        @foreach($departments as $dept)
                                            @php
                                                $clonedDeptId = session('cloned_data.department_id') ?? null;
                                            @endphp
                                            <option value="{{ $dept->id }}" {{ old('department_id', $clonedDeptId) == $dept->id ? 'selected' : '' }}>{{ $dept->name }} ({{ $dept->code }})</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select department associated with this sub-department</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('sub-departments') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>{{ session('cloned_data') ? 'Clone Sub-Department' : 'Create Sub-Department' }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('.select2').select2({
            placeholder:'Select department',
            allowClear:false,
            width:'100%',
            minimumResultsForSearch: Infinity
        });
    });
</script>
@endpush


