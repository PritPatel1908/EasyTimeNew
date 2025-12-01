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
                <th>Code</th>
                <th>Description</th>
                <th>Work Hr Less Than (Minutes)</th>
                <th>Allow Single Punch</th>
                <th>Late Coming Minutes</th>
                <th>No. of Late</th>
                <th>Consecutive Late Coming</th>
                <th>Ignore Month End Late</th>
                <th>Early Going Minutes</th>
                <th>No. of Early</th>
                <th>Consecutive Early Going</th>
                <th>Ignore Month End Early</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Updated By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absentRules as $absentRule)
            <tr>
                <td>{{ $absentRule->code }}</td>
                <td>{{ $absentRule->description ?? '-' }}</td>
                <td>{{ $absentRule->work_hr_less_than_minutes ?? '-' }}</td>
                <td>{{ $absentRule->allow_single_punch ? 'Yes' : 'No' }}</td>
                <td>{{ $absentRule->late_coming_minutes ?? '-' }}</td>
                <td>{{ $absentRule->no_of_late ?? '-' }}</td>
                <td>{{ $absentRule->consecutive_late_coming ?? '-' }}</td>
                <td>{{ $absentRule->ignore_month_end_late ? 'Yes' : 'No' }}</td>
                <td>{{ $absentRule->early_going_minutes ?? '-' }}</td>
                <td>{{ $absentRule->no_of_early ?? '-' }}</td>
                <td>{{ $absentRule->consecutive_early_going ?? '-' }}</td>
                <td>{{ $absentRule->ignore_month_end_early ? 'Yes' : 'No' }}</td>
                <td>
                    @if($absentRule->status == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    @if($absentRule->createdBy)
                        {{ $absentRule->createdBy->code ?? $absentRule->createdBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($absentRule->updatedBy)
                        {{ $absentRule->updatedBy->code ?? $absentRule->updatedBy->name }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $absentRule->created_at ? $absentRule->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="16" class="no-data">No absent rules found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">
        Total Absent Rules: {{ $absentRules->count() }}
    </div>
</body>
</html>

