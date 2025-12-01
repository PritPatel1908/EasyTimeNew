@extends('bash')
@push('meta_title')
    Absent Rules
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Absent Rules</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i
                                class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        Attendances
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Absent Rules List</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
            <div class="me-2 mb-2">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        <i class="ti ti-file-import me-1"></i>Import
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li>
                            <a href="{{ route('absent-rules.sample.download') }}" class="dropdown-item rounded-1">
                                <i class="ti ti-file-download me-1"></i>Download Sample
                            </a>
                        </li>
                        <li>
                            <label for="import-file" class="dropdown-item rounded-1 mb-0" style="cursor: pointer;">
                                <i class="ti ti-file-upload me-1"></i>Upload File
                            </label>
                            <input type="file" id="import-file" name="file" accept=".xlsx,.xls,.csv"
                                style="display: none;" onchange="uploadImportFile(this)"
                                title="File name must start with 'absent_rule_import_'">
                        </li>
                    </ul>
                </div>
            </div>
            <div class="me-2 mb-2">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        <i class="ti ti-file-export me-1"></i>Export
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end p-3">
                        <li>
                            <a href="javascript:void(0);" onclick="exportSelectedRecords('pdf')" class="dropdown-item rounded-1">
                                <i class="ti ti-file-type-pdf me-1"></i>Export as PDF
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" onclick="exportSelectedRecords('excel')" class="dropdown-item rounded-1">
                                <i class="ti ti-file-type-xls me-1"></i>Export as Excel
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mb-2">
                <a href="{{ route('absent-rules.create') }}"
                    class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                    Absent Rule</a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Absent Rules List -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Absent Rules List</h5>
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
                            <th>Description</th>
                            <th>Work Hr Less Than (Minutes)</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absentRules ?? [] as $absentRule)
                        <tr>
                            <td>
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="checkbox" value="{{ $absentRule->id }}">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center">
                                        <i class="ti ti-user-x"></i>
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="fw-medium">{{ $absentRule->code }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $absentRule->description ? \Illuminate\Support\Str::limit($absentRule->description, 50) : '-' }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ $absentRule->work_hr_less_than_minutes ?? '-' }} mins</span>
                            </td>
                            <td>
                                @if($absentRule->is_deleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-trash me-1"></i>Deleted
                                    </span>
                                @elseif($absentRule->status == 1)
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
                                @if($absentRule->createdBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2">
                                            <i class="ti ti-user"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-medium">{{ $absentRule->createdBy->name }}</h6>
                                            <small class="text-muted">{{ $absentRule->createdBy->code }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($absentRule->updatedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2">
                                            <i class="ti ti-user"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-medium">{{ $absentRule->updatedBy->name }}</h6>
                                            <small class="text-muted">{{ $absentRule->updatedBy->code }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted">{{ $absentRule->created_at ? $absentRule->created_at->format('d M Y') : '-' }}</span>
                            </td>
                            <td>
                                <div class="action-icon d-inline-flex">
                                    <a href="{{ route('absent-rules.show', $absentRule->id) }}" class="me-2" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    @if($absentRule->is_deleted)
                                        {{-- Actions for deleted records --}}
                                        <a href="#" onclick="restoreAbsentRule({{ $absentRule->id }}, '{{ $absentRule->code }}')" class="me-2" title="Restore">
                                            <i class="ti ti-refresh text-success"></i>
                                        </a>
                                        <a href="#" onclick="permanentDeleteAbsentRule({{ $absentRule->id }}, '{{ $absentRule->code }}')" title="Permanent Delete">
                                            <i class="ti ti-trash-x text-danger"></i>
                                        </a>
                                    @else
                                        {{-- Actions for active records --}}
                                        <a href="{{ route('absent-rules.edit', $absentRule->id) }}" class="me-2" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <a href="{{ route('absent-rules.clone', $absentRule->id) }}" class="me-2" title="Clone">
                                            <i class="ti ti-copy"></i>
                                        </a>
                                        <a href="#" onclick="deleteAbsentRule({{ $absentRule->id }}, '{{ $absentRule->code }}')" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ti ti-user-x text-muted" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2 text-muted">No absent rules found</h6>
                                    <p class="text-muted mb-0">Start by adding your first absent rule</p>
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
    // Global function for delete absent rule
    function deleteAbsentRule(absentRuleId, absentRuleCode) {
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete "${absentRuleCode}". This action cannot be undone!`,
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
                    text: 'Please wait while we delete the absent rule.',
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
                form.action = `/absent-rules/${absentRuleId}`;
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

    // Global function for restore absent rule
    function restoreAbsentRule(absentRuleId, absentRuleCode) {
        Swal.fire({
            title: 'Restore Absent Rule?',
            text: `Are you sure you want to restore "${absentRuleCode}"?`,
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
                    text: 'Please wait while we restore the absent rule.',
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
                form.action = `/absent-rules/${absentRuleId}/restore`;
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

    // Global function for permanent delete absent rule
    function permanentDeleteAbsentRule(absentRuleId, absentRuleCode) {
        Swal.fire({
            title: 'Permanent Delete?',
            text: `Are you sure you want to permanently delete "${absentRuleCode}"? This action cannot be undone!`,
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
                fetch(`/absent-rules/${absentRuleId}/check-dependencies`, {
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
                            text: 'Please wait while we permanently delete the absent rule.',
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
                        form.action = `/absent-rules/${absentRuleId}/permanent-delete`;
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
                            text: data.message || 'This absent rule is being used in other records and cannot be permanently deleted.',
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

    // Function to export selected records
    function exportSelectedRecords(format) {
        // Get all checked checkboxes (excluding select-all checkbox)
        const checkedBoxes = document.querySelectorAll('tbody input[type="checkbox"]:checked');
        const selectedIds = [];

        checkedBoxes.forEach(function(checkbox) {
            selectedIds.push(checkbox.value);
        });

        // Build the URL
        let url = '';
        if (format === 'excel') {
            url = '{{ route("absent-rules.export.excel") }}';
        } else if (format === 'pdf') {
            url = '{{ route("absent-rules.export.pdf") }}';
        }

        // If no checkboxes are selected, export all records
        if (selectedIds.length === 0) {
            Swal.fire({
                title: 'Export All Records',
                text: 'No records selected. Do you want to export all absent rules?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, export all!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading briefly, then redirect and close
                    Swal.fire({
                        title: 'Preparing Export...',
                        text: 'Please wait while we prepare your export.',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Close modal and start download after a short delay
                    setTimeout(() => {
                        Swal.close();
                        window.location.href = url;
                    }, 300);
                }
            });
        } else {
            // Show loading briefly, then redirect and close
            Swal.fire({
                title: 'Preparing Export...',
                text: 'Please wait while we prepare your export.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Close modal and start download after a short delay
            setTimeout(() => {
                Swal.close();
                window.location.href = url + '?selected_ids=' + selectedIds.join(',');
            }, 300);
        }
    }

    // Function to upload import file
    function uploadImportFile(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const fileName = file.name.toLowerCase();

            // Validate filename - should start with 'absent_rule_import_'
            if (!fileName.startsWith('absent_rule_import_')) {
                Swal.fire({
                    title: 'Invalid File Name!',
                    text: 'File name must start with "absent_rule_import_" to import absent rules. Please rename your file and try again.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545',
                    allowOutsideClick: false
                });

                // Clear the file input
                input.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            Swal.fire({
                title: 'Importing...',
                text: 'Please wait while we import the absent rules.',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '{{ route("absent-rules.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response && response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message || 'Absent rules imported successfully!',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#28a745',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: true,
                            allowOutsideClick: false
                        }).then(() => {
                            // Instant reload after user clicks OK
                            location.reload();
                        });
                    } else {
                        let errorHtml = response.message || 'Import completed with some issues.';

                        // Show detailed errors if available
                        if (response.errors && response.errors.length > 0) {
                            errorHtml += '<br><br><strong>Error Details:</strong><ul style="text-align: left; margin: 10px;">';
                            response.errors.forEach(function(error) {
                                errorHtml += '<li>' + error + '</li>';
                            });
                            errorHtml += '</ul>';
                        }

                        Swal.fire({
                            title: 'Warning!',
                            html: errorHtml,
                            icon: 'warning',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#ff9800'
                        }).then(() => {
                            if (response.count > 0) {
                                location.reload();
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'Import failed. Please try again.';

                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            let errorList = [];
                            for (let field in errors) {
                                errorList.push(errors[field].join(', '));
                            }
                            errorMessage = errorList.join('<br>');
                        }
                    } else if (xhr.responseText) {
                        try {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(xhr.responseText, 'text/html');
                            const errorText = doc.querySelector('.error-message, .alert-danger, [class*="error"]');
                            if (errorText) {
                                errorMessage = errorText.textContent;
                            }
                        } catch (e) {
                            // Use default message
                            console.error('Error:', error);
                        }
                    }

                    Swal.fire({
                        title: 'Import Failed!',
                        html: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });

            // Reset the input
            input.value = '';
        }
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
            filterAbsentRulesByDate(defaultStartDate, defaultEndDate);
        }, 200);

        $('.bookingrange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            filterAbsentRulesByDate(picker.startDate, picker.endDate);
        });

        $('.bookingrange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            clearDateFilter();
        });

        function filterAbsentRulesByDate(startDate, endDate) {
            try {
                let visibleCount = 0;
                let totalCount = 0;

                // Target only the absent rules table specifically
                const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();

                // First, count total rows (excluding empty state row)
                $absentRulesTable.find('tr').each(function() {
                    const $row = $(this);
                    // Skip the empty state row (colspan row)
                    if ($row.find('td[colspan]').length === 0) {
                        totalCount++;
                    }
                });

                $absentRulesTable.find('tr').each(function() {
                    const $row = $(this);

                    // Skip the empty state row (colspan row)
                    if ($row.find('td[colspan]').length > 0) {
                        return;
                    }

                    // Find the correct column with date - check all columns
                    let createdDateText = '';
                    let dateColumnIndex = -1;

                    // Check each column to find the one with date
                    for (let i = 0; i < 9; i++) {
                        const cellText = $row.find('td:eq(' + i + ')').text().trim();

                        // Check if this looks like a date
                        if (cellText && cellText !== '-' &&
                            (cellText.includes('Oct') || cellText.includes('2025') ||
                             /^\d{1,2}$/.test(cellText) || /^\d{1,2}\s+(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)/.test(cellText))) {
                            createdDateText = cellText;
                            dateColumnIndex = i;
                            break;
                        }
                    }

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
            // Target only the absent rules table specifically
            const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();
            $absentRulesTable.find('tr').show();
            // Reset pagination text to show all records (excluding empty state row)
            const totalRows = $absentRulesTable.find('tr').not(':has(td[colspan])').length;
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

        // Status filter functionality
        $('.dropdown-item').on('click', function() {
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
                const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();
                $absentRulesTable.find('tr').show();
                const totalRows = $absentRulesTable.find('tr').not(':has(td[colspan])').length;
                updatePaginationText(totalRows, totalRows);
            }
        });

        // Function to load records including deleted ones
        function loadRecordsWithDeleted(statusText) {
            // Show loading state
            const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();
            $absentRulesTable.html('<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>');

            // Make AJAX request to load all records including deleted
            $.ajax({
                url: '{{ route("absent-rules") }}',
                method: 'GET',
                data: { include_deleted: true },
                success: function(response) {
                    // Parse the response and extract the table body
                    const $response = $(response);
                    const $newTableBody = $response.find('.table-responsive table tbody, .card-body table tbody').first();

                    if ($newTableBody.length > 0) {
                        // Replace current table body with new one
                        $absentRulesTable.html($newTableBody.html());

                        // Reinitialize DataTables if it was initialized
                        const $table = $('.datatable').first();
                        if ($table.length && $table.hasClass('dataTable')) {
                            // Destroy existing DataTable instance
                            $table.DataTable().destroy();
                        }
                        
                        // Reinitialize DataTables
                        setTimeout(function() {
                            if ($table.length && !$table.hasClass('dataTable')) {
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
                            
                            // Filter based on status
                            filterRecordsByStatus(statusText);
                        }, 100);
                    } else {
                        // Show no records message
                        $absentRulesTable.html('<tr><td colspan="9" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-user-x text-muted" style="font-size: 3rem;"></i><h6 class="mt-2 text-muted">No absent rules found</h6><p class="text-muted mb-0">No absent rules available</p></div></td></tr>');
                        updatePaginationText(0, 0);
                    }
                },
                error: function() {
                    // Show error message
                    $absentRulesTable.html('<tr><td colspan="9" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-alert-circle text-danger" style="font-size: 3rem;"></i><h6 class="mt-2 text-danger">Error loading records</h6><p class="text-muted mb-0">Please try again later</p></div></td></tr>');
                    updatePaginationText(0, 0);
                }
            });
        }

        // Function to filter existing records (without loading deleted)
        function filterExistingRecords(statusText) {
            let visibleCount = 0;
            let totalCount = 0;

            // Target only the absent rules table specifically
            const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();

            // First, count total rows (excluding empty state row)
            $absentRulesTable.find('tr').each(function() {
                const $row = $(this);
                // Skip the empty state row (colspan row)
                if ($row.find('td[colspan]').length === 0) {
                    totalCount++;
                }
            });

            // Filter rows based on status
            $absentRulesTable.find('tr').each(function() {
                const $row = $(this);

                // Skip the empty state row (colspan row)
                if ($row.find('td[colspan]').length > 0) {
                    return;
                }

                const statusColumn = $row.find('td:eq(4)'); // Status column (5th column)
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

            const $absentRulesTable = $('.table-responsive table tbody, .card-body table tbody').first();

            $absentRulesTable.find('tr').each(function() {
                const $row = $(this);
                if ($row.find('td[colspan]').length === 0) {
                    totalCount++;

                    const statusColumn = $row.find('td:eq(4)'); // Status column (5th column)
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
