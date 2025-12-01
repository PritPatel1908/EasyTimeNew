<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\AbsentRule;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\AbsentRuleImport;
use App\Exports\AbsentRuleExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsentRuleController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the absent rules index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = AbsentRule::with(['createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $absentRules = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = AbsentRule::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('absent-rules.index', compact('absentRules', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new absent rule
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        return view('absent-rules.create');
    }

    /**
     * Show the form for cloning an absent rule
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::with(['createdBy', 'updatedBy'])->findOrFail($id);

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'code' => $absentRule->code . '_copy', // Add _copy to avoid duplicate
            'description' => $absentRule->description,
            'work_hr_less_than_minutes' => $absentRule->work_hr_less_than_minutes,
            'allow_single_punch' => $absentRule->allow_single_punch,
            'late_coming_minutes' => $absentRule->late_coming_minutes,
            'no_of_late' => $absentRule->no_of_late,
            'consecutive_late_coming' => $absentRule->consecutive_late_coming,
            'ignore_month_end_late' => $absentRule->ignore_month_end_late,
            'early_going_minutes' => $absentRule->early_going_minutes,
            'no_of_early' => $absentRule->no_of_early,
            'consecutive_early_going' => $absentRule->consecutive_early_going,
            'ignore_month_end_early' => $absentRule->ignore_month_end_early,
            'status' => $absentRule->status,
        ]);

        return redirect()->route('absent-rules.create');
    }

    /**
     * Store a newly created absent rule
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'code' => 'required|string|max:255|unique:absent_rules,code',
            'description' => 'nullable|string',
            'work_hr_less_than_minutes' => 'required|integer|min:0',
            'allow_single_punch' => 'nullable|boolean',
            'late_coming_minutes' => 'nullable|integer|min:0',
            'no_of_late' => 'nullable|numeric|min:0',
            'consecutive_late_coming' => 'nullable|numeric|min:0',
            'ignore_month_end_late' => 'nullable|boolean',
            'early_going_minutes' => 'nullable|integer|min:0',
            'no_of_early' => 'nullable|numeric|min:0',
            'consecutive_early_going' => 'nullable|numeric|min:0',
            'ignore_month_end_early' => 'nullable|boolean',
            'status' => 'required|in:0,1',
        ]);

        $absentRule = AbsentRule::create([
            'code' => $request->code,
            'description' => $request->description,
            'work_hr_less_than_minutes' => $request->work_hr_less_than_minutes,
            'allow_single_punch' => $request->has('allow_single_punch') ? (bool)$request->allow_single_punch : false,
            'late_coming_minutes' => $request->late_coming_minutes,
            'no_of_late' => $request->no_of_late,
            'consecutive_late_coming' => $request->consecutive_late_coming,
            'ignore_month_end_late' => $request->has('ignore_month_end_late') ? (bool)$request->ignore_month_end_late : false,
            'early_going_minutes' => $request->early_going_minutes,
            'no_of_early' => $request->no_of_early,
            'consecutive_early_going' => $request->consecutive_early_going,
            'ignore_month_end_early' => $request->has('ignore_month_end_early') ? (bool)$request->ignore_month_end_early : false,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Load relationships for logging
        $absentRule->load(['createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Absent rule created',
            'event' => 'created',
            'subject_type' => get_class($absentRule),
            'subject_id' => $absentRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'absent_rule' => $this->getAbsentRuleData($absentRule),
                'created_by' => $this->getUserData($absentRule->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('absent-rules')->with('success', 'Absent rule created successfully.');
    }

    /**
     * Display the specified absent rule
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::with(['createdBy', 'updatedBy'])->findOrFail($id);
        return view('absent-rules.show', compact('absentRule'));
    }

    /**
     * Show the form for editing an absent rule
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::with(['createdBy', 'updatedBy'])->findOrFail($id);

        return view('absent-rules.edit', compact('absentRule'));
    }

    /**
     * Update the specified absent rule
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::with(['createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldAbsentRuleData = $this->getAbsentRuleData($absentRule);

        $request->validate([
            'code' => 'required|string|max:255|unique:absent_rules,code,' . $id,
            'description' => 'nullable|string',
            'work_hr_less_than_minutes' => 'required|integer|min:0',
            'allow_single_punch' => 'nullable|boolean',
            'late_coming_minutes' => 'nullable|integer|min:0',
            'no_of_late' => 'nullable|numeric|min:0',
            'consecutive_late_coming' => 'nullable|numeric|min:0',
            'ignore_month_end_late' => 'nullable|boolean',
            'early_going_minutes' => 'nullable|integer|min:0',
            'no_of_early' => 'nullable|numeric|min:0',
            'consecutive_early_going' => 'nullable|numeric|min:0',
            'ignore_month_end_early' => 'nullable|boolean',
            'status' => 'required|in:0,1',
        ]);

        $absentRule->update([
            'code' => $request->code,
            'description' => $request->description,
            'work_hr_less_than_minutes' => $request->work_hr_less_than_minutes,
            'allow_single_punch' => $request->has('allow_single_punch') ? (bool)$request->allow_single_punch : false,
            'late_coming_minutes' => $request->late_coming_minutes,
            'no_of_late' => $request->no_of_late,
            'consecutive_late_coming' => $request->consecutive_late_coming,
            'ignore_month_end_late' => $request->has('ignore_month_end_late') ? (bool)$request->ignore_month_end_late : false,
            'early_going_minutes' => $request->early_going_minutes,
            'no_of_early' => $request->no_of_early,
            'consecutive_early_going' => $request->consecutive_early_going,
            'ignore_month_end_early' => $request->has('ignore_month_end_early') ? (bool)$request->ignore_month_end_early : false,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Reload to get new data with relationships
        $absentRule->refresh();
        $absentRule->load(['createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Absent rule updated',
            'event' => 'updated',
            'subject_type' => get_class($absentRule),
            'subject_id' => $absentRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'absent_rule' => $oldAbsentRuleData,
                ],
                'new' => [
                    'absent_rule' => $this->getAbsentRuleData($absentRule),
                    'updated_by' => $this->getUserData($absentRule->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('absent-rules')->with('success', 'Absent rule updated successfully.');
    }

    /**
     * Soft delete the specified absent rule
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $absentRule = AbsentRule::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $absentRuleCode = $absentRule->code;

            // Get data before deletion for logging
            $absentRuleData = $this->getAbsentRuleData($absentRule);

            // Soft delete by setting is_deleted to true
            $absentRule->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $absentRule->refresh();
            $absentRule->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Absent rule deleted',
                'event' => 'deleted',
                'subject_type' => get_class($absentRule),
                'subject_id' => $absentRule->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'absent_rule' => $absentRuleData,
                    'created_by' => $this->getUserData($absentRule->createdBy),
                    'updated_by' => $this->getUserData($absentRule->updatedBy),
                    'deleted_by' => $this->getUserData($absentRule->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('absent-rules')->with('success', "Absent rule '{$absentRuleCode}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('absent-rules')->with('error', 'Error deleting absent rule: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted absent rule
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::withoutGlobalScope('notDeleted')->with(['createdBy', 'updatedBy'])->findOrFail($id);
        $absentRuleCode = $absentRule->code;

        // Restore by setting is_deleted to false
        $absentRule->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $absentRule->refresh();
        $absentRule->load(['createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Absent rule restored',
            'event' => 'restored',
            'subject_type' => get_class($absentRule),
            'subject_id' => $absentRule->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'absent_rule' => $this->getAbsentRuleData($absentRule),
                'created_by' => $this->getUserData($absentRule->createdBy),
                'updated_by' => $this->getUserData($absentRule->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('absent-rules')->with('success', "Absent rule '{$absentRuleCode}' has been restored successfully.");
    }

    /**
     * Check if absent rule can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $absentRule = AbsentRule::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Check if any users are using this absent rule
            $usersCount = DB::table('users')->where('absent_rule_id', $id)->count();

            if ($usersCount > 0) {
                return response()->json([
                    'canDelete' => false,
                    'message' => "This absent rule is being used by {$usersCount} user(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Absent rule can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete an absent rule
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $absentRule = AbsentRule::withoutGlobalScope('notDeleted')->findOrFail($id);
            $absentRuleCode = $absentRule->code;

            // Check for dependencies
            $usersCount = DB::table('users')->where('absent_rule_id', $id)->count();

            if ($usersCount > 0) {
                return redirect()->route('absent-rules')->with('error', "Cannot permanently delete absent rule '{$absentRuleCode}' as it is still being used by {$usersCount} user(s).");
            }

            // Permanently delete the absent rule
            $absentRule->forceDelete();

            return redirect()->route('absent-rules')->with('success', "Absent rule '{$absentRuleCode}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('absent-rules')->with('error', 'Error permanently deleting absent rule: ' . $e->getMessage());
        }
    }

    /**
     * Import absent rules from Excel/CSV file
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

            // Validate filename - should start with 'absent_rule_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'absent_rule_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "absent_rule_import_" to import absent rules. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "absent_rule_import_".');
            }

            $import = new AbsentRuleImport();

            Excel::import($import, $file);

            $successCount = $import->getSuccessCount();
            $errors = $import->getErrors();

            $message = '';
            $detailedErrors = [];

            if (count($errors) > 0) {
                $message = "Import completed with {$successCount} successful import(s) and " . count($errors) . " error(s).";

                // Add detailed error information
                foreach ($errors as $error) {
                    $rowInfo = 'Row with ';
                    if (isset($error['row'])) {
                        $rowInfo .= 'data: ' . json_encode($error['row']);
                    }
                    $detailedErrors[] = ($error['error'] ?? 'Unknown error') . '. ' . $rowInfo;
                }
            } else {
                $message = "Successfully imported {$successCount} absent rule(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('absent-rules')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('absent-rules')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export absent rules to Excel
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

            $fileName = 'absent_rules_' . date('Y-m-d_His') . '.xlsx';
            $export = new AbsentRuleExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('absent-rules')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export absent rules to PDF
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
                $absentRules = AbsentRule::with(['createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $absentRules = AbsentRule::with(['createdBy', 'updatedBy'])->get();
            }

            $data = [
                'absentRules' => $absentRules,
                'title' => 'Absent Rules Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('absent-rules.pdf', $data);
            $fileName = 'absent_rules_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('absent-rules')->with('error', 'PDF export failed: ' . $e->getMessage());
        }
    }

    /**
     * Download sample import file
     */
    public function downloadSample()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            // Create a simple sample absent rule data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['code', 'description', 'work_hr_less_than_minutes', 'allow_single_punch', 'late_coming_minutes', 'no_of_late', 'consecutive_late_coming', 'ignore_month_end_late', 'early_going_minutes', 'no_of_early', 'consecutive_early_going', 'ignore_month_end_early', 'status'],
                ['AR001', 'Default Absent Rule', '200', '0', '10', '3', '3', '1', '10', '3', '3', '1', '1'],
                ['AR002', 'Strict Absent Rule', '180', '0', '5', '2', '2', '0', '5', '2', '2', '0', '1'],
            ];

            $fileName = 'absent_rule_import_sample_' . date('Y-m-d_His') . '.xlsx';

            // Create a custom export just for the sample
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
            return redirect()->route('absent-rules')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get absent rule data for logging
     */
    protected function getAbsentRuleData($absentRule)
    {
        if (!$absentRule) {
            return null;
        }

        return [
            'id' => $absentRule->id,
            'code' => $absentRule->code,
            'description' => $absentRule->description,
            'work_hr_less_than_minutes' => $absentRule->work_hr_less_than_minutes,
            'allow_single_punch' => $absentRule->allow_single_punch,
            'late_coming_minutes' => $absentRule->late_coming_minutes,
            'no_of_late' => $absentRule->no_of_late,
            'consecutive_late_coming' => $absentRule->consecutive_late_coming,
            'ignore_month_end_late' => $absentRule->ignore_month_end_late,
            'early_going_minutes' => $absentRule->early_going_minutes,
            'no_of_early' => $absentRule->no_of_early,
            'consecutive_early_going' => $absentRule->consecutive_early_going,
            'ignore_month_end_early' => $absentRule->ignore_month_end_early,
            'status' => $absentRule->status,
            'status_text' => $absentRule->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $absentRule->is_deleted ?? false,
            'created_at' => $absentRule->created_at ? $absentRule->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $absentRule->updated_at ? $absentRule->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }
}

