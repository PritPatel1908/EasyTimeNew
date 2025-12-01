<?php

namespace App\Http\Controllers;

use App\Exports\HalfDayRuleExport;
use App\Imports\HalfDayRuleImport;
use App\Models\ActivityLog;
use App\Models\HalfDayRule;
use App\Traits\AuditLogTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class HalfDayRuleController extends Controller
{
    use AuditLogTrait;

    /**
     * Display a listing of the half day rules.
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = HalfDayRule::with(['createdBy', 'updatedBy', 'deletedBy']);

        if ($request->has('include_deleted') && $request->include_deleted === 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $halfDayRules = $query->orderBy('created_at', 'desc')->get();

        $minCreatedDate = HalfDayRule::withoutGlobalScope('notDeleted')->min('created_at');
        $defaultStartDate = $minCreatedDate ? Carbon::parse($minCreatedDate) : Carbon::now();
        $defaultEndDate = Carbon::now();

        return view('half-day-rules.index', compact('halfDayRules', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new half day rule.
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        return view('half-day-rules.create');
    }

    /**
     * Show the form for cloning an existing half day rule.
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::with(['createdBy', 'updatedBy'])->findOrFail($id);

        $request = request();
        $request->session()->flash('cloned_data', [
            'code' => $halfDayRule->code . '_copy',
            'description' => $halfDayRule->description,
            'status' => $halfDayRule->status,
            'single_punch_allowed' => $halfDayRule->single_punch_allowed,
            'late_coming_minutes' => $halfDayRule->late_coming_minutes,
            'work_hr_less_than_minutes' => $halfDayRule->work_hr_less_than_minutes,
            'no_of_late' => $halfDayRule->no_of_late,
            'consecutive_late_coming' => $halfDayRule->consecutive_late_coming,
            'ignore_month_end_late' => $halfDayRule->ignore_month_end_late,
            'early_going_minutes' => $halfDayRule->early_going_minutes,
            'no_of_early' => $halfDayRule->no_of_early,
            'consecutive_early_going' => $halfDayRule->consecutive_early_going,
            'ignore_month_end_early' => $halfDayRule->ignore_month_end_early,
        ]);

        return redirect()->route('half-day-rules.create');
    }

    /**
     * Store a newly created half day rule in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'code' => 'required|string|max:255|unique:half_day_rules,code',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:0,1',
            'single_punch_allowed' => 'nullable|boolean',
            'late_coming_minutes' => 'nullable|integer|min:0',
            'work_hr_less_than_minutes' => 'nullable|integer|min:0',
            'no_of_late' => 'nullable|numeric|min:0',
            'consecutive_late_coming' => 'nullable|integer|min:0',
            'ignore_month_end_late' => 'nullable|boolean',
            'early_going_minutes' => 'nullable|integer|min:0',
            'no_of_early' => 'nullable|numeric|min:0',
            'consecutive_early_going' => 'nullable|numeric|min:0',
            'ignore_month_end_early' => 'nullable|numeric|min:0',
        ]);

        $halfDayRule = HalfDayRule::create([
            'code' => $request->code,
            'description' => $request->description,
            'status' => $request->status,
            'single_punch_allowed' => $request->boolean('single_punch_allowed'),
            'late_coming_minutes' => $request->late_coming_minutes ?? 0,
            'work_hr_less_than_minutes' => $request->work_hr_less_than_minutes ?? 0,
            'no_of_late' => $request->no_of_late,
            'consecutive_late_coming' => $request->consecutive_late_coming,
            'ignore_month_end_late' => $request->boolean('ignore_month_end_late'),
            'early_going_minutes' => $request->early_going_minutes ?? 0,
            'no_of_early' => $request->no_of_early,
            'consecutive_early_going' => $request->consecutive_early_going,
            'ignore_month_end_early' => $request->ignore_month_end_early,
            'is_deleted' => false,
            'created_by' => Auth::id(),
        ]);

        $halfDayRule->load(['createdBy']);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Half Day Rule created',
            'event' => 'created',
            'subject_type' => get_class($halfDayRule),
            'subject_id' => $halfDayRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'half_day_rule' => $this->getHalfDayRuleData($halfDayRule),
                'created_by' => $this->getUserData($halfDayRule->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('half-day-rules')->with('success', 'Half Day Rule created successfully.');
    }

    /**
     * Display the specified half day rule.
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);

        return view('half-day-rules.show', compact('halfDayRule'));
    }

    /**
     * Show the form for editing the specified half day rule.
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::with(['createdBy', 'updatedBy'])->findOrFail($id);

        return view('half-day-rules.edit', compact('halfDayRule'));
    }

    /**
     * Update the specified half day rule in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::with(['createdBy', 'updatedBy'])->findOrFail($id);
        $oldHalfDayRuleData = $this->getHalfDayRuleData($halfDayRule);

        $request->validate([
            'code' => 'required|string|max:255|unique:half_day_rules,code,' . $id,
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:0,1',
            'single_punch_allowed' => 'nullable|boolean',
            'late_coming_minutes' => 'nullable|integer|min:0',
            'work_hr_less_than_minutes' => 'nullable|integer|min:0',
            'no_of_late' => 'nullable|numeric|min:0',
            'consecutive_late_coming' => 'nullable|integer|min:0',
            'ignore_month_end_late' => 'nullable|boolean',
            'early_going_minutes' => 'nullable|integer|min:0',
            'no_of_early' => 'nullable|numeric|min:0',
            'consecutive_early_going' => 'nullable|numeric|min:0',
            'ignore_month_end_early' => 'nullable|numeric|min:0',
        ]);

        $halfDayRule->update([
            'code' => $request->code,
            'description' => $request->description,
            'status' => $request->status,
            'single_punch_allowed' => $request->boolean('single_punch_allowed'),
            'late_coming_minutes' => $request->late_coming_minutes ?? 0,
            'work_hr_less_than_minutes' => $request->work_hr_less_than_minutes ?? 0,
            'no_of_late' => $request->no_of_late,
            'consecutive_late_coming' => $request->consecutive_late_coming,
            'ignore_month_end_late' => $request->boolean('ignore_month_end_late'),
            'early_going_minutes' => $request->early_going_minutes ?? 0,
            'no_of_early' => $request->no_of_early,
            'consecutive_early_going' => $request->consecutive_early_going,
            'ignore_month_end_early' => $request->ignore_month_end_early,
            'updated_by' => Auth::id(),
        ]);

        $halfDayRule->refresh();
        $halfDayRule->load(['createdBy', 'updatedBy']);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Half Day Rule updated',
            'event' => 'updated',
            'subject_type' => get_class($halfDayRule),
            'subject_id' => $halfDayRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'half_day_rule' => $oldHalfDayRuleData,
                ],
                'new' => [
                    'half_day_rule' => $this->getHalfDayRuleData($halfDayRule),
                    'updated_by' => $this->getUserData($halfDayRule->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('half-day-rules')->with('success', 'Half Day Rule updated successfully.');
    }

    /**
     * Soft delete the specified half day rule.
     */
    public function destroy(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $halfDayRule = HalfDayRule::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $halfDayRuleData = $this->getHalfDayRuleData($halfDayRule);

            $halfDayRule->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id(),
                'deleted_at' => Carbon::now(),
            ]);

            $halfDayRule->refresh();
            $halfDayRule->load('deletedBy');

            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Half Day Rule deleted',
                'event' => 'deleted',
                'subject_type' => get_class($halfDayRule),
                'subject_id' => $halfDayRule->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'half_day_rule' => $halfDayRuleData,
                    'created_by' => $this->getUserData($halfDayRule->createdBy),
                    'updated_by' => $this->getUserData($halfDayRule->updatedBy),
                    'deleted_by' => $this->getUserData($halfDayRule->deletedBy),
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            return redirect()->route('half-day-rules')->with('success', "Half Day Rule '{$halfDayRule->code}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('half-day-rules')->with('error', 'Error deleting half day rule: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted half day rule.
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::withoutGlobalScope('notDeleted')->with(['createdBy', 'updatedBy'])->findOrFail($id);

        $halfDayRule->update([
            'is_deleted' => false,
            'deleted_by' => null,
            'deleted_at' => null,
        ]);

        $halfDayRule->refresh();
        $halfDayRule->load(['createdBy', 'updatedBy']);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Half Day Rule restored',
            'event' => 'restored',
            'subject_type' => get_class($halfDayRule),
            'subject_id' => $halfDayRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'half_day_rule' => $this->getHalfDayRuleData($halfDayRule),
                'created_by' => $this->getUserData($halfDayRule->createdBy),
                'updated_by' => $this->getUserData($halfDayRule->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('half-day-rules')->with('success', "Half Day Rule '{$halfDayRule->code}' has been restored successfully.");
    }

    /**
     * Check if half day rule can be permanently deleted.
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $halfDayRule = HalfDayRule::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            $tablesWithHalfDayRuleId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'half_day_rule_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            foreach ($tablesWithHalfDayRuleId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('half_day_rule_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return response()->json([
                    'canDelete' => false,
                    'message' => "This half day rule is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Half Day Rule can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete the specified half day rule.
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $halfDayRule = HalfDayRule::withoutGlobalScope('notDeleted')->findOrFail($id);
            $halfDayRuleCode = $halfDayRule->code;

            $tablesWithHalfDayRuleId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'half_day_rule_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            foreach ($tablesWithHalfDayRuleId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('half_day_rule_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return redirect()->route('half-day-rules')->with('error', "Cannot permanently delete half day rule '{$halfDayRuleCode}' as it is still being used in other records.");
            }

            foreach ($tablesWithHalfDayRuleId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('half_day_rule_id', $id)->delete();
                } catch (\Exception $e) {
                    continue;
                }
            }

            $halfDayRule->forceDelete();

            return redirect()->route('half-day-rules')->with('success', "Half Day Rule '{$halfDayRuleCode}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('half-day-rules')->with('error', 'Error permanently deleting half day rule: ' . $e->getMessage());
        }
    }

    /**
     * Import half day rules from a file.
     */
    public function import(Request $request)
    {
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            return redirect('/logout');
        }

        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv|max:2048'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        try {
            $file = $request->file('file');
            $originalFileName = strtolower($file->getClientOriginalName());

            if (!str_starts_with($originalFileName, 'half_day_rule_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "half_day_rule_import_" to import half day rules. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "half_day_rule_import_".');
            }

            $import = new HalfDayRuleImport();
            Excel::import($import, $file);

            $successCount = $import->getSuccessCount();
            $errors = $import->getErrors();

            $message = '';
            $detailedErrors = [];

            if (count($errors) > 0) {
                $message = "Import completed with {$successCount} successful import(s) and " . count($errors) . " error(s).";

                foreach ($errors as $error) {
                    $rowInfo = 'Row with ';
                    if (isset($error['row'])) {
                        $rowInfo .= 'data: ' . json_encode($error['row']);
                    }
                    $detailedErrors[] = ($error['error'] ?? 'Unknown error') . '. ' . $rowInfo;
                }
            } else {
                $message = "Successfully imported {$successCount} half day rule(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('half-day-rules')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('half-day-rules')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export half day rules to Excel.
     */
    public function exportExcel(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $selectedIds = $request->get('selected_ids');
            if ($selectedIds) {
                $selectedIds = explode(',', $selectedIds);
                $selectedIds = array_filter($selectedIds);
            }

            $fileName = 'half_day_rules_' . date('Y-m-d_His') . '.xlsx';
            $export = new HalfDayRuleExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('half-day-rules')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export half day rules to PDF.
     */
    public function exportPdf(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $selectedIds = $request->get('selected_ids');

            if ($selectedIds) {
                $selectedIds = explode(',', $selectedIds);
                $selectedIds = array_filter($selectedIds);
                $halfDayRules = HalfDayRule::with(['createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $halfDayRules = HalfDayRule::with(['createdBy', 'updatedBy'])->get();
            }

            $data = [
                'halfDayRules' => $halfDayRules,
                'title' => 'Half Day Rules Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('half-day-rules.pdf', $data);
            $fileName = 'half_day_rules_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('half-day-rules')->with('error', 'PDF export failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a sample import file.
     */
    public function downloadSample()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $sampleData = [
                ['code', 'description', 'status', 'single_punch_allowed', 'late_coming_minutes', 'work_hr_less_than_minutes', 'no_of_late', 'consecutive_late_coming', 'ignore_month_end_late', 'early_going_minutes', 'no_of_early', 'consecutive_early_going', 'ignore_month_end_early'],
                ['HDR001', 'Standard Half Day Rule', '1', '1', '15', '240', '2', '3', '0', '15', '2', '3', '0'],
                ['HDR002', 'Flexible Half Day Rule', '1', '0', '30', '180', '1', '2', '1', '30', '1', '2', '1'],
            ];

            $fileName = 'half_day_rule_import_sample_' . date('Y-m-d_His') . '.xlsx';

            $export = new class($sampleData) implements \Maatwebsite\Excel\Concerns\FromArray {
                protected $data;

                public function __construct(array $data)
                {
                    $this->data = $data;
                }

                public function array(): array
                {
                    return $this->data;
                }
            };

            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('half-day-rules')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Prepare half day rule data array for logging.
     */
    protected function getHalfDayRuleData(HalfDayRule $halfDayRule): array
    {
        return [
            'id' => $halfDayRule->id,
            'code' => $halfDayRule->code,
            'description' => $halfDayRule->description,
            'status' => $halfDayRule->status,
            'status_text' => $halfDayRule->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => (bool) $halfDayRule->is_deleted,
            'single_punch_allowed' => (bool) $halfDayRule->single_punch_allowed,
            'late_coming_minutes' => $halfDayRule->late_coming_minutes,
            'work_hr_less_than_minutes' => $halfDayRule->work_hr_less_than_minutes,
            'no_of_late' => $halfDayRule->no_of_late,
            'consecutive_late_coming' => $halfDayRule->consecutive_late_coming,
            'ignore_month_end_late' => (bool) $halfDayRule->ignore_month_end_late,
            'early_going_minutes' => $halfDayRule->early_going_minutes,
            'no_of_early' => $halfDayRule->no_of_early,
            'consecutive_early_going' => $halfDayRule->consecutive_early_going,
            'ignore_month_end_early' => $halfDayRule->ignore_month_end_early,
            'created_at' => $halfDayRule->created_at ? $halfDayRule->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $halfDayRule->updated_at ? $halfDayRule->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }
}

