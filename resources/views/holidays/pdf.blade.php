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
        .status-deleted {
            color: #dc3545;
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
                <th>Date</th>
                <th>Status</th>
                <th>Locations</th>
                <th>Categories</th>
                <th>Shifts</th>
                <th>Created By</th>
                <th>Updated By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($holidays as $holiday)
            <tr>
                <td>{{ $holiday->name }}</td>
                <td>{{ $holiday->date ? $holiday->date->format('Y-m-d') : '-' }}</td>
                <td>
                    @if($holiday->status == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    @if($holiday->locations->count() > 0)
                        {{ $holiday->locations->map(function($location) { return $location->code ?? $location->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($holiday->categories->count() > 0)
                        {{ $holiday->categories->map(function($category) { return $category->code ?? $category->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($holiday->shifts->count() > 0)
                        {{ $holiday->shifts->map(function($shift) { return $shift->code ?? $shift->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($holiday->createdBy)
                        {{ $holiday->createdBy->code ?? $holiday->createdBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($holiday->updatedBy)
                        {{ $holiday->updatedBy->code ?? $holiday->updatedBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $holiday->created_at ? $holiday->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="no-data">No holidays found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">
        Total Holidays: {{ $holidays->count() }}
    </div>
</body>
</html>

