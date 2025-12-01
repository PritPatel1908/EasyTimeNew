@extends('bash')
@push('meta_title')
    Shift Rotations
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Shift Rotations</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i
                                class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        Shift & Schedule
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Shift Rotation List</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
            <div class="mb-2">
                <a href="{{ route('shift-rotations.create') }}"
                    class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                    Shift Rotation</a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Shift Rotation List -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Shift Rotation List</h5>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                <div class="me-3">
                    <div class="input-icon-end position-relative">
                        <input type="text" class="form-control date-range bookingrange"
                            placeholder="dd/mm/yyyy - dd/mm/yyyy"
                            value="{{ $defaultStartDate->format('d/m/Y') }} - {{ $defaultEndDate->format('d/m/Y') }}">
                        <span class="input-icon-addon">
                            <i class="ti ti-chevron-down"></i>
                        </span>
                    </div>
                </div>
                <div class="dropdown me-3">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        Select Status
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end p-3">
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">All Status</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">Deleted</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="custom-datatable-filter table-responsive">
                <table class="table datatable">
                    <thead class="thead-light">
                        <tr>
                            <th class="no-sort">
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="checkbox" id="select-all">
                                </div>
                            </th>
                            <th>Code</th>
                            <th>Start Date</th>
                            <th>Skip Month End</th>
                            <th>Skip Year End</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shiftRotations ?? [] as $rotation)
                        <tr>
                            <td>
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="checkbox" value="{{ $rotation->id }}">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center">
                                        <i class="ti ti-arrows-shuffle"></i>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="fw-medium">{{ $rotation->code }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">
                                    {{ $rotation->start_date ? $rotation->start_date->format('d M Y') : '-' }}
                                </span>
                            </td>
                            <td>
                                @if($rotation->skip_days_on_month_end)
                                    <span class="badge badge-success badge-xs">Yes</span>
                                @else
                                    <span class="badge badge-light badge-xs">No</span>
                                @endif
                            </td>
                            <td>
                                @if($rotation->skip_days_on_year_end)
                                    <span class="badge badge-success badge-xs">Yes</span>
                                @else
                                    <span class="badge badge-light badge-xs">No</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $isDeleted = $rotation->deleted_at !== null || (!empty($rotation->is_deleted) && $rotation->is_deleted);
                                @endphp
                                @if($isDeleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-trash me-1"></i>Deleted
                                    </span>
                                @elseif($rotation->shift_status)
                                    <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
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
                            </td>
                            <td>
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
                            </td>
                            <td>
                                <span class="text-muted">{{ $rotation->created_at ? $rotation->created_at->format('d M Y') : '-' }}</span>
                            </td>
                            <td>
                                <div class="action-icon d-inline-flex">
                                    <a href="{{ route('shift-rotations.show', $rotation->id) }}" class="me-2" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    @if($isDeleted)
                                        <a href="#" onclick="restoreShiftRotation({{ $rotation->id }}, '{{ $rotation->code }}')" class="me-2" title="Restore">
                                            <i class="ti ti-refresh text-success"></i>
                                        </a>
                                        <a href="#" onclick="permanentDeleteShiftRotation({{ $rotation->id }}, '{{ $rotation->code }}')" title="Permanent Delete">
                                            <i class="ti ti-trash-x text-danger"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('shift-rotations.edit', $rotation->id) }}" class="me-2" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <a href="{{ route('shift-rotations.clone', $rotation->id) }}" class="me-2" title="Clone">
                                            <i class="ti ti-copy"></i>
                                        </a>
                                        <a href="#" onclick="deleteShiftRotation({{ $rotation->id }}, '{{ $rotation->code }}')" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ti ti-arrows-shuffle text-muted" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2 text-muted">No shift rotations found</h6>
                                    <p class="text-muted mb-0">Start by adding your first shift rotation</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTables for this specific table if it has data
        setTimeout(function() {
            const $table = $('.datatable').first();
            if ($table.length) {
                const $tbody = $table.find('tbody');
                const $rows = $tbody.find('tr');
                
                // Check if only empty state row exists (has colspan)
                if ($rows.length === 1 && $rows.find('td[colspan]').length > 0) {
                    // Hide any DataTables info if it appears
                    $('.dataTables_info').hide();
                    // Update or hide pagination text
                    $('*').each(function() {
                        const text = $(this).text().trim();
                        if (text.match(/Showing.*entries/i)) {
                            $(this).hide();
                        }
                    });
                } else {
                    // If table wasn't initialized and has data, initialize it now
                    if (!$table.hasClass('dataTable')) {
                        $table.DataTable({
                            "bFilter": true,
                            "ordering": true,
                            "info": true,
                            "language": {
                                search: ' ',
                                sLengthMenu: 'Row Per Page _MENU_ Entries',
                                searchPlaceholder: "Search",
                                info: "Showing _START_ - _END_ of _TOTAL_ entries",
                                paginate: {
                                    next: '<i class="ti ti-chevron-right"></i>',
                                    previous: '<i class="ti ti-chevron-left"></i> '
                                },
                            }
                        });
                    }
                }
            }
        }, 100);
    });
</script>
@endsection

@push('scripts')
<script>
    function deleteShiftRotation(id, code) {
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete rotation "${code}". This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/shift-rotations/${id}`;
                form.style.display = 'none';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    function restoreShiftRotation(id, code) {
        Swal.fire({
            title: 'Restore Shift Rotation?',
            text: `Are you sure you want to restore "${code}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/shift-rotations/${id}/restore`;
                form.style.display = 'none';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    function permanentDeleteShiftRotation(id, code) {
        Swal.fire({
            title: 'Permanent Delete?',
            text: `Are you sure you want to permanently delete "${code}"? This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete permanently!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Checking...',
                    text: 'Please wait while we check for dependencies.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch(`/shift-rotations/${id}/check-dependencies`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.canDelete) {
                        Swal.fire({
                            title: 'Deleting Permanently...',
                            text: 'Please wait while we permanently delete the shift rotation.',
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/shift-rotations/${id}/permanent-delete`;
                        form.style.display = 'none';

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        form.appendChild(csrfToken);

                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        Swal.fire({
                            title: 'Cannot Delete',
                            text: data.message || 'This shift rotation is being used in other records and cannot be permanently deleted.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .catch(() => {
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while checking dependencies. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc3545'
                    });
                });
            }
        });
    }

    $(document).ready(function() {
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: {!! json_encode(session('success')) !!},
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#28a745',
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Error!',
                text: {!! json_encode(session('error')) !!},
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545',
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: true
            });
        @endif

        const defaultStartDate = moment('{{ $defaultStartDate->format('Y-m-d') }}', 'YYYY-MM-DD');
        const defaultEndDate = moment('{{ $defaultEndDate->format('Y-m-d') }}', 'YYYY-MM-DD');
        
        $('.bookingrange').daterangepicker({
            autoUpdateInput: true,
            locale: {
                cancelLabel: 'Clear',
                format: 'DD/MM/YYYY',
                separator: ' - ',
                applyLabel: 'Apply',
                fromLabel: 'From',
                toLabel: 'To',
                customRangeLabel: 'Custom',
                daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
                monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                firstDay: 1
            },
            startDate: defaultStartDate,
            endDate: defaultEndDate,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        });
        
        setTimeout(function() {
            filterByDate(defaultStartDate, defaultEndDate);
        }, 200);

        $('.bookingrange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            filterByDate(picker.startDate, picker.endDate);
        });

        $('.bookingrange').on('cancel.daterangepicker', function() {
            $(this).val('');
            clearDateFilter();
        });

        function filterByDate(startDate, endDate) {
            try {
                let visibleCount = 0;
                let totalCount = 0;

                const $table = $('.table-responsive table tbody, .card-body table tbody').first();

                $table.find('tr').each(function() {
                    const $row = $(this);
                    if ($row.find('td[colspan]').length === 0) {
                        totalCount++;
                    }
                });

                $table.find('tr').each(function() {
                    const $row = $(this);

                    if ($row.find('td[colspan]').length > 0) {
                        return;
                    }

                    const createdDateText = $row.find('td').eq(8).text().trim();
                    let shouldShow = true;

                    if (createdDateText && createdDateText !== '-') {
                        let rowDate = moment(createdDateText, 'DD MMM YYYY');
                        if (!rowDate.isValid()) {
                            rowDate = moment(createdDateText, 'DD-MM-YYYY');
                        }
                        if (!rowDate.isValid()) {
                            rowDate = moment(createdDateText, 'YYYY-MM-DD');
                        }

                        if (rowDate.isValid()) {
                            const isInRange = rowDate.isSameOrAfter(startDate, 'day') && rowDate.isSameOrBefore(endDate, 'day');
                            shouldShow = isInRange;
                        }
                    }

                    if (shouldShow) {
                        $row.show();
                        visibleCount++;
                    } else {
                        $row.hide();
                    }
                });
            } catch (error) {
                $('.table-responsive table tbody tr, .card-body table tbody tr').show();
            }
        }

        function clearDateFilter() {
            const $table = $('.table-responsive table tbody, .card-body table tbody').first();
            $table.find('tr').show();
        }

        $('.dropdown-item').on('click', function() {
            try {
                const statusText = $(this).text().trim();
                const $dropdown = $(this).closest('.dropdown');
                const $button = $dropdown.find('.dropdown-toggle');

                $button.text(statusText);

                if (statusText === 'All Status' || statusText === 'Deleted') {
                    loadWithDeleted(statusText);
                    return;
                }

                filterExisting(statusText);
            } catch (error) {
                const $table = $('.table-responsive table tbody, .card-body table tbody').first();
                $table.find('tr').show();
            }
        });

        function loadWithDeleted(statusText) {
            const $table = $('.table-responsive table tbody, .card-body table tbody').first();
            $table.html('<tr><td colspan="10" class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>');

            $.ajax({
                url: '{{ route("shift-rotations") }}',
                method: 'GET',
                data: { include_deleted: true },
                success: function(response) {
                    const $response = $(response);
                    const $newBody = $response.find('.table-responsive table tbody, .card-body table tbody').first();

                    if ($newBody.length > 0) {
                        $table.html($newBody.html());
                        filterByStatus(statusText);
                    } else {
                        $table.html('<tr><td colspan="10" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-arrows-shuffle text-muted" style="font-size: 3rem;"></i><h6 class="mt-2 text-muted">No shift rotations found</h6><p class="text-muted mb-0">No shift rotations available</p></div></td></tr>');
                    }
                },
                error: function() {
                    $table.html('<tr><td colspan="10" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-alert-circle text-danger" style="font-size: 3rem;"></i><h6 class="mt-2 text-danger">Error loading records</h6><p class="text-muted mb-0">Please try again later</p></div></td></tr>');
                }
            });
        }

        function filterExisting(statusText) {
            const $table = $('.table-responsive table tbody, .card-body table tbody').first();

            $table.find('tr').each(function() {
                const $row = $(this);
                if ($row.find('td[colspan]').length > 0) {
                    return;
                }

                const statusColumn = $row.find('td').eq(5);
                const statusBadge = statusColumn.find('.badge');

                let shouldShow = false;

                if (statusText === 'Active') {
                    if (statusBadge.hasClass('badge-success')) {
                        shouldShow = true;
                    }
                } else if (statusText === 'Inactive') {
                    if (statusBadge.hasClass('badge-danger')) {
                        shouldShow = true;
                    }
                } else {
                    shouldShow = true;
                }

                if (shouldShow) {
                    $row.show();
                } else {
                    $row.hide();
                }
            });
        }

        function filterByStatus(statusText) {
            const $table = $('.table-responsive table tbody, .card-body table tbody').first();

            $table.find('tr').each(function() {
                const $row = $(this);
                if ($row.find('td[colspan]').length === 0) {
                    const statusColumn = $row.find('td').eq(5);
                    const statusBadge = statusColumn.find('.badge');
                    const statusTextContent = statusColumn.text().trim();

                    let shouldShow = false;

                    if (statusText === 'Active') {
                        if (statusBadge.hasClass('badge-success')) {
                            shouldShow = true;
                        }
                    } else if (statusText === 'Inactive') {
                        if (statusBadge.hasClass('badge-danger')) {
                            shouldShow = true;
                        }
                    } else if (statusText === 'Deleted') {
                        if (statusTextContent.includes('Deleted')) {
                            shouldShow = true;
                        }
                    } else if (statusText === 'All Status') {
                        shouldShow = true;
                    }

                    if (shouldShow) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                }
            });
        }
    });
</script>
@endpush




