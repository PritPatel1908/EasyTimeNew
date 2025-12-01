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
                <th>Status</th>
                <th>Timing</th>
                <th>Night Shift</th>
                <th>Locations</th>
                <th>Companies</th>
                <th>Created By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shifts as $shift)
            @php
                $locations = ($shift->locationCollection ?? collect());
                $companies = ($shift->companyCollection ?? collect());
            @endphp
            <tr>
                <td>{{ $shift->name }}</td>
                <td>{{ $shift->code }}</td>
                <td>
                    @if($shift->is_deleted)
                        <span class="status-deleted">Deleted</span>
                    @elseif($shift->status == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    {{ $shift->in_time ? $shift->in_time->format('H:i') : '-' }} - {{ $shift->out_time ? $shift->out_time->format('H:i') : '-' }}
                </td>
                <td>{{ $shift->is_night_shift ? 'Yes' : 'No' }}</td>
                <td>
                    @if($locations->count() > 0)
                        {{ $locations->map(function($location) { return $location->code ?? $location->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($companies->count() > 0)
                        {{ $companies->map(function($company) { return $company->code ?? $company->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($shift->createdBy)
                        {{ $shift->createdBy->code ?? $shift->createdBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $shift->created_at ? $shift->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="no-data">No shifts found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">
        Total Shifts: {{ $shifts->count() }}
    </div>
</body>
</html>

