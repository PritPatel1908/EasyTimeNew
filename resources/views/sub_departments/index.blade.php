@extends('bash')
@push('meta_title')
    Sub-Departments
@endpush
@section('content')
<div class="content">
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Sub-Departments</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a></li>
                    <li class="breadcrumb-item">Masters</li>
                    <li class="breadcrumb-item active" aria-current="page">Sub-Department List</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
            <div class="me-2 mb-2">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="ti ti-file-import me-1"></i>Import
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li><a href="{{ route('sub-departments.sample.download') }}" class="dropdown-item rounded-1"><i class="ti ti-file-download me-1"></i>Download Sample</a></li>
                        <li>
                            <label for="import-file" class="dropdown-item rounded-1 mb-0" style="cursor: pointer;"><i class="ti ti-file-upload me-1"></i>Upload File</label>
                            <input type="file" id="import-file" name="file" accept=".xlsx,.xls,.csv" style="display: none;" onchange="uploadImportFile(this)" title="File name must start with 'sub_department_import_'">
                        </li>
                    </ul>
                </div>
            </div>
            <div class="me-2 mb-2">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        <i class="ti ti-file-export me-1"></i>Export
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end p-3">
                        <li><a href="javascript:void(0);" onclick="exportSelectedRecords('pdf')" class="dropdown-item rounded-1"><i class="ti ti-file-type-pdf me-1"></i>Export as PDF</a></li>
                        <li><a href="javascript:void(0);" onclick="exportSelectedRecords('excel')" class="dropdown-item rounded-1"><i class="ti ti-file-type-xls me-1"></i>Export as Excel</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-2">
                <a href="{{ route('sub-departments.create') }}" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Sub-Department</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Sub-Department List</h5>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                <div class="me-3">
                    <div class="input-icon-end position-relative">
                        <input type="text" class="form-control date-range bookingrange" placeholder="dd/mm/yyyy - dd/mm/yyyy" value="{{ $defaultStartDate->format('d/m/Y') }} - {{ $defaultEndDate->format('d/m/Y') }}">
                        <span class="input-icon-addon"><i class="ti ti-chevron-down"></i></span>
                    </div>
                </div>
                <div class="dropdown me-3">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                        Select Status
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end p-3">
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">All Status</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">Deleted</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="custom-datatable-filter table-responsive">
                <table class="table datatable">
                    <thead class="thead-light">
                        <tr>
                            <th class="no-sort"><div class="form-check form-check-md"><input class="form-check-input" type="checkbox" id="select-all"></div></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Departments</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subDepartments ?? [] as $sd)
                        <tr>
                            <td><div class="form-check form-check-md"><input class="form-check-input" type="checkbox" value="{{ $sd->id }}"></div></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center"><i class="ti ti-briefcase"></i></div>
                                    <div class="ms-2">
                                        <h6 class="fw-medium">{{ $sd->name }}</h6>
                                        <span class="fs-12 fw-normal text-muted">{{ $sd->code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>@if($sd->email)<a href="mailto:{{ $sd->email }}" class="text-primary">{{ $sd->email }}</a>@else<span class="text-muted">-</span>@endif</td>
                            <td>
                                @php $deptIds = collect($sd->department_id ?? []); @endphp
                                @if($deptIds->count() > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($deptIds as $deptId)
                                            @php $dept = \App\Models\Department::find($deptId); @endphp
                                            @if($dept)
                                                <span class="badge badge-primary badge-xs">{{ $dept->name }}</span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sd->is_deleted)
                                    <span class="badge badge-secondary d-inline-flex align-items-center badge-xs"><i class="ti ti-trash me-1"></i>Deleted</span>
                                @elseif($sd->status == 1)
                                    <span class="badge badge-success d-inline-flex align-items-center badge-xs cursor-pointer" onclick="toggleStatus({{ $sd->id }}, this)" title="Click to change status"><i class="ti ti-point-filled me-1"></i>Active</span>
                                @else
                                    <span class="badge badge-danger d-inline-flex align-items-center badge-xs cursor-pointer" onclick="toggleStatus({{ $sd->id }}, this)" title="Click to change status"><i class="ti ti-point-filled me-1"></i>Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($sd->createdBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs border avatar-rounded bg-primary text-white d-flex align-items-center justify-content-center me-2"><i class="ti ti-user"></i></div>
                                        <div><h6 class="mb-0 fw-medium">{{ $sd->createdBy->name }}</h6><small class="text-muted">{{ $sd->createdBy->code }}</small></div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sd->updatedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs border avatar-rounded bg-success text-white d-flex align-items-center justify-content-center me-2"><i class="ti ti-user"></i></div>
                                        <div><h6 class="mb-0 fw-medium">{{ $sd->updatedBy->name }}</h6><small class="text-muted">{{ $sd->updatedBy->code }}</small></div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="text-muted">{{ $sd->created_at ? $sd->created_at->format('d M Y') : '-' }}</span></td>
                            <td>
                                <div class="action-icon d-inline-flex">
                                    <a href="{{ route('sub-departments.show', $sd->id) }}" class="me-2" title="View"><i class="ti ti-eye"></i></a>
                                    @if($sd->is_deleted)
                                        <a href="#" onclick="restoreSD({{ $sd->id }}, '{{ $sd->name }}')" class="me-2" title="Restore"><i class="ti ti-refresh text-success"></i></a>
                                        <a href="#" onclick="permanentDeleteSD({{ $sd->id }}, '{{ $sd->name }}')" title="Permanent Delete"><i class="ti ti-trash-x text-danger"></i></a>
                                    @else
                                        <a href="{{ route('sub-departments.edit', $sd->id) }}" class="me-2" title="Edit"><i class="ti ti-edit"></i></a>
                                        <a href="{{ route('sub-departments.clone', $sd->id) }}" class="me-2" title="Clone"><i class="ti ti-copy"></i></a>
                                        <a href="#" onclick="deleteSD({{ $sd->id }}, '{{ $sd->name }}')" title="Delete"><i class="ti ti-trash"></i></a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ti ti-briefcase text-muted" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2 text-muted">No sub-departments found</h6>
                                    <p class="text-muted mb-0">Start by adding your first sub-department</p>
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
    function toggleStatus(id, element) {
        const currentStatus = $(element).hasClass('badge-success') ? 'Active' : 'Inactive';
        const newStatus = currentStatus === 'Active' ? 'Inactive' : 'Active';
        
        Swal.fire({
            title: 'Change Status?',
            text: `Are you sure you want to change status from ${currentStatus} to ${newStatus}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, change to ${newStatus}!`,
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Changing Status...',
                    text: 'Please wait while we update the status.',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: `/sub-departments/${id}/toggle-status`,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update badge appearance
                            if (response.status == 1) {
                                $(element).removeClass('badge-danger').addClass('badge-success');
                                $(element).html('<i class="ti ti-point-filled me-1"></i>Active');
                            } else {
                                $(element).removeClass('badge-success').addClass('badge-danger');
                                $(element).html('<i class="ti ti-point-filled me-1"></i>Inactive');
                            }
                            
                            Swal.fire({
                                title: 'Success!',
                                text: response.message || 'Status changed successfully!',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#28a745',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: true
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Failed to change status.',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Failed to change status. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    }

    function deleteSD(id, name) {
        Swal.fire({ title: 'Are you sure?', text: `You are about to delete "${name}". This action cannot be undone!`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!', cancelButtonText: 'Cancel', reverseButtons: true }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Deleting...', text: 'Please wait while we delete the sub-department.', icon: 'info', allowOutsideClick: false, showConfirmButton: false, willOpen: () => { Swal.showLoading(); }});
                const form = document.createElement('form'); form.method = 'POST'; form.action = `/sub-departments/${id}`; form.style.display = 'none';
                const csrfToken = document.createElement('input'); csrfToken.type = 'hidden'; csrfToken.name = '_token'; csrfToken.value = '{{ csrf_token() }}'; form.appendChild(csrfToken);
                const methodField = document.createElement('input'); methodField.type = 'hidden'; methodField.name = '_method'; methodField.value = 'DELETE'; form.appendChild(methodField);
                document.body.appendChild(form); form.submit();
            }
        });
    }
    function restoreSD(id, name) {
        Swal.fire({ title: 'Restore Sub-Department?', text: `Are you sure you want to restore "${name}"?`, icon: 'question', showCancelButton: true, confirmButtonColor: '#28a745', cancelButtonColor: '#6c757d', confirmButtonText: 'Yes, restore it!', cancelButtonText: 'Cancel', reverseButtons: true }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Restoring...', text: 'Please wait while we restore the sub-department.', icon: 'info', allowOutsideClick: false, showConfirmButton: false, willOpen: () => { Swal.showLoading(); }});
                const form = document.createElement('form'); form.method = 'POST'; form.action = `/sub-departments/${id}/restore`; form.style.display = 'none';
                const csrfToken = document.createElement('input'); csrfToken.type = 'hidden'; csrfToken.name = '_token'; csrfToken.value = '{{ csrf_token() }}'; form.appendChild(csrfToken);
                document.body.appendChild(form); form.submit();
            }
        });
    }
    function permanentDeleteSD(id, name) {
        Swal.fire({ title: 'Permanent Delete?', text: `Are you sure you want to permanently delete "${name}"? This action cannot be undone!`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: 'Yes, delete permanently!', cancelButtonText: 'Cancel', reverseButtons: true }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Checking...', text: 'Please wait while we check for dependencies.', icon: 'info', allowOutsideClick: false, showConfirmButton: false, willOpen: () => { Swal.showLoading(); }});
                fetch(`/sub-departments/${id}/check-dependencies`, { method: 'GET', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }})
                .then(r => r.json()).then(data => {
                    if (data.canDelete) {
                        Swal.fire({ title: 'Deleting Permanently...', text: 'Please wait while we permanently delete the sub-department.', icon: 'info', allowOutsideClick: false, showConfirmButton: false, willOpen: () => { Swal.showLoading(); }});
                        const form = document.createElement('form'); form.method = 'POST'; form.action = `/sub-departments/${id}/permanent-delete`; form.style.display = 'none';
                        const csrfToken = document.createElement('input'); csrfToken.type = 'hidden'; csrfToken.name = '_token'; csrfToken.value = '{{ csrf_token() }}'; form.appendChild(csrfToken);
                        document.body.appendChild(form); form.submit();
                    } else {
                        Swal.fire({ title: 'Cannot Delete', text: data.message || 'This sub-department is being used in other records and cannot be permanently deleted.', icon: 'error', confirmButtonText: 'OK', confirmButtonColor: '#dc3545' });
                    }
                }).catch(() => { Swal.fire({ title: 'Error', text: 'An error occurred while checking dependencies. Please try again.', icon: 'error', confirmButtonText: 'OK', confirmButtonColor: '#dc3545' }); });
            }
        });
    }
    function exportSelectedRecords(format) {
        const checkedBoxes = document.querySelectorAll('tbody input[type="checkbox"]:checked');
        const selectedIds = []; checkedBoxes.forEach(function(cb){ selectedIds.push(cb.value); });
        let url = format==='excel' ? '{{ route("sub-departments.export.excel") }}' : '{{ route("sub-departments.export.pdf") }}';
        if (selectedIds.length === 0) {
            Swal.fire({ title: 'Export All Records', text: 'No records selected. Do you want to export all sub-departments?', icon: 'question', showCancelButton: true, confirmButtonColor: '#28a745', cancelButtonColor: '#6c757d', confirmButtonText: 'Yes, export all!', cancelButtonText: 'Cancel' }).then((result)=>{
                if(result.isConfirmed){ Swal.fire({ title:'Preparing Export...', text:'Please wait while we prepare your export.', icon:'info', allowOutsideClick:false, showConfirmButton:false, willOpen:()=>{ Swal.showLoading(); }}); setTimeout(()=>{ Swal.close(); window.location.href = url; },300); }
            });
        } else {
            Swal.fire({ title:'Preparing Export...', text:'Please wait while we prepare your export.', icon:'info', allowOutsideClick:false, showConfirmButton:false, willOpen:()=>{ Swal.showLoading(); }});
            setTimeout(()=>{ Swal.close(); window.location.href = url + '?selected_ids=' + selectedIds.join(','); },300);
        }
    }
    function uploadImportFile(input){ if(input.files && input.files[0]){ const file = input.files[0]; const fileName = file.name.toLowerCase(); if(!fileName.startsWith('sub_department_import_')){ Swal.fire({ title:'Invalid File Name!', text:'File name must start with "sub_department_import_" to import sub-departments. Please rename your file and try again.', icon:'error', confirmButtonText:'OK', confirmButtonColor:'#dc3545', allowOutsideClick:false }); input.value=''; return; } const formData = new FormData(); formData.append('file', file); formData.append('_token','{{ csrf_token() }}'); Swal.fire({ title:'Importing...', text:'Please wait while we import the sub-departments.', icon:'info', allowOutsideClick:false, showConfirmButton:false, willOpen:()=>{ Swal.showLoading(); }}); $.ajax({ url:'{{ route("sub-departments.import") }}', method:'POST', data: formData, processData:false, contentType:false, success:function(response){ if(response && response.success){ Swal.fire({ title:'Success!', text: response.message || 'Sub-departments imported successfully!', icon:'success', confirmButtonText:'OK', confirmButtonColor:'#28a745', timer:2000, timerProgressBar:true, showConfirmButton:true, allowOutsideClick:false }).then(()=>{ location.reload(); }); } else { let errorHtml = response.message || 'Import completed with some issues.'; if(response.errors && response.errors.length>0){ errorHtml += '<br><br><strong>Error Details:</strong><ul style="text-align: left; margin: 10px;">'; response.errors.forEach(function(error){ errorHtml += '<li>'+ (error.error || error) +'</li>'; }); errorHtml += '</ul>'; } Swal.fire({ title:'Warning!', html:errorHtml, icon:'warning', confirmButtonText:'OK', confirmButtonColor:'#ff9800' }).then(()=>{ if(response.count>0){ location.reload(); } }); } }, error:function(){ Swal.fire({ title:'Import Failed!', text:'Import failed. Please try again.', icon:'error', confirmButtonText:'OK', confirmButtonColor:'#dc3545' }); } }); input.value=''; } }

    $(document).ready(function(){
        @if(session('success'))
            Swal.fire({ title:'Success!', text:{!! json_encode(session('success')) !!}, icon:'success', confirmButtonText:'OK', confirmButtonColor:'#28a745', timer:5000, timerProgressBar:true, showConfirmButton:true });
        @endif
        @if(session('error'))
            Swal.fire({ title:'Error!', text:{!! json_encode(session('error')) !!}, icon:'error', confirmButtonText:'OK', confirmButtonColor:'#dc3545', timer:5000, timerProgressBar:true, showConfirmButton:true });
        @endif
        // Get default dates from server
        const defaultStartDate = moment('{{ $defaultStartDate->format('Y-m-d') }}', 'YYYY-MM-DD');
        const defaultEndDate = moment('{{ $defaultEndDate->format('Y-m-d') }}', 'YYYY-MM-DD');
        
        $('.bookingrange').daterangepicker({ autoUpdateInput:true, locale:{ cancelLabel:'Clear', format:'DD/MM/YYYY', separator:' - ', applyLabel:'Apply', fromLabel:'From', toLabel:'To', customRangeLabel:'Custom', daysOfWeek:['Su','Mo','Tu','We','Th','Fr','Sa'], monthNames:['January','February','March','April','May','June','July','August','September','October','November','December'], firstDay:1 }, startDate: defaultStartDate, endDate: defaultEndDate, ranges:{ 'Today':[moment(),moment()], 'Yesterday':[moment().subtract(1,'days'), moment().subtract(1,'days')], 'Last 7 Days':[moment().subtract(6,'days'), moment()], 'Last 30 Days':[moment().subtract(29,'days'), moment()], 'This Month':[moment().startOf('month'), moment().endOf('month')], 'Last Month':[moment().subtract(1,'month').startOf('month'), moment().subtract(1,'month').endOf('month')] }});
        
        // Apply default filter on page load after table is ready
        setTimeout(function() {
            filterByDate(defaultStartDate, defaultEndDate);
        }, 200);
        $('.bookingrange').on('apply.daterangepicker', function(ev, picker){ $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY')); filterByDate(picker.startDate, picker.endDate); });
        $('.bookingrange').on('cancel.daterangepicker', function(ev, picker){ $(this).val(''); clearDateFilter(); });
        function filterByDate(startDate, endDate){ try{ let visibleCount=0, totalCount=0; const $tbody = $('.table-responsive table tbody, .card-body table tbody').first(); $tbody.find('tr').each(function(){ if($(this).find('td[colspan]').length===0){ totalCount++; }}); $tbody.find('tr').each(function(){ const $row=$(this); if($row.find('td[colspan]').length>0){ return; } let createdDateText=''; for(let i=0;i<9;i++){ const cellText=$row.find('td:eq('+i+')').text().trim(); if(cellText && cellText!=='-' && (/^\d{1,2}\s+(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)/.test(cellText) || /\d{4}/.test(cellText))){ createdDateText=cellText; break; }} let shouldShow=false; if(createdDateText && createdDateText!=='-'){ let rowDate=moment(createdDateText,'DD MMM YYYY'); if(!rowDate.isValid()){ rowDate=moment(createdDateText,'DD-MM-YYYY'); } if(!rowDate.isValid()){ rowDate=moment(createdDateText,'YYYY-MM-DD'); } if(!rowDate.isValid()){ rowDate=moment(createdDateText); } if(rowDate.isValid()){ const isInRange=rowDate.isSameOrAfter(startDate,'day') && rowDate.isSameOrBefore(endDate,'day'); if(isInRange){ shouldShow=true; } } else { shouldShow=true; } } else { shouldShow=true; }
            if(shouldShow){ $row.show(); visibleCount++; } else { $row.hide(); }
        }); updatePaginationText(visibleCount, visibleCount); } catch(e){ $('.table-responsive table tbody tr, .card-body table tbody tr').show(); const totalRows=$('.table-responsive table tbody tr, .card-body table tbody tr').not(':has(td[colspan])').length; updatePaginationText(totalRows, totalRows); } }
        function clearDateFilter(){ const $tbody = $('.table-responsive table tbody, .card-body table tbody').first(); $tbody.find('tr').show(); const totalRows=$tbody.find('tr').not(':has(td[colspan])').length; updatePaginationText(totalRows, totalRows); }
        function updatePaginationText(visibleCount,totalCount){ try{ let found=false; $('*').each(function(){ const $el=$(this); const text=$el.text().trim(); if(text.match(/^Showing \d+ - \d+ of \d+ entries$/) && $el.find('*').filter(function(){ return $(this).text().trim().match(/^Showing \d+ - \d+ of \d+ entries$/); }).length===0){ if(visibleCount===0){ $el.hide(); } else { $el.text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show(); } found=true; return false; } }); if(!found){ $('*').filter(function(){ const text=$(this).text().trim(); return text.includes('Showing') && text.includes('entries') && !$(this).find('*').filter(function(){ return $(this).text().trim().includes('Showing') && $(this).text().trim().includes('entries'); }).length; }).each(function(){ if(visibleCount===0){ $(this).hide(); } else { $(this).text(`Showing 1 - ${visibleCount} of ${totalCount} entries`).show(); } found=true; return false; }); } } catch(e){} }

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
                const $tbody = $('.table-responsive table tbody, .card-body table tbody').first();
                $tbody.find('tr').show();
                const totalRows = $tbody.find('tr').not(':has(td[colspan])').length;
                updatePaginationText(totalRows, totalRows);
            }
        });

        function loadRecordsWithDeleted(statusText) {
            const $tbody = $('.table-responsive table tbody, .card-body table tbody').first();
            $tbody.html('<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>');

            $.ajax({
                url: '{{ route("sub-departments") }}',
                method: 'GET',
                data: { include_deleted: true },
                success: function(response) {
                    const $response = $(response);
                    const $newTbody = $response.find('.table-responsive table tbody, .card-body table tbody').first();
                    if ($newTbody.length > 0) {
                        $tbody.html($newTbody.html());
                        filterRecordsByStatus(statusText);
                    } else {
                        $tbody.html('<tr><td colspan="9" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-briefcase text-muted" style="font-size: 3rem;"></i><h6 class="mt-2 text-muted">No sub-departments found</h6><p class="text-muted mb-0">No sub-departments available</p></div></td></tr>');
                        updatePaginationText(0, 0);
                    }
                },
                error: function() {
                    $tbody.html('<tr><td colspan="9" class="text-center py-4"><div class="d-flex flex-column align-items-center"><i class="ti ti-alert-circle text-danger" style="font-size: 3rem;"></i><h6 class="mt-2 text-danger">Error loading records</h6><p class="text-muted mb-0">Please try again later</p></div></td></tr>');
                    updatePaginationText(0, 0);
                }
            });
        }

        function filterExistingRecords(statusText) {
            let visibleCount = 0;
            let totalCount = 0;
            const $tbody = $('.table-responsive table tbody, .card-body table tbody').first();
            $tbody.find('tr').each(function(){ if($(this).find('td[colspan]').length===0){ totalCount++; }});
            $tbody.find('tr').each(function(){
                const $row = $(this);
                if ($row.find('td[colspan]').length > 0) { return; }
                const statusColumn = $row.find('td:eq(4)');
                const statusBadge = statusColumn.find('.badge');
                
                // Exclude deleted records from Active/Inactive filters
                if (statusBadge.hasClass('badge-secondary')) {
                    $row.hide();
                    return;
                }
                
                let shouldShow = false;
                if (statusText === 'Active') {
                    if (statusBadge.hasClass('badge-success')) { shouldShow = true; }
                } else if (statusText === 'Inactive') {
                    if (statusBadge.hasClass('badge-danger')) { shouldShow = true; }
                } else {
                    shouldShow = true;
                }
                if (shouldShow) { $row.show(); visibleCount++; } else { $row.hide(); }
            });
            updatePaginationText(visibleCount, visibleCount);
        }

        function filterRecordsByStatus(statusText) {
            let visibleCount = 0;
            let totalCount = 0;
            const $tbody = $('.table-responsive table tbody, .card-body table tbody').first();
            $tbody.find('tr').each(function(){
                const $row = $(this);
                if ($row.find('td[colspan]').length === 0) {
                    totalCount++;
                    const statusColumn = $row.find('td:eq(4)');
                    const statusBadge = statusColumn.find('.badge');
                    const statusTextContent = statusColumn.text().trim();
                    let shouldShow = false;
                    
                    // Check if record is deleted (badge-secondary)
                    const isDeleted = statusBadge.hasClass('badge-secondary');
                    
                    if (statusText === 'Active') {
                        // Exclude deleted records from Active filter
                        if (!isDeleted && statusBadge.hasClass('badge-success')) { shouldShow = true; }
                    }
                    else if (statusText === 'Inactive') {
                        // Exclude deleted records from Inactive filter
                        if (!isDeleted && statusBadge.hasClass('badge-danger')) { shouldShow = true; }
                    }
                    else if (statusText === 'Deleted') {
                        // Only show deleted records
                        if (isDeleted || statusTextContent.includes('Deleted')) { shouldShow = true; }
                    }
                    else if (statusText === 'All Status') {
                        shouldShow = true;
                    }
                    
                    if (shouldShow) { $row.show(); visibleCount++; } else { $row.hide(); }
                }
            });
            if (statusText === 'Deleted' || statusText === 'Active' || statusText === 'Inactive') { updatePaginationText(visibleCount, visibleCount); }
            else { updatePaginationText(visibleCount, totalCount); }
        }
    });
</script>
@endpush


