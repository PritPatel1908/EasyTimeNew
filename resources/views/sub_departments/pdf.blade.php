<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 10px; }
        .date { text-align: right; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead { background-color: #4F46E5; color: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        tbody tr:hover { background-color: #f5f5f5; }
        .status-active { color: #28a745; font-weight: bold; }
        .status-inactive { color: #dc3545; font-weight: bold; }
        .no-data { text-align: center; padding: 20px; color: #999; }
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
                <th>Email</th>
                <th>Status</th>
                <th>Departments</th>
                <th>Created By</th>
                <th>Updated By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subDepartments as $sd)
            <tr>
                <td>{{ $sd->name }}</td>
                <td>{{ $sd->code }}</td>
                <td>{{ $sd->email ?? '-' }}</td>
                <td>@if($sd->status == 1)<span class="status-active">Active</span>@else<span class="status-inactive">Inactive</span>@endif</td>
                <td>
                    @php $deptIds = collect($sd->department_id ?? []); @endphp
                    @if($deptIds->count() > 0)
                        {{ $deptIds->map(function($id){ $d = \App\Models\Department::find($id); return $d ? ($d->code ?? $d->name) : null; })->filter()->implode(', ') }}
                    @else - @endif
                </td>
                <td>@if($sd->createdBy) {{ $sd->createdBy->code ?? $sd->createdBy->name }} @else - @endif</td>
                <td>@if($sd->updatedBy) {{ $sd->updatedBy->code ?? $sd->updatedBy->name }} @else - @endif</td>
                <td>{{ $sd->created_at ? $sd->created_at->format('Y-m-d H:i:s') : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="no-data">No sub-departments found</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px; text-align: center; color: #666; font-size: 10px;">Total Sub-Departments: {{ $subDepartments->count() }}</div>
</body>
</html>


