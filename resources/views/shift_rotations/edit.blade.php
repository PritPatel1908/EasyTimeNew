@extends('bash')
@push('meta_title')
    Edit Shift Rotation
@endpush
@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Edit Shift Rotation</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('shift-rotations') }}">Shift Rotations</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Shift Rotation</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="mb-2">
                <a href="{{ route('shift-rotations') }}" class="btn btn-secondary d-flex align-items-center">
                    <i class="ti ti-arrow-left me-2"></i>Back to Shift Rotations
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Shift Rotation Information</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $rotationValues = old(
                            'rotation_values',
                            $rotation->rotation_values
                                ->map(fn ($value) => ['shift_id' => $value->shift_id, 'days' => $value->days])
                                ->toArray()
                        );
                        if (empty($rotationValues)) {
                            $rotationValues = [['shift_id' => '', 'days' => '']];
                        } else {
                            $rotationValues = array_values($rotationValues);
                        }
                    @endphp

                    <form action="{{ route('shift-rotations.update', $rotation->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Rotation Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror"
                                       name="code" value="{{ old('code', $rotation->code) }}" placeholder="Enter rotation code" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                       name="start_date" value="{{ old('start_date', $rotation->start_date ? $rotation->start_date->format('Y-m-d') : '') }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label d-block">Skip Days on Month End</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="skip_month_end" name="skip_days_on_month_end" value="1"
                                           {{ old('skip_days_on_month_end', $rotation->skip_days_on_month_end) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="skip_month_end">Enable skipping days on month end</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label d-block">Skip Days on Year End</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="skip_year_end" name="skip_days_on_year_end" value="1"
                                           {{ old('skip_days_on_year_end', $rotation->skip_days_on_year_end) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="skip_year_end">Enable skipping days on year end</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('shift_status') is-invalid @enderror" name="shift_status" required>
                                    <option value="">Select Status</option>
                                    <option value="1" {{ old('shift_status', $rotation->shift_status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('shift_status', $rotation->shift_status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('shift_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @include('shift_rotations.partials.rotation-values-form', [
                            'rotationValues' => $rotationValues ?? [],
                            'shifts' => $shifts,
                            'shiftsJson' => $shiftsJson ?? [],
                        ])

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('shift-rotations') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>Update Shift Rotation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


