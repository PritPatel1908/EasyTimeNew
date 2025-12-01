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
                <th>Locations</th>
                <th>Companies</th>
                <th>Categories</th>
                <th>Created By</th>
                <th>Updated By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($designations as $designation)
            <tr>
                <td>{{ $designation->name }}</td>
                <td>{{ $designation->code }}</td>
                <td>
                    @if($designation->status == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    @php
                        $locations = $designation->locations();
                    @endphp
                    @if($locations->count() > 0)
                        {{ $locations->map(function($location) { return $location->code ?? $location->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @php
                        $companies = $designation->companies();
                    @endphp
                    @if($companies->count() > 0)
                        {{ $companies->map(function($company) { return $company->code ?? $company->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @php
                        $categories = $designation->categories();
                    @endphp
                    @if($categories->count() > 0)
                        {{ $categories->map(function($category) { return $category->code ?? $category->name; })->implode(', ') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($designation->createdBy)
                        {{ $designation->createdBy->code ?? $designation->createdBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($designation->updatedBy)
                        {{ $designation->updatedBy->code ?? $designation->updatedBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $designation->created_at ? $designation->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="no-data">No designations found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">
        Total Designations: {{ $designations->count() }}
    </div>
</body>
</html>

