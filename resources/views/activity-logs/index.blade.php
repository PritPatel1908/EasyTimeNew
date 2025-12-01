@extends('bash')
@push('meta_title')
    Audit Log
@endpush
@section('content')
<div class="content">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Audit Log</h2>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="ti ti-smart-home"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        Reports
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Audit Log</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">
                <a href="javascript:void(0);" onclick="exportAuditLog()" class="btn btn-white d-inline-flex align-items-center">
                    <i class="ti ti-file-export me-1"></i>Export Excel
                </a>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Audit Log List -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <h5>Activity Log</h5>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                <form method="GET" action="{{ route('activity-logs') }}" id="dateFilterForm" class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="input-icon-end position-relative">
                            <input type="text" class="form-control date-range bookingrange" name="date_range"
                                placeholder="dd/mm/yyyy - dd/mm/yyyy"
                                value="{{ request('start_date') && request('end_date') ? request('start_date') . ' - ' . request('end_date') : $defaultStartDate->format('d/m/Y') . ' - ' . $defaultEndDate->format('d/m/Y') }}">
                            <span class="input-icon-addon">
                                <i class="ti ti-chevron-down"></i>
                            </span>
                        </div>
                        <input type="hidden" name="start_date" id="start_date" value="{{ request('start_date') ?: '' }}">
                        <input type="hidden" name="end_date" id="end_date" value="{{ request('end_date') ?: '' }}">
                    </div>
                    <div class="me-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-filter me-1"></i>Filter
                        </button>
                    </div>
                    <div>
                        <a href="{{ route('activity-logs') }}" class="btn btn-white">
                            <i class="ti ti-x me-1"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="custom-datatable-filter table-responsive">
                <table class="table datatable" id="activity-log-table">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Event</th>
                            <th>Subject Type</th>
                            <th>User (Causer)</th>
                            <th>Properties</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activityLogs ?? [] as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <h6 class="fw-medium">{{ $log->description ?? '-' }}</h6>
                                        @if($log->log_name)
                                        <span class="fs-12 fw-normal text-muted">{{ $log->log_name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($log->event)
                                @php
                                    $eventColors = [
                                        'created' => 'success',
                                        'updated' => 'warning',
                                        'deleted' => 'danger',
                                        'restored' => 'info',
                                    ];
                                    $color = $eventColors[strtolower($log->event)] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }} text-white">
                                    <i class="ti ti-{{ strtolower($log->event) === 'created' ? 'plus' : (strtolower($log->event) === 'updated' ? 'edit' : (strtolower($log->event) === 'deleted' ? 'trash' : 'refresh')) }} me-1"></i>
                                    {{ ucfirst($log->event) }}
                                </span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->subject_type)
                                <span class="text-muted">{{ class_basename($log->subject_type) }}</span>
                                @if($log->subject_id)
                                <br><small class="text-muted">ID: {{ $log->subject_id }}</small>
                                @endif
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->causer)
                                    @if(method_exists($log->causer, 'name'))
                                        {{ $log->causer->name }}
                                        @if(method_exists($log->causer, 'code'))
                                            <br><small class="text-muted">{{ $log->causer->code }}</small>
                                        @endif
                                    @elseif(method_exists($log->causer, 'code'))
                                        {{ $log->causer->code }}
                                    @elseif(method_exists($log->causer, 'email'))
                                        {{ $log->causer->email }}
                                    @else
                                        User #{{ $log->causer_id }}
                                    @endif
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->properties && is_array($log->properties) && count($log->properties) > 0)
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill" onclick="showProperties({{ $log->id }})">
                                        <i class="ti ti-eye me-1"></i>View Details
                                    </button>
                                    <div id="properties-{{ $log->id }}" style="display: none;">
                                        <pre class="mt-2 p-2 bg-light rounded">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->created_at)
                                <div>
                                    <span class="fw-medium">{{ $log->created_at->format('d M Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                </div>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="ti ti-inbox fs-48 text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No activity logs found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($activityLogs->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">
                            Showing {{ $activityLogs->firstItem() }} to {{ $activityLogs->lastItem() }} of {{ $activityLogs->total() }} entries
                        </p>
                    </div>
                    <div>
                        {{ $activityLogs->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    <!-- /Audit Log List -->
</div>

<!-- Properties Modal -->
<div class="modal fade" id="propertiesModal" tabindex="-1" aria-labelledby="propertiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom" style="background: #fff; border-color: #e0e0e0;">
                <h5 class="modal-title d-flex align-items-center" id="propertiesModalLabel" style="color: #333;">
                    <i class="ti ti-file-text me-2" style="color: #ff6b35;"></i>
                    <span>Activity Details</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto; background: #fafafa;">
                <div id="propertiesContent" class="properties-container">
                    <!-- Content will be populated by JavaScript -->
                </div>
            </div>
            <div class="modal-footer border-top" style="background: #fff; border-color: #e0e0e0;">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="background: #ff6b35; border-color: #ff6b35;">
                    <i class="ti ti-x me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .properties-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    .info-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-left: 4px solid #ff6b35;
        border-radius: 8px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .info-card h6 {
        color: #ff6b35;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-card p {
        color: #666;
        margin: 0;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .data-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        border: 1px solid #e0e0e0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .data-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f5f5f5;
    }

    .data-card-header i {
        font-size: 1.2rem;
        color: #ff6b35;
    }

    .data-card-header h6 {
        margin: 0;
        font-weight: 600;
        color: #2c3e50;
        font-size: 1rem;
    }

    .data-row {
        display: flex;
        padding: 0.75rem 0;
        margin-bottom: 0.5rem;
        border-bottom: 1px solid #f5f5f5;
    }

    .data-row:last-child {
        margin-bottom: 0;
        border-bottom: none;
    }

    .data-label {
        font-weight: 600;
        color: #555;
        min-width: 180px;
        font-size: 0.9rem;
        padding-right: 1rem;
    }

    .data-value {
        color: #333;
        word-break: break-word;
        line-height: 1.6;
        font-size: 0.9rem;
        flex: 1;
    }

    .comparison-card {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        border: 1px solid #e0e0e0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .comparison-row {
        margin-bottom: 1.25rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .comparison-row:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .comparison-label {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .comparison-label i {
        color: #ff6b35;
        font-size: 0.9rem;
    }

    .comparison-values {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .old-value-box {
        background: #fff5f5;
        padding: 0.875rem;
        border-radius: 6px;
        border-left: 3px solid #dc3545;
    }

    .old-value-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #dc3545;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .new-value-box {
        background: #f0fff4;
        padding: 0.875rem;
        border-radius: 6px;
        border-left: 3px solid #28a745;
    }

    .new-value-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #28a745;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .value-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.75rem;
        border-radius: 5px;
        font-size: 0.85rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .badge-success {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-danger {
        background: #f8d7da;
        color: #842029;
    }

    .badge-info {
        background: #cff4fc;
        color: #055160;
    }

    .badge-primary {
        background: #cfe2ff;
        color: #084298;
    }

    .badge-warning {
        background: #fff3cd;
        color: #664d03;
    }

    .nested-section {
        margin-left: 1.5rem;
        margin-top: 0.75rem;
        padding-left: 1rem;
        border-left: 3px solid #e0e0e0;
    }

    .array-item {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .array-item:last-child {
        margin-bottom: 0;
    }

    .array-item-header {
        font-weight: 600;
        color: #667eea;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #999;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Table Styles */
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 0.75rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        overflow: hidden;
    }

    .data-table thead {
        background: #f8f9fa;
    }

    .data-table thead th {
        padding: 0.875rem 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.8rem;
        color: #666;
        border-bottom: 2px solid #e0e0e0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.15s ease;
    }

    .data-table tbody tr:last-child {
        border-bottom: none;
    }

    .data-table tbody tr:hover {
        background: #f8f9fa;
    }

    .data-table tbody td {
        padding: 1rem;
        font-size: 0.9rem;
        color: #333;
        vertical-align: middle;
        line-height: 1.5;
    }

    .data-table tbody td:first-child {
        font-weight: 600;
        color: #555;
        width: 200px;
        background: #fafafa;
    }

    /* Comparison Table */
    .comparison-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 0.75rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        overflow: hidden;
    }

    .comparison-table thead {
        background: #f8f9fa;
    }

    .comparison-table thead th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.8rem;
        border-bottom: 2px solid #e0e0e0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .comparison-table thead th:first-child {
        width: 25%;
        color: #666;
    }

    .comparison-table thead th:nth-child(2) {
        width: 37.5%;
        color: #dc3545;
        background: #fff5f5;
    }

    .comparison-table thead th:nth-child(3) {
        width: 37.5%;
        color: #28a745;
        background: #f0fff4;
    }

    .comparison-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.15s ease;
    }

    .comparison-table tbody tr:last-child {
        border-bottom: none;
    }

    .comparison-table tbody tr:hover {
        background: #fafafa;
    }

    .comparison-table tbody tr:hover td:first-child {
        background: #f5f5f5;
    }

    .comparison-table tbody td {
        padding: 1rem;
        font-size: 0.9rem;
        vertical-align: middle;
        line-height: 1.5;
    }

    .comparison-table tbody td:first-child {
        font-weight: 600;
        color: #333;
        background: #fafafa;
        border-right: 1px solid #f0f0f0;
    }

    .comparison-table tbody td:nth-child(2) {
        background: #fff5f5;
        border-left: 4px solid #dc3545;
    }

    .comparison-table tbody td:nth-child(3) {
        background: #f0fff4;
        border-left: 4px solid #28a745;
    }

    /* Relational Data Table */
    .relation-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        overflow: hidden;
    }

    .relation-table thead {
        background: #f8f9fa;
    }

    .relation-table thead th {
        padding: 0.875rem 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.8rem;
        color: #666;
        border-bottom: 2px solid #e0e0e0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .relation-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.15s ease;
    }

    .relation-table tbody tr:last-child {
        border-bottom: none;
    }

    .relation-table tbody tr:hover {
        background: #f8f9fa;
    }

    .relation-table tbody td {
        padding: 0.875rem 1rem;
        font-size: 0.9rem;
        color: #333;
        vertical-align: middle;
        line-height: 1.5;
    }

    /* Nested tables */
    .data-table .relation-table,
    .comparison-table .relation-table {
        margin: 0;
        border: 1px solid #d0d0d0;
    }

    .data-table .relation-table thead th,
    .comparison-table .relation-table thead th {
        background: #f0f0f0;
        font-size: 0.75rem;
        padding: 0.625rem 0.75rem;
    }

    .data-table .relation-table tbody td,
    .comparison-table .relation-table tbody td {
        padding: 0.625rem 0.75rem;
        font-size: 0.85rem;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Date range picker initialization
        const defaultStartDate = moment('{{ $defaultStartDate->format('Y-m-d') }}', 'YYYY-MM-DD');
        const defaultEndDate = moment('{{ $defaultEndDate->format('Y-m-d') }}', 'YYYY-MM-DD');

        // Get current dates from form or use defaults
        let currentStartDate = defaultStartDate;
        let currentEndDate = defaultEndDate;

        if ($('#start_date').val() && $('#end_date').val()) {
            currentStartDate = moment($('#start_date').val(), 'DD/MM/YYYY');
            currentEndDate = moment($('#end_date').val(), 'DD/MM/YYYY');
        }

        $('.bookingrange').daterangepicker({
            autoUpdateInput: true,
            startDate: currentStartDate,
            endDate: currentEndDate,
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
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        });

        $('.bookingrange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            $('#start_date').val(picker.startDate.format('DD/MM/YYYY'));
            $('#end_date').val(picker.endDate.format('DD/MM/YYYY'));
        });

        $('.bookingrange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            $('#start_date').val('');
            $('#end_date').val('');
        });

        // Ensure Activity Log table stays sorted by Created At (desc)
        function applyActivityLogOrdering(attempts = 0) {
            const $table = $('#activity-log-table');
            if (!$table.length || !$.fn.DataTable) {
                return;
            }

            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().order([[6, 'desc']]).draw();
            } else if (attempts < 10) {
                setTimeout(() => applyActivityLogOrdering(attempts + 1), 150);
            }
        }
        applyActivityLogOrdering();

        // Show success/error messages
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
    });

    function showProperties(logId) {
        const propertiesDiv = document.getElementById('properties-' + logId);
        if (!propertiesDiv) {
            return;
        }

        const preElement = propertiesDiv.querySelector('pre');
        if (!preElement) {
            return;
        }

        const container = document.getElementById('propertiesContent');
        container.innerHTML = '';

        try {
            const jsonContent = preElement.textContent;
            const parsed = JSON.parse(jsonContent);

            let html = '';

            // Check if this is an update event with old/new comparison
            if (parsed.old && parsed.new) {
                html = renderComparisonView(parsed);
            } else {
                html = renderStandardView(parsed);
            }

            container.innerHTML = html;
        } catch (e) {
            container.innerHTML = `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-alert-circle"></i>
                        <h6>Error Loading Data</h6>
                    </div>
                    <div class="alert alert-danger mb-0">
                        <i class="ti ti-alert-circle me-2"></i>
                        Unable to parse the activity data. Please contact support.
                    </div>
                </div>
            `;
        }

        const modal = new bootstrap.Modal(document.getElementById('propertiesModal'));
        modal.show();
    }

    function renderComparisonView(data) {
        const oldData = data.old || {};
        const newData = data.new || {};
        const allKeys = new Set([...Object.keys(oldData), ...Object.keys(newData)]);

        let html = `
            <div class="info-card">
                <h6><i class="ti ti-arrows-diff me-2"></i>Update Details</h6>
                <p>The following changes were made to this record:</p>
            </div>
        `;

        let comparisonRows = '';
        let hasChanges = false;

        // Process all fields
        allKeys.forEach(key => {
            const oldVal = oldData[key];
            const newVal = newData[key];

            if (!valuesEqual(oldVal, newVal)) {
                hasChanges = true;

                // Handle nested objects
                if (typeof oldVal === 'object' && oldVal !== null && !Array.isArray(oldVal) &&
                    typeof newVal === 'object' && newVal !== null && !Array.isArray(newVal)) {
                    // Render nested object comparison
                    comparisonRows += renderNestedComparison(key, oldVal, newVal);
                } else {
                    // Render simple field comparison in table row
                    comparisonRows += `
                        <tr>
                            <td><strong>${formatLabel(key)}</strong></td>
                            <td>${formatValueForDisplay(oldVal)}</td>
                            <td>${formatValueForDisplay(newVal)}</td>
                        </tr>
                    `;
                }
            }
        });

        if (hasChanges) {
            html += `
                <div class="comparison-card">
                    <div class="data-card-header">
                        <i class="ti ti-edit"></i>
                        <h6>Changed Fields</h6>
                    </div>
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Old Value</th>
                                <th>New Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${comparisonRows}
                        </tbody>
                    </table>
                </div>
            `;
        } else {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-info-circle"></i>
                        <h6>No Changes Detected</h6>
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="ti ti-info-circle me-2"></i>
                        No changes were detected in this update.
                    </div>
                </div>
            `;
        }

        // Add additional information if available in table
        if (data.ip_address || data.user_agent) {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-info-circle"></i>
                        <h6>Additional Information</h6>
                    </div>
                    <table class="data-table">
                        <tbody>
                            ${data.ip_address ? `
                                <tr>
                                    <td>IP Address</td>
                                    <td><code style="background: #f0f0f0; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">${escapeHtml(data.ip_address)}</code></td>
                                </tr>
                            ` : ''}
                            ${data.user_agent ? `
                                <tr>
                                    <td>User Agent</td>
                                    <td><small class="text-muted" style="font-size: 0.85rem;">${escapeHtml(data.user_agent)}</small></td>
                                </tr>
                            ` : ''}
                        </tbody>
                    </table>
                </div>
            `;
        }

        return html;
    }

    function renderNestedComparison(key, oldObj, newObj) {
        const allKeys = new Set([...Object.keys(oldObj || {}), ...Object.keys(newObj || {})]);
        let rows = '';

        allKeys.forEach(subKey => {
            const oldVal = oldObj ? oldObj[subKey] : undefined;
            const newVal = newObj ? newObj[subKey] : undefined;

            if (!valuesEqual(oldVal, newVal)) {
                rows += `
                    <tr>
                        <td><strong>${formatLabel(key)}</strong> → ${formatLabel(subKey)}</td>
                        <td>${formatValueForDisplay(oldVal)}</td>
                        <td>${formatValueForDisplay(newVal)}</td>
                    </tr>
                `;
            }
        });

        return rows;
    }

    function renderStandardView(data) {
        let html = `
            <div class="info-card">
                <h6><i class="ti ti-info-circle me-2"></i>Activity Information</h6>
                <p class="mb-0" style="opacity: 0.9;">Details of this activity are shown below:</p>
            </div>
        `;

        // Separate fields by type
        const scalarFields = [];
        const objectFields = [];
        const arrayFields = [];

        Object.keys(data).forEach(key => {
            if (key === 'ip_address' || key === 'user_agent') {
                return; // Handle separately
            }

            const value = data[key];
            if (Array.isArray(value)) {
                arrayFields.push({ key, value });
            } else if (typeof value === 'object' && value !== null) {
                objectFields.push({ key, value });
            } else {
                scalarFields.push({ key, value });
            }
        });

        // Render scalar fields in table
        if (scalarFields.length > 0) {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-list"></i>
                        <h6>Basic Information</h6>
                    </div>
                    <table class="data-table">
                        <tbody>
            `;
            scalarFields.forEach(({ key, value }) => {
                html += `
                    <tr>
                        <td>${formatLabel(key)}</td>
                        <td>${formatValueForDisplay(value)}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
        }

        // Render object fields in table
        objectFields.forEach(({ key, value }) => {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-folder"></i>
                        <h6>${formatLabel(key)}</h6>
                    </div>
                    ${renderObjectAsTable(value, 0)}
                </div>
            `;
        });

        // Render array fields in table
        arrayFields.forEach(({ key, value }) => {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-list-numbers"></i>
                        <h6>${formatLabel(key)} <span class="badge bg-primary ms-2">${value.length} item${value.length !== 1 ? 's' : ''}</span></h6>
                    </div>
                    ${renderArrayAsTable(value, 0)}
                </div>
            `;
        });

        // Additional info in table
        if (data.ip_address || data.user_agent) {
            html += `
                <div class="data-card">
                    <div class="data-card-header">
                        <i class="ti ti-info-circle"></i>
                        <h6>Additional Information</h6>
                    </div>
                    <table class="data-table">
                        <tbody>
                            ${data.ip_address ? `
                                <tr>
                                    <td>IP Address</td>
                                    <td><code style="background: #f0f0f0; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">${escapeHtml(data.ip_address)}</code></td>
                                </tr>
                            ` : ''}
                            ${data.user_agent ? `
                                <tr>
                                    <td>User Agent</td>
                                    <td><small class="text-muted" style="font-size: 0.85rem;">${escapeHtml(data.user_agent)}</small></td>
                                </tr>
                            ` : ''}
                        </tbody>
                    </table>
                </div>
            `;
        }

        return html;
    }

    function renderObjectForDisplay(obj, depth) {
        if (depth > 3) {
            return '<div class="text-muted text-center py-2"><i class="ti ti-dots"></i></div>';
        }

        let html = '';
        Object.keys(obj).forEach(key => {
            const value = obj[key];
            html += `
                <div class="data-row">
                    <div class="data-label">${formatLabel(key)}</div>
                    <div class="data-value">
                        ${typeof value === 'object' && value !== null && !Array.isArray(value)
                            ? `<div class="nested-section">${renderObjectForDisplay(value, depth + 1)}</div>`
                            : formatValueForDisplay(value)}
                    </div>
                </div>
            `;
        });
        return html || '<div class="empty-state"><i class="ti ti-inbox"></i><p>No data available</p></div>';
    }

    function renderObjectAsTable(obj, depth) {
        if (depth > 3) {
            return '<div class="text-muted text-center py-2"><i class="ti ti-dots"></i></div>';
        }

        if (!obj || Object.keys(obj).length === 0) {
            return '<div class="empty-state"><i class="ti ti-inbox"></i><p>No data available</p></div>';
        }

        let rows = '';
        Object.keys(obj).forEach(key => {
            const value = obj[key];
            if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
                // For nested objects, show as nested table
                rows += `
                    <tr>
                        <td><strong>${formatLabel(key)}</strong></td>
                        <td>
                            <table class="relation-table" style="margin-top: 0.5rem;">
                                <tbody>
                                    ${renderObjectAsTableRows(value, depth + 1)}
                                </tbody>
                            </table>
                        </td>
                    </tr>
                `;
            } else {
                rows += `
                    <tr>
                        <td><strong>${formatLabel(key)}</strong></td>
                        <td>${formatValueForDisplay(value)}</td>
                    </tr>
                `;
            }
        });

        return `
            <table class="data-table">
                <tbody>
                    ${rows}
                </tbody>
            </table>
        `;
    }

    function renderObjectAsTableRows(obj, depth) {
        if (depth > 3) {
            return '<tr><td colspan="2" class="text-muted text-center"><i class="ti ti-dots"></i></td></tr>';
        }

        let rows = '';
        Object.keys(obj).forEach(key => {
            const value = obj[key];
            rows += `
                <tr>
                    <td style="width: 40%;">${formatLabel(key)}</td>
                    <td>${formatValueForDisplay(value)}</td>
                </tr>
            `;
        });
        return rows;
    }

    function renderArrayForDisplay(arr, depth) {
        if (depth > 3) {
            return '<div class="text-muted text-center py-2"><i class="ti ti-dots"></i></div>';
        }

        if (!arr || arr.length === 0) {
            return '<div class="empty-state"><i class="ti ti-inbox"></i><p>No items in this list</p></div>';
        }

        let html = '';
        arr.forEach((item, index) => {
            if (typeof item === 'object' && item !== null) {
                html += `
                    <div class="array-item">
                        <div class="array-item-header">
                            <i class="ti ti-hash me-2"></i>Item ${index + 1}
                        </div>
                        ${renderObjectForDisplay(item, depth + 1)}
                    </div>
                `;
            } else {
                html += `
                    <div class="data-row">
                        <div class="data-label">
                            <i class="ti ti-list-number"></i>
                            <span>Item ${index + 1}</span>
                        </div>
                        <div class="data-value">${formatValueForDisplay(item)}</div>
                    </div>
                `;
            }
        });
        return html;
    }

    function renderArrayAsTable(arr, depth) {
        if (depth > 3) {
            return '<div class="text-muted text-center py-2"><i class="ti ti-dots"></i></div>';
        }

        if (!arr || arr.length === 0) {
            return '<div class="empty-state"><i class="ti ti-inbox"></i><p>No items in this list</p></div>';
        }

        // Check if all items are objects
        const allObjects = arr.every(item => typeof item === 'object' && item !== null && !Array.isArray(item));

        if (allObjects && arr.length > 0) {
            // Get all unique keys from all objects
            const allKeys = new Set();
            arr.forEach(item => {
                Object.keys(item).forEach(key => allKeys.add(key));
            });

            let headerRow = '<thead><tr>';
            allKeys.forEach(key => {
                headerRow += `<th>${formatLabel(key)}</th>`;
            });
            headerRow += '</tr></thead>';

            let bodyRows = '<tbody>';
            arr.forEach((item, index) => {
                bodyRows += '<tr>';
                allKeys.forEach(key => {
                    const value = item[key];
                    bodyRows += `<td>${formatValueForDisplay(value)}</td>`;
                });
                bodyRows += '</tr>';
            });
            bodyRows += '</tbody>';

            return `
                <table class="relation-table">
                    ${headerRow}
                    ${bodyRows}
                </table>
            `;
        } else {
            // Simple array - show as list table
            let rows = '';
            arr.forEach((item, index) => {
                rows += `
                    <tr>
                        <td style="width: 80px;"><strong>Item ${index + 1}</strong></td>
                        <td>${formatValueForDisplay(item)}</td>
                    </tr>
                `;
            });
            return `
                <table class="data-table">
                    <tbody>
                        ${rows}
                    </tbody>
                </table>
            `;
        }
    }

    function formatLabel(key) {
        return key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    function formatValueForDisplay(value) {
        if (value === null || value === undefined) {
            return '<span class="text-muted fst-italic">Not set</span>';
        }

        if (typeof value === 'boolean') {
            return value
                ? '<span class="value-badge badge-success"><i class="ti ti-check"></i> Yes</span>'
                : '<span class="value-badge badge-danger"><i class="ti ti-x"></i> No</span>';
        }

        if (typeof value === 'number') {
            // Check if it's a status number (0 or 1)
            if (value === 0 || value === 1) {
                const isActive = value === 1;
                return `<span class="value-badge ${isActive ? 'badge-success' : 'badge-danger'}"><i class="ti ti-${isActive ? 'check' : 'x'} me-1"></i>${value} (${isActive ? 'Active' : 'Inactive'})</span>`;
            }
            return `<strong style="color: #ff6b35; font-size: 1.05rem; font-weight: 600;">${value.toLocaleString()}</strong>`;
        }

        if (typeof value === 'string') {
            // Check if it's a date string
            if (/^\d{4}-\d{2}-\d{2}/.test(value)) {
                const date = new Date(value);
                const formattedDate = date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                return `<span class="value-badge badge-info"><i class="ti ti-calendar me-1"></i>${formattedDate}</span>`;
            }
            // Check if it's an email
            if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                return `<a href="mailto:${escapeHtml(value)}" style="color: #ff6b35; text-decoration: none; font-weight: 500;"><i class="ti ti-mail me-1"></i>${escapeHtml(value)}</a>`;
            }
            // Check if it's a URL
            if (/^https?:\/\//.test(value)) {
                return `<a href="${escapeHtml(value)}" target="_blank" style="color: #ff6b35; text-decoration: none; font-weight: 500;"><i class="ti ti-link me-1"></i>${escapeHtml(value)}</a>`;
            }
            // Check for status text values
            if (value.toLowerCase() === 'active' || value.toLowerCase() === 'inactive') {
                const isActive = value.toLowerCase() === 'active';
                return `<span class="value-badge ${isActive ? 'badge-success' : 'badge-danger'}"><i class="ti ti-${isActive ? 'check' : 'x'} me-1"></i>${escapeHtml(value)}</span>`;
            }
            return `<span style="color: #2c3e50; font-weight: 500;">${escapeHtml(value)}</span>`;
        }

        if (Array.isArray(value)) {
            return `<span class="value-badge badge-primary"><i class="ti ti-list me-1"></i>${value.length} item${value.length !== 1 ? 's' : ''}</span>`;
        }

        if (typeof value === 'object') {
            const keys = Object.keys(value);
            return `<span class="value-badge badge-warning"><i class="ti ti-folder me-1"></i>${keys.length} field${keys.length !== 1 ? 's' : ''}</span>`;
        }

        return escapeHtml(String(value));
    }

    function valuesEqual(val1, val2) {
        return JSON.stringify(val1) === JSON.stringify(val2);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function exportAuditLog() {
        // Get dates from the date range picker
        const dateRange = $('.bookingrange').val();
        let startDate = $('#start_date').val();
        let endDate = $('#end_date').val();

        // If hidden fields are empty, try to parse from the visible date range input
        if (!startDate || !endDate) {
            if (dateRange && dateRange.includes(' - ')) {
                const dates = dateRange.split(' - ');
                if (dates.length === 2) {
                    startDate = dates[0].trim();
                    endDate = dates[1].trim();
                }
            }
        }

        let url = '{{ route("activity-logs.export.excel") }}';

        if (startDate && endDate) {
            url += '?start_date=' + encodeURIComponent(startDate) + '&end_date=' + encodeURIComponent(endDate);
        }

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

        setTimeout(() => {
            Swal.close();
            window.location.href = url;
        }, 300);
    }
</script>
@endpush
@endsection

