@extends('bash')
@push('meta_title')
    Financial Years
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Financial Years</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i
                                class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        Masters
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Financial Year List</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
            @if(isset($hasStartedYear) && $hasStartedYear && isset($startedYear))
                <div class="mb-2 me-2">
                    <div class="alert alert-warning d-flex align-items-center mb-0 py-2 px-3">
                        <i class="ti ti-info-circle me-2"></i>
                        <span>Financial Year "{{ $startedYear->name }}" is currently active. Close it to create a new one.</span>
                    </div>
                </div>
            @endif
            <div class="mb-2">
                @if(isset($hasStartedYear) && $hasStartedYear)
                    <a href="javascript:void(0);"
                        class="btn btn-primary d-flex align-items-center disabled"
                        title="Cannot create new financial year while one is active"
                        style="opacity: 0.6; cursor: not-allowed;">
                        <i class="ti ti-circle-plus me-2"></i>Add Financial Year
                    </a>
                @else
                    <a href="{{ route('financial_years.create') }}"
                        class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Financial Year
                    </a>
                @endif
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Financial Year List -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Financial Year List</h5>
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
                            <th>Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Locations</th>
                            <th>Companies</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($financialYears ?? [] as $financialYear)
                        <tr>
                            <td>
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="checkbox" value="{{ $financialYear->id }}">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center">
                                        <i class="ti ti-calendar"></i>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="fw-medium">{{ $financialYear->name }}</h6>
                                        <span class="fs-12 fw-normal text-muted">{{ $financialYear->code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $financialYear->start_date ? $financialYear->start_date->format('d M Y') : '-' }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ $financialYear->end_date ? $financialYear->end_date->format('d M Y') : '-' }}</span>
                            </td>
                            <td>
                                @php
                                    $locationIds = (array)($financialYear->location_id ?? []);
                                @endphp
                                @if(!empty($locationIds))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(($locations ?? collect())->whereIn('id', $locationIds) as $location)
                                            <span class="badge badge-primary badge-xs">{{ $location->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $companyIds = (array)($financialYear->company_id ?? []);
                                @endphp
                                @if(!empty($companyIds))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(($companies ?? collect())->whereIn('id', $companyIds) as $company)
                                            <span class="badge badge-success badge-xs">{{ $company->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($financialYear->is_deleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-trash me-1"></i>Deleted
                                    </span>
                                @elseif($financialYear->status == 1)
                                    <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Inactive
                                    </span>
                                @endif
                                @if($financialYear->is_started)
                                    <span class="badge badge-info badge-xs mt-1 d-block">Started</span>
                                @endif
                                @if($financialYear->is_closed)
                                    <span class="badge badge-warning badge-xs mt-1 d-block">Closed</span>
                                @endif
                            </td>
                            <td>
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
                            </td>
                            <td>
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
                            </td>
                            <td>
                                <span class="text-muted">{{ $financialYear->created_at ? $financialYear->created_at->format('d M Y') : '-' }}</span>
                            </td>
                            <td>
                                <div class="action-icon d-inline-flex">
                                    @if($financialYear->is_deleted)
                                        {{-- Actions for deleted records --}}
                                        <a href="{{ route('financial_years.show', $financialYear->id) }}" class="me-2" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="#" onclick="restoreFinancialYear({{ $financialYear->id }}, '{{ $financialYear->name }}')" class="me-2" title="Restore">
                                            <i class="ti ti-refresh text-success"></i>
                                        </a>
                                        <a href="#" onclick="permanentDeleteFinancialYear({{ $financialYear->id }}, '{{ $financialYear->name }}')" title="Permanent Delete">
                                            <i class="ti ti-trash-x text-danger"></i>
                                        </a>
                                    @else
                                        {{-- Actions for active records --}}
                                        <a href="{{ route('financial_years.show', $financialYear->id) }}" class="me-2" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('financial_years.edit', $financialYear->id) }}" class="me-2" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <a href="{{ route('financial_years.clone', $financialYear->id) }}" class="me-2" title="Clone">
                                            <i class="ti ti-copy"></i>
                                        </a>
                                        @if(!$financialYear->is_started && !$financialYear->is_closed)
                                            <a href="#" onclick="startFinancialYear({{ $financialYear->id }}, '{{ $financialYear->name }}')" class="me-2" title="Start Financial Year">
                                                <i class="ti ti-player-play text-success"></i>
                                            </a>
                                        @endif
                                        @if($financialYear->is_started && !$financialYear->is_closed)
                                            <a href="#" onclick="closeFinancialYear({{ $financialYear->id }}, '{{ $financialYear->name }}')" class="me-2" title="Close Financial Year">
                                                <i class="ti ti-player-stop text-warning"></i>
                                            </a>
                                        @endif
                                        <a href="#" onclick="deleteFinancialYear({{ $financialYear->id }}, '{{ $financialYear->name }}')" title="Delete">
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
                                    <i class="ti ti-calendar text-muted" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2 text-muted">No financial years found</h6>
                                    <p class="text-muted mb-0">Start by adding your first financial year</p>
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
    // Global function for delete financial year
    function deleteFinancialYear(financialYearId, financialYearName) {
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete "${financialYearName}". This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait while we delete the financial year.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/financial_years/${financialYearId}`;
                form.style.display = 'none';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add method override for DELETE
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);

                // Submit the form
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Global function for restore financial year
    function restoreFinancialYear(financialYearId, financialYearName) {
        Swal.fire({
            title: 'Restore Financial Year?',
            text: `Are you sure you want to restore "${financialYearName}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Restoring...',
                    text: 'Please wait while we restore the financial year.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/financial_years/${financialYearId}/restore`;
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

    // Global function for permanent delete financial year
    function permanentDeleteFinancialYear(financialYearId, financialYearName) {
        Swal.fire({
            title: 'Permanent Delete?',
            text: `Are you sure you want to permanently delete "${financialYearName}"? This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete permanently!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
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

                // Check for dependencies first
                fetch(`/financial_years/${financialYearId}/check-dependencies`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.canDelete) {
                        // No dependencies, proceed with permanent delete
                        Swal.fire({
                            title: 'Deleting Permanently...',
                            text: 'Please wait while we permanently delete the financial year.',
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Create and submit form for permanent delete
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/financial_years/${financialYearId}/permanent-delete`;
                        form.style.display = 'none';

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        form.appendChild(csrfToken);

                        document.body.appendChild(form);
                        form.submit();
                    } else {
                        // Has dependencies, show warning
                        Swal.fire({
                            title: 'Cannot Delete',
                            text: data.message || 'This financial year is being used in other records and cannot be permanently deleted.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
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

    // Global function for start financial year
    function startFinancialYear(financialYearId, financialYearName) {
        Swal.fire({
            title: 'Start Financial Year?',
            text: `Are you sure you want to start "${financialYearName}"? This will prevent creating new financial years until this one is closed.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, start it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Starting...',
                    text: 'Please wait while we start the financial year.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/financial_years/${financialYearId}/start`;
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

    // Global function for close financial year
    function closeFinancialYear(financialYearId, financialYearName) {
        Swal.fire({
            title: 'Close Financial Year?',
            text: `Are you sure you want to close "${financialYearName}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ff9800',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, close it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                Swal.fire({
                    title: 'Closing...',
                    text: 'Please wait while we close the financial year.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/financial_years/${financialYearId}/close`;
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

    $(document).ready(function() {
        // Check for success message and show SweetAlert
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
            }).then(() => {
                // Optionally reload if needed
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

        // Date range filter functionality
        // Get default dates from server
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

        // Apply default filter on page load after table is ready
        setTimeout(function() {
            filterFinancialYearsByDate(defaultStartDate, defaultEndDate);
        }, 200);

        $('.bookingrange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            filterFinancialYearsByDate(picker.startDate, picker.endDate);
        });

        $('.bookingrange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            clearDateFilter();
        });

        function filterFinancialYearsByDate(startDate, endDate) {
            try {
                let visibleCount = 0;
                let totalCount = 0;

                // Target only the financial years table specifically
                const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();

                // First, count total rows (excluding empty state row)
                $financialYearsTable.find('tr').each(function() {
                    const $row = $(this);
                    // Skip the empty state row (colspan row)
                    if ($row.find('td[colspan]').length === 0) {
                        totalCount++;
                    }
                });

                $financialYearsTable.find('tr').each(function() {
                    const $row = $(this);

                    // Skip the empty state row (colspan row)
                    if ($row.find('td[colspan]').length > 0) {
                        return;
                    }

                    // Get Created Date from column 9 (0-based: checkbox=0, name=1, start_date=2, end_date=3, locations=4, companies=5, status=6, created_by=7, updated_by=8, created_date=9)
                    const createdDateText = $row.find('td:eq(9)').text().trim();

                    let shouldShow = false;

                    if (createdDateText && createdDateText !== '-') {
                        // Try multiple date formats
                        let rowDate = moment(createdDateText, 'DD MMM YYYY');
                        if (!rowDate.isValid()) {
                            rowDate = moment(createdDateText, 'DD-MM-YYYY');
                        }
                        if (!rowDate.isValid()) {
                            rowDate = moment(createdDateText, 'YYYY-MM-DD');
                        }
                        if (!rowDate.isValid()) {
                            // If it's just a number, assume it's the day of current month
                            if (/^\d{1,2}$/.test(createdDateText)) {
                                const day = parseInt(createdDateText);
                                rowDate = moment().date(day);
                            } else {
                                rowDate = moment(createdDateText);
                            }
                        }

                        if (rowDate.isValid()) {
                            // Check if date is within range (inclusive)
                            const isInRange = rowDate.isSameOrAfter(startDate, 'day') && rowDate.isSameOrBefore(endDate, 'day');

                            if (isInRange) {
                                shouldShow = true;
                            }
                        } else {
                            // If date parsing fails, show the row
                            shouldShow = true;
                        }
                    } else {
                        // If no date, show the row
                        shouldShow = true;
                    }

                    if (shouldShow) {
                        $row.show();
                        visibleCount++;
                    } else {
                        $row.hide();
                    }
                });

                // Update pagination text with actual visible count - show visible count only
                updatePaginationText(visibleCount, visibleCount);
            } catch (error) {
                // Show all rows if there's an error
                $('.table-responsive table tbody tr, .card-body table tbody tr').show();
                const totalRows = $('.table-responsive table tbody tr, .card-body table tbody tr').not(':has(td[colspan])').length;
                updatePaginationText(totalRows, totalRows);
            }
        }

        function clearDateFilter() {
            // Target only the financial years table specifically
            const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();
            $financialYearsTable.find('tr').show();
            // Reset pagination text to show all records (excluding empty state row)
            const totalRows = $financialYearsTable.find('tr').not(':has(td[colspan])').length;
            updatePaginationText(totalRows, totalRows);
        }

        function updatePaginationText(visibleCount, totalCount) {
            try {
                let found = false;

                // Method 1: Look for elements that contain the exact pattern
                $('*').each(function() {
                    const $el = $(this);
                    const text = $el.text().trim();

                    // Check if this element contains the pagination pattern and has no child elements with the same pattern
                    if (text.match(/^Showing \d+ - \d+ of \d+ entries$/) && $el.find('*').filter(function() {
                        return $(this).text().trim().match(/^Showing \d+ - \d+ of \d+ entries$/);
                    }).length === 0) {
                        if (visibleCount === 0) {
                            $el.hide();
                        } else {
                            $el.text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show();
                        }
                        found = true;
                        return false; // Break out of the loop
                    }
                });

                // Method 2: If not found, look for elements containing "Showing" and "entries"
                if (!found) {
                    $('*').filter(function() {
                        const text = $(this).text().trim();
                        return text.includes('Showing') && text.includes('entries') &&
                               !$(this).find('*').filter(function() {
                                   return $(this).text().trim().includes('Showing') && $(this).text().trim().includes('entries');
                               }).length;
                    }).each(function() {
                        if (visibleCount === 0) {
                            $(this).hide();
                        } else {
                            $(this).text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show();
                        }
                        found = true;
                        return false; // Break out of the loop
                    });
                }

                // Method 3: Look in common pagination areas
                if (!found) {
                    const selectors = [
                        '.dataTables_info',
                        '.pagination-info',
                        '.showing-entries',
                        '.dataTables_length',
                        '.pagination',
                        '.table-info',
                        '.page-info',
                        '[class*="pagination"]',
                        '[class*="info"]'
                    ];

                    selectors.forEach(selector => {
                        if (found) return;

                        $(selector).each(function() {
                            const $el = $(this);
                            if ($el.text().includes('Showing') || $el.text().includes('entries')) {
                                if (visibleCount === 0) {
                                    $el.hide();
                                } else {
                                    $el.text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show();
                                }
                                found = true;
                                return false; // Break out of the loop
                            }
                        });
                    });
                }

                // Method 4: Create a new element if nothing found
                if (!found) {
                    // Look for a good place to add the pagination text
                    const $container = $('.table-responsive, .card-body, .dataTables_wrapper').first();
                    if ($container.length) {
                        let $paginationText = $container.find('.pagination-text');
                        if ($paginationText.length === 0) {
                            $paginationText = $('<div class="pagination-text text-muted small mb-2"></div>');
                            $container.append($paginationText);
                        }
                        if (visibleCount === 0) {
                            $paginationText.hide();
                        } else {
                            $paginationText.text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show();
                        }
                        found = true;
                    }
                }

                if (!found) {
                }
            } catch (error) {
            }
        }

        // Status filter functionality - scope to status dropdown only
        $('.card-header .dropdown-menu .dropdown-item').on('click', function() {
            try {
                const statusText = $(this).text().trim();
                const $dropdown = $(this).closest('.dropdown');
                const $button = $dropdown.find('.dropdown-toggle');

                // Update button text
                $button.text(statusText);

                // If "All Status" or "Deleted" is selected, load deleted records
                if (statusText === 'All Status' || statusText === 'Deleted') {
                    loadRecordsWithDeleted(statusText);
                    return;
                }

                // For other statuses, filter existing records
                filterExistingRecords(statusText);
            } catch (error) {
                // Show all rows if there's an error
                const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();
                $financialYearsTable.find('tr').show();
                const totalRows = $financialYearsTable.find('tr').not(':has(td[colspan])').length;
                updatePaginationText(totalRows, totalRows);
            }
        });

        // Function to load records including deleted ones
        function loadRecordsWithDeleted(statusText) {
            // Show loading state
            const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();
            $financialYearsTable.html('<tr><td colspan="11" class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>');

            // Make AJAX request to load all records including deleted
            $.ajax({
                url: '{{ route("financial_years") }}',
                method: 'GET',
                data: { include_deleted: true },
                success: function(response) {
                    // Parse the response and extract the table body
                    const $response = $(response);
                    const $newTableBody = $response.find('.table-responsive table tbody, .card-body table tbody').first();

                    if ($newTableBody.length > 0) {
                        // Replace current table body with new one
                        $financialYearsTable.html($newTableBody.html());

                        // Filter based on status
                        filterRecordsByStatus(statusText);
                    } else {
                        // Show no records message
                        $financialYearsTable.html('<tr><td colspan="11" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-calendar text-muted" style="font-size: 3rem;"></i><h6 class="mt-2 text-muted">No financial years found</h6><p class="text-muted mb-0">No financial years available</p></div></td></tr>');
                        updatePaginationText(0, 0);
                    }
                },
                error: function() {
                    // Show error message
                    $financialYearsTable.html('<tr><td colspan="11" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-alert-circle text-danger" style="font-size: 3rem;"></i><h6 class="mt-2 text-danger">Error loading records</h6><p class="text-muted mb-0">Please try again later</p></div></td></tr>');
                    updatePaginationText(0, 0);
                }
            });
        }

        // Function to filter existing records (without loading deleted)
        function filterExistingRecords(statusText) {
            let visibleCount = 0;
            let totalCount = 0;

            // Target only the financial years table specifically
            const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();

            // First, count total rows (excluding empty state row)
            $financialYearsTable.find('tr').each(function() {
                const $row = $(this);
                // Skip the empty state row (colspan row)
                if ($row.find('td[colspan]').length === 0) {
                    totalCount++;
                }
            });

            // Filter rows based on status
            $financialYearsTable.find('tr').each(function() {
                const $row = $(this);

                // Skip the empty state row (colspan row)
                if ($row.find('td[colspan]').length > 0) {
                    return;
                }

                const statusColumn = $row.find('td:eq(6)'); // Status column (7th column: checkbox=0, name=1, start_date=2, end_date=3, locations=4, companies=5, status=6)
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
                    // Show all non-deleted records for other options
                    shouldShow = true;
                }

                if (shouldShow) {
                    $row.show();
                    visibleCount++;
                } else {
                    $row.hide();
                }
            });

            // Update pagination text with actual visible count - show visible count only
            updatePaginationText(visibleCount, visibleCount);
        }

        // Function to filter records by status (after loading all records)
        function filterRecordsByStatus(statusText) {
            let visibleCount = 0;
            let totalCount = 0;

            const $financialYearsTable = $('.table-responsive table tbody, .card-body table tbody').first();

            $financialYearsTable.find('tr').each(function() {
                const $row = $(this);
                if ($row.find('td[colspan]').length === 0) {
                    totalCount++;

                const statusColumn = $row.find('td:eq(6)'); // Status column (checkbox=0, name=1, start_date=2, end_date=3, locations=4, companies=5, status=6)
                const statusBadge = statusColumn.find('.badge');
                const statusText_content = statusColumn.text().trim();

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
                        // Show only deleted records
                        if (statusText_content.includes('Deleted')) {
                            shouldShow = true;
                        }
                    } else if (statusText === 'All Status') {
                        // Show all records including deleted
                        shouldShow = true;
                    }

                    if (shouldShow) {
                        $row.show();
                        visibleCount++;
                    } else {
                        $row.hide();
                    }
                }
            });

            // Update pagination text - use visibleCount for both when filtering
            if (statusText === 'Deleted' || statusText === 'Active' || statusText === 'Inactive') {
                // For filtered views, only show visible count
                updatePaginationText(visibleCount, visibleCount);
            } else {
                // For "All Status", show total count
                updatePaginationText(visibleCount, totalCount);
            }
        }
    });
</script>
@endpush
