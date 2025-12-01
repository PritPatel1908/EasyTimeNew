<?php

namespace App\Http\Controllers;

use App\Exports\ActivityLogExport;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs with simple filters.
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = ActivityLog::with(['causer', 'subject'])->orderBy('created_at', 'desc');

        [$startDate, $endDate] = $this->parseDateRange(
            $request->input('start_date'),
            $request->input('end_date')
        );

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('log_name', 'like', "%{$search}%")
                    ->orWhere('event', 'like', "%{$search}%")
                    ->orWhere('subject_type', 'like', "%{$search}%");
            });
        }

        $activityLogs = $query->paginate(25)->appends($request->query());
        $minDate = ActivityLog::min('created_at');

        $defaultStartDate = $minDate ? Carbon::parse($minDate) : Carbon::now()->startOfDay();
        $defaultEndDate = Carbon::now();
        $availableEvents = ActivityLog::select('event')
            ->whereNotNull('event')
            ->distinct()
            ->orderBy('event')
            ->pluck('event');

        return view('activity-logs.index', [
            'activityLogs' => $activityLogs,
            'defaultStartDate' => $defaultStartDate,
            'defaultEndDate' => $defaultEndDate,
            'selectedStartDate' => $startDate,
            'selectedEndDate' => $endDate,
            'availableEvents' => $availableEvents,
        ]);
    }

    /**
     * Export filtered logs to Excel.
     */
    public function exportExcel(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        [$startDate, $endDate] = $this->parseDateRange(
            $request->input('start_date'),
            $request->input('end_date')
        );

        $fileName = 'activity_logs_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new ActivityLogExport($startDate, $endDate), $fileName);
    }

    /**
     * Parse date range inputs safely (returns Carbon instances or null).
     */
    protected function parseDateRange(?string $start, ?string $end): array
    {
        try {
            $startDate = $start ? Carbon::parse($start)->startOfDay() : null;
        } catch (\Exception $e) {
            $startDate = null;
        }

        try {
            $endDate = $end ? Carbon::parse($end)->endOfDay() : null;
        } catch (\Exception $e) {
            $endDate = null;
        }

        if (($start && !$startDate) || ($end && !$endDate)) {
            return [null, null];
        }

        return [$startDate, $endDate];
    }
}
