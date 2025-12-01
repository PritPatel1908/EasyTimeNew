<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .date {
            text-align: right;
            color: #666;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead {
            background-color: #4F46E5;
            color: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
        .status-deleted {
            color: #6c757d;
            font-weight: bold;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #999;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="date">Generated: {{ $date }}</div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Code</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Locations</th>
                <th>Companies</th>
                <th>Status</th>
                <th>Is Started</th>
                <th>Is Closed</th>
                <th>Created By</th>
                <th>Updated By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($financialYears as $financialYear)
            @php
                $locationIds = (array)($financialYear->location_id ?? []);
                $companyIds = (array)($financialYear->company_id ?? []);
            @endphp
            <tr>
                <td>{{ $financialYear->name }}</td>
                <td>{{ $financialYear->code }}</td>
                <td>{{ $financialYear->start_date ? $financialYear->start_date->format('Y-m-d') : '-' }}</td>
                <td>{{ $financialYear->end_date ? $financialYear->end_date->format('Y-m-d') : '-' }}</td>
                <td>
                    @if(!empty($locationIds) && isset($locations))
                        {{ $locations->whereIn('id', $locationIds)->pluck('name')->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if(!empty($companyIds) && isset($companies))
                        {{ $companies->whereIn('id', $companyIds)->pluck('name')->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($financialYear->is_deleted)
                        <span class="status-deleted">Deleted</span>
                    @elseif($financialYear->status == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </td>
                <td>{{ $financialYear->is_started ? 'Yes' : 'No' }}</td>
                <td>{{ $financialYear->is_closed ? 'Yes' : 'No' }}</td>
                <td>
                    @if($financialYear->createdBy)
                        {{ $financialYear->createdBy->code ?? $financialYear->createdBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($financialYear->updatedBy)
                        {{ $financialYear->updatedBy->code ?? $financialYear->updatedBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $financialYear->created_at ? $financialYear->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="12" class="no-data">No financial years found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">
        Total Financial Years: {{ $financialYears->count() }}
    </div>
</body>
</html>

