<?php

namespace App\Http\Controllers;

use App\Exports\ShiftExport;
use App\Imports\ShiftImport;
use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Location;
use App\Models\Shift;
use App\Traits\AuditLogTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ShiftController extends Controller
{
    use AuditLogTrait;

    /**
     * Display a listing of the shifts.
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Shift::with(['createdBy', 'updatedBy', 'deletedBy']);

        if ($request->has('include_deleted') && $request->include_deleted === 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $shifts = $query->orderBy('created_at', 'desc')->get();
        $shifts = $this->loadDisplayCollections($shifts);

        $minCreatedDate = Shift::withoutGlobalScope('notDeleted')->min('created_at');
        $defaultStartDate = $minCreatedDate ? Carbon::parse($minCreatedDate) : Carbon::now();
        $defaultEndDate = Carbon::now();

        return view('shifts.index', compact('shifts', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new shift.
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();

        return view('shifts.create', compact('locations', 'companies'));
    }

    /**
     * Show the form for cloning an existing shift.
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::with(['createdBy', 'updatedBy'])->findOrFail($id);

        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $shift->name,
            'code' => $shift->code . '_copy',
            'status' => $shift->status,
            'location_ids' => $this->normalizeIds($shift->location_id),
            'company_ids' => $this->normalizeIds($shift->company_id),
            'in_time' => $shift->in_time ? $shift->in_time->format('H:i') : null,
            'out_time' => $shift->out_time ? $shift->out_time->format('H:i') : null,
            'first_half_end_time' => $shift->first_half_end_time ? $shift->first_half_end_time->format('H:i') : null,
            'second_half_start_time' => $shift->second_half_start_time ? $shift->second_half_start_time->format('H:i') : null,
            'brack_start_time' => $shift->brack_start_time ? $shift->brack_start_time->format('H:i') : null,
            'brack_end_time' => $shift->brack_end_time ? $shift->brack_end_time->format('H:i') : null,
            'break_start_time' => $shift->brack_start_time ? $shift->brack_start_time->format('H:i') : null,
            'break_end_time' => $shift->brack_end_time ? $shift->brack_end_time->format('H:i') : null,
            'auto_from' => $shift->auto_from ? $shift->auto_from->format('H:i') : null,
            'auto_to' => $shift->auto_to ? $shift->auto_to->format('H:i') : null,
            'is_night_shift' => $shift->is_night_shift,
            'set_cutoff' => $shift->set_cutoff,
            'cutoff_time' => $shift->cutoff_time ? (is_object($shift->cutoff_time) ? $shift->cutoff_time->format('H:i') : $shift->cutoff_time) : null,
        ]);

        return redirect()->route('shifts.create');
    }

    /**
     * Store a newly created shift in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:shifts,code',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
            'in_time' => 'nullable|date_format:H:i',
            'out_time' => 'nullable|date_format:H:i',
            'first_half_end_time' => 'nullable|date_format:H:i',
            'second_half_start_time' => 'nullable|date_format:H:i',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i',
            'auto_from' => 'nullable|date_format:H:i',
            'auto_to' => 'nullable|date_format:H:i',
            'cutoff_time' => ['nullable', 'regex:/^[0-9]{1,3}:[0-5][0-9]$/'],
            'is_night_shift' => 'nullable|boolean',
            'set_cutoff' => 'nullable|boolean',
        ]);

        $locationIds = $this->sanitizeIdsInput($request->input('location_ids', []));
        $companyIds = $this->sanitizeIdsInput($request->input('company_ids', []));

        $breakStart = $request->input('break_start_time', $request->input('brack_start_time'));
        $breakEnd = $request->input('break_end_time', $request->input('brack_end_time'));

        $shift = Shift::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
            'in_time' => $this->parseTimeInput($request->in_time),
            'out_time' => $this->parseTimeInput($request->out_time),
            'first_half_end_time' => $this->parseTimeInput($request->first_half_end_time),
            'second_half_start_time' => $this->parseTimeInput($request->second_half_start_time),
            'brack_start_time' => $this->parseTimeInput($breakStart),
            'brack_end_time' => $this->parseTimeInput($breakEnd),
            'auto_from' => $this->parseTimeInput($request->auto_from),
            'auto_to' => $this->parseTimeInput($request->auto_to),
            'is_night_shift' => $request->boolean('is_night_shift'),
            'set_cutoff' => $request->boolean('set_cutoff'),
            'cutoff_time' => $request->boolean('set_cutoff') ? $this->parseCutoffTime($request->cutoff_time) : null,
            'is_deleted' => false,
            'created_by' => Auth::id(),
        ]);

        $shift->load(['createdBy']);
        $collections = $this->getCollectionsForShift($shift);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Shift created',
            'event' => 'created',
            'subject_type' => get_class($shift),
            'subject_id' => $shift->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'shift' => $this->getShiftData($shift),
                'locations' => $this->getLocationsData($collections['locations']),
                'companies' => $this->getCompaniesData($collections['companies']),
                'created_by' => $this->getUserData($shift->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('shifts')->with('success', 'Shift created successfully.');
    }

    /**
     * Display the specified shift.
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
        $shift = $this->loadDisplayCollections($shift);

        return view('shifts.show', compact('shift'));
    }

    /**
     * Show the form for editing the specified shift.
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::with(['createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();

        return view('shifts.edit', compact('shift', 'locations', 'companies'));
    }

    /**
     * Update the specified shift in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::with(['createdBy', 'updatedBy'])->findOrFail($id);
        $oldCollections = $this->getCollectionsForShift($shift);
        $oldShiftData = $this->getShiftData($shift);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:shifts,code,' . $id,
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
            'in_time' => 'nullable|date_format:H:i',
            'out_time' => 'nullable|date_format:H:i',
            'first_half_end_time' => 'nullable|date_format:H:i',
            'second_half_start_time' => 'nullable|date_format:H:i',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i',
            'auto_from' => 'nullable|date_format:H:i',
            'auto_to' => 'nullable|date_format:H:i',
            'cutoff_time' => ['nullable', 'regex:/^[0-9]{1,3}:[0-5][0-9]$/'],
            'is_night_shift' => 'nullable|boolean',
            'set_cutoff' => 'nullable|boolean',
        ]);

        $locationIds = $this->sanitizeIdsInput($request->input('location_ids', []));
        $companyIds = $this->sanitizeIdsInput($request->input('company_ids', []));

        $breakStart = $request->input('break_start_time', $request->input('brack_start_time'));
        $breakEnd = $request->input('break_end_time', $request->input('brack_end_time'));

        $shift->update([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
            'in_time' => $this->parseTimeInput($request->in_time),
            'out_time' => $this->parseTimeInput($request->out_time),
            'first_half_end_time' => $this->parseTimeInput($request->first_half_end_time),
            'second_half_start_time' => $this->parseTimeInput($request->second_half_start_time),
            'brack_start_time' => $this->parseTimeInput($breakStart),
            'brack_end_time' => $this->parseTimeInput($breakEnd),
            'auto_from' => $this->parseTimeInput($request->auto_from),
            'auto_to' => $this->parseTimeInput($request->auto_to),
            'is_night_shift' => $request->boolean('is_night_shift'),
            'set_cutoff' => $request->boolean('set_cutoff'),
            'cutoff_time' => $request->boolean('set_cutoff') ? $this->parseCutoffTime($request->cutoff_time) : null,
            'updated_by' => Auth::id(),
        ]);

        $shift->refresh();
        $shift->load(['createdBy', 'updatedBy']);
        $newCollections = $this->getCollectionsForShift($shift);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Shift updated',
            'event' => 'updated',
            'subject_type' => get_class($shift),
            'subject_id' => $shift->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'shift' => $oldShiftData,
                    'locations' => $this->getLocationsData($oldCollections['locations']),
                    'companies' => $this->getCompaniesData($oldCollections['companies']),
                ],
                'new' => [
                    'shift' => $this->getShiftData($shift),
                    'locations' => $this->getLocationsData($newCollections['locations']),
                    'companies' => $this->getCompaniesData($newCollections['companies']),
                    'updated_by' => $this->getUserData($shift->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('shifts')->with('success', 'Shift updated successfully.');
    }

    /**
     * Soft delete the specified shift.
     */
    public function destroy(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $shift = Shift::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $collections = $this->getCollectionsForShift($shift);
            $shiftData = $this->getShiftData($shift);

            $shift->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id(),
                'deleted_at' => Carbon::now(),
            ]);

            $shift->refresh();
            $shift->load('deletedBy');

            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Shift deleted',
                'event' => 'deleted',
                'subject_type' => get_class($shift),
                'subject_id' => $shift->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'shift' => $shiftData,
                    'locations' => $this->getLocationsData($collections['locations']),
                    'companies' => $this->getCompaniesData($collections['companies']),
                    'created_by' => $this->getUserData($shift->createdBy),
                    'updated_by' => $this->getUserData($shift->updatedBy),
                    'deleted_by' => $this->getUserData($shift->deletedBy),
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            return redirect()->route('shifts')->with('success', "Shift '{$shift->name}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('shifts')->with('error', 'Error deleting shift: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted shift.
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::withoutGlobalScope('notDeleted')->with(['createdBy', 'updatedBy'])->findOrFail($id);
        $collections = $this->getCollectionsForShift($shift);

        $shift->update([
            'is_deleted' => false,
            'deleted_by' => null,
            'deleted_at' => null,
        ]);

        $shift->refresh();
        $shift->load(['createdBy', 'updatedBy']);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Shift restored',
            'event' => 'restored',
            'subject_type' => get_class($shift),
            'subject_id' => $shift->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'shift' => $this->getShiftData($shift),
                'locations' => $this->getLocationsData($collections['locations']),
                'companies' => $this->getCompaniesData($collections['companies']),
                'created_by' => $this->getUserData($shift->createdBy),
                'updated_by' => $this->getUserData($shift->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('shifts')->with('success', "Shift '{$shift->name}' has been restored successfully.");
    }

    /**
     * Check if shift can be permanently deleted.
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shift = Shift::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            $tablesWithShiftId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'shift_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            foreach ($tablesWithShiftId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('shift_id', $id)->count();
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
                    'message' => "This shift is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Shift can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete the specified shift.
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $shift = Shift::withoutGlobalScope('notDeleted')->findOrFail($id);
            $shiftName = $shift->name;

            $tablesWithShiftId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'shift_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            foreach ($tablesWithShiftId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('shift_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return redirect()->route('shifts')->with('error', "Cannot permanently delete shift '{$shiftName}' as it is still being used in other records.");
            }

            foreach ($tablesWithShiftId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('shift_id', $id)->delete();
                } catch (\Exception $e) {
                    continue;
                }
            }

            $shift->forceDelete();

            return redirect()->route('shifts')->with('success', "Shift '{$shiftName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('shifts')->with('error', 'Error permanently deleting shift: ' . $e->getMessage());
        }
    }

    /**
     * Import shifts from a file.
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

            if (!str_starts_with($originalFileName, 'shift_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "shift_import_" to import shifts. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "shift_import_".');
            }

            $import = new ShiftImport();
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
                $message = "Successfully imported {$successCount} shift(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('shifts')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('shifts')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export shifts to Excel.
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

            $fileName = 'shifts_' . date('Y-m-d_His') . '.xlsx';
            $export = new ShiftExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('shifts')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export shifts to PDF.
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
                $shifts = Shift::with(['createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $shifts = Shift::with(['createdBy', 'updatedBy'])->get();
            }

            $shifts = $this->loadDisplayCollections($shifts);

            $data = [
                'shifts' => $shifts,
                'title' => 'Shifts Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('shifts.pdf', $data);
            $fileName = 'shifts_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('shifts')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            $locations = Location::where('status', 1)->limit(3)->get();
            $companies = Company::where('status', 1)->limit(3)->get();

            $locationCodes = $locations->pluck('code')->toArray();
            $companyCodes = $companies->pluck('code')->toArray();

            $sampleLocationCodes = !empty($locationCodes) ? implode(', ', $locationCodes) : 'LOC001';
            $sampleCompanyCodes = !empty($companyCodes) ? implode(', ', $companyCodes) : 'COMP001';

            $sampleData = [
                ['name', 'code', 'status', 'locations', 'companies', 'in_time', 'out_time', 'first_half_end_time', 'second_half_start_time', 'break_start_time', 'break_end_time', 'auto_from', 'auto_to', 'is_night_shift', 'set_cutoff', 'cutoff_time'],
                ['General Shift', 'SHIFT001', '1', $sampleLocationCodes, $sampleCompanyCodes, '09:00', '18:00', '13:00', '14:00', '13:00', '13:45', '08:45', '18:15', '0', '0', ''],
                ['Night Shift', 'SHIFT002', 'Active', '', '', '21:00', '06:00', '', '', '', '', '', '', '1', '1', '05:00'],
            ];

            $fileName = 'shift_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('shifts')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Normalize and sanitize request IDs.
     */
    protected function sanitizeIdsInput($ids): ?array
    {
        if (!is_array($ids) || empty($ids)) {
            return null;
        }

        $clean = array_values(array_unique(array_filter(array_map('intval', $ids))));

        return !empty($clean) ? $clean : null;
    }

    /**
     * Normalize stored IDs into an array.
     */
    protected function normalizeIds($value): array
    {
        if (empty($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_unique(array_filter(array_map('intval', $value))));
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_values(array_unique(array_filter(array_map('intval', $decoded))));
            }
        }

        return [intval($value)];
    }

    /**
     * Parse time input from form.
     */
    protected function parseTimeInput(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('H:i', $value)->format('H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    protected function parseCutoffTime(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        // Allow extended time format (e.g., 45:00, 55:00, 60:00) - MM:SS or extended HH:MM
        // Validate format: 1-3 digits, colon, then 00-59
        if (preg_match('/^[0-9]{1,3}:[0-5][0-9]$/', $value)) {
            // Since cutoff_time is now stored as VARCHAR (for SQL Server compatibility),
            // we can store it in a simple format: HH:MM or HHH:MM
            // For display consistency, we'll store it as-is (e.g., "45:00", "60:00")
            return $value;
        }

        return null;
    }

    /**
     * Prepare shift data array for logging.
     */
    protected function getShiftData(Shift $shift): array
    {
        return [
            'id' => $shift->id,
            'name' => $shift->name,
            'code' => $shift->code,
            'status' => $shift->status,
            'status_text' => $shift->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => (bool) $shift->is_deleted,
            'in_time' => $shift->in_time ? $shift->in_time->format('H:i') : null,
            'out_time' => $shift->out_time ? $shift->out_time->format('H:i') : null,
            'first_half_end_time' => $shift->first_half_end_time ? $shift->first_half_end_time->format('H:i') : null,
            'second_half_start_time' => $shift->second_half_start_time ? $shift->second_half_start_time->format('H:i') : null,
            'brack_start_time' => $shift->brack_start_time ? $shift->brack_start_time->format('H:i') : null,
            'brack_end_time' => $shift->brack_end_time ? $shift->brack_end_time->format('H:i') : null,
            'auto_from' => $shift->auto_from ? $shift->auto_from->format('H:i') : null,
            'auto_to' => $shift->auto_to ? $shift->auto_to->format('H:i') : null,
            'is_night_shift' => (bool) $shift->is_night_shift,
            'set_cutoff' => (bool) $shift->set_cutoff,
            'cutoff_time' => $shift->cutoff_time ? (is_object($shift->cutoff_time) ? $shift->cutoff_time->format('H:i') : $shift->cutoff_time) : null,
            'created_at' => $shift->created_at ? $shift->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $shift->updated_at ? $shift->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }

    /**
     * Prepare locations data array for logging.
     */
    protected function getLocationsData(Collection $locations): array
    {
        if ($locations->isEmpty()) {
            return [];
        }

        return $locations->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->code,
                'email' => $location->email,
                'status' => $location->status,
            ];
        })->toArray();
    }

    /**
     * Prepare companies data array for logging.
     */
    protected function getCompaniesData(Collection $companies): array
    {
        if ($companies->isEmpty()) {
            return [];
        }

        return $companies->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'code' => $company->code,
                'email' => $company->email,
                'status' => $company->status,
            ];
        })->toArray();
    }

    /**
     * Load collections for display (locations and companies).
     *
     * @param  \Illuminate\Support\Collection|Shift  $items
     * @return \Illuminate\Support\Collection|Shift
     */
    protected function loadDisplayCollections($items)
    {
        $isSingle = false;

        if ($items instanceof Shift) {
            $isSingle = true;
            $items = collect([$items]);
        }

        $locationIds = $items->flatMap(function ($shift) {
            return $this->normalizeIds($shift->location_id);
        })->unique()->filter();

        $companyIds = $items->flatMap(function ($shift) {
            return $this->normalizeIds($shift->company_id);
        })->unique()->filter();

        $locations = $locationIds->isNotEmpty()
            ? Location::whereIn('id', $locationIds)->get()->keyBy('id')
            : collect();

        $companies = $companyIds->isNotEmpty()
            ? Company::whereIn('id', $companyIds)->get()->keyBy('id')
            : collect();

        $items = $items->map(function ($shift) use ($locations, $companies) {
            $shift->locationCollection = collect($this->normalizeIds($shift->location_id))
                ->map(fn ($id) => $locations->get($id))
                ->filter()
                ->values();

            $shift->companyCollection = collect($this->normalizeIds($shift->company_id))
                ->map(fn ($id) => $companies->get($id))
                ->filter()
                ->values();

            return $shift;
        });

        return $isSingle ? $items->first() : $items;
    }

    /**
     * Get related collections for a shift.
     */
    protected function getCollectionsForShift(Shift $shift): array
    {
        $locationIds = $this->normalizeIds($shift->location_id);
        $companyIds = $this->normalizeIds($shift->company_id);

        return [
            'locations' => !empty($locationIds) ? Location::whereIn('id', $locationIds)->get() : collect(),
            'companies' => !empty($companyIds) ? Company::whereIn('id', $companyIds)->get() : collect(),
        ];
    }
}

