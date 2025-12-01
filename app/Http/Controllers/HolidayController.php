<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Holiday;
use App\Models\Location;
use App\Models\Category;
use App\Models\Shift;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\HolidayImport;
use App\Exports\HolidayExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class HolidayController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the holidays index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $holidays = $query->orderBy('date', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Holiday::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('holidays.index', compact('holidays', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new holiday
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $shifts = Shift::where('status', 1)->orderBy('name')->get();
        return view('holidays.create', compact('locations', 'categories', 'shifts'));
    }

    /**
     * Show the form for cloning a holiday
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $shifts = Shift::where('status', 1)->orderBy('name')->get();

            // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $holiday->name,
            'date' => $holiday->date->format('Y-m-d'),
            'status' => $holiday->status,
            'location_ids' => $holiday->locations->pluck('id')->toArray(),
            'category_ids' => $holiday->categories->pluck('id')->toArray(),
            'shift_ids' => $holiday->shifts->pluck('id')->toArray(),
        ]);

        return redirect()->route('holidays.create');
    }

    /**
     * Store a newly created holiday
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'shift_ids' => 'nullable|array',
            'shift_ids.*' => 'exists:shifts,id'
        ]);

        $holiday = Holiday::create([
            'name' => $request->name,
            'date' => $request->date,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Attach locations if provided
        if ($request->has('location_ids') && !empty($request->location_ids)) {
            $holiday->locations()->attach($request->location_ids);
        }

        // Attach categories if provided
        if ($request->has('category_ids') && !empty($request->category_ids)) {
            $holiday->categories()->attach($request->category_ids);
        }

        // Attach shifts if provided
        if ($request->has('shift_ids') && !empty($request->shift_ids)) {
            $holiday->shifts()->attach($request->shift_ids);
        }

        // Load relationships for logging
        $holiday->load(['locations', 'categories', 'shifts', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Holiday created',
            'event' => 'created',
            'subject_type' => get_class($holiday),
            'subject_id' => $holiday->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'holiday' => $this->getHolidayData($holiday),
                'locations' => $this->getLocationsData($holiday->locations),
                'categories' => $this->getCategoriesData($holiday->categories),
                'shifts' => $this->getShiftsData($holiday->shifts),
                'created_by' => $this->getUserData($holiday->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('holidays')->with('success', 'Holiday created successfully.');
    }

    /**
     * Display the specified holiday
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('holidays.show', compact('holiday'));
    }

    /**
     * Show the form for editing a holiday
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $shifts = Shift::where('status', 1)->orderBy('name')->get();

        return view('holidays.edit', compact('holiday', 'locations', 'categories', 'shifts'));
    }

    /**
     * Update the specified holiday
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldHolidayData = $this->getHolidayData($holiday);
        $oldLocationsData = $this->getLocationsData($holiday->locations);
        $oldCategoriesData = $this->getCategoriesData($holiday->categories);
        $oldShiftsData = $this->getShiftsData($holiday->shifts);

        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'shift_ids' => 'nullable|array',
            'shift_ids.*' => 'exists:shifts,id'
        ]);

        $holiday->update([
            'name' => $request->name,
            'date' => $request->date,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Sync locations
        if ($request->has('location_ids')) {
            $holiday->locations()->sync($request->location_ids);
        } else {
            $holiday->locations()->detach();
        }

        // Sync categories
        if ($request->has('category_ids')) {
            $holiday->categories()->sync($request->category_ids);
        } else {
            $holiday->categories()->detach();
        }

        // Sync shifts
        if ($request->has('shift_ids')) {
            $holiday->shifts()->sync($request->shift_ids);
        } else {
            $holiday->shifts()->detach();
        }

        // Reload to get new data with relationships
        $holiday->refresh();
        $holiday->load(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Holiday updated',
            'event' => 'updated',
            'subject_type' => get_class($holiday),
            'subject_id' => $holiday->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'holiday' => $oldHolidayData,
                    'locations' => $oldLocationsData,
                    'categories' => $oldCategoriesData,
                    'shifts' => $oldShiftsData,
                ],
                'new' => [
                    'holiday' => $this->getHolidayData($holiday),
                    'locations' => $this->getLocationsData($holiday->locations),
                    'categories' => $this->getCategoriesData($holiday->categories),
                    'shifts' => $this->getShiftsData($holiday->shifts),
                    'updated_by' => $this->getUserData($holiday->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('holidays')->with('success', 'Holiday updated successfully.');
    }

    /**
     * Soft delete the specified holiday
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $holiday = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $holidayName = $holiday->name;

            // Get data before deletion for logging
            $holidayData = $this->getHolidayData($holiday);
            $locationsData = $this->getLocationsData($holiday->locations);
            $categoriesData = $this->getCategoriesData($holiday->categories);
            $shiftsData = $this->getShiftsData($holiday->shifts);

            // Soft delete by setting is_deleted to true
            // Don't detach relationships - keep them intact for soft delete
            $holiday->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $holiday->refresh();
            $holiday->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Holiday deleted',
                'event' => 'deleted',
                'subject_type' => get_class($holiday),
                'subject_id' => $holiday->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'holiday' => $holidayData,
                    'locations' => $locationsData,
                    'categories' => $categoriesData,
                    'shifts' => $shiftsData,
                    'created_by' => $this->getUserData($holiday->createdBy),
                    'updated_by' => $this->getUserData($holiday->updatedBy),
                    'deleted_by' => $this->getUserData($holiday->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('holidays')->with('success', "Holiday '{$holidayName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('holidays')->with('error', 'Error deleting holiday: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted holiday
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::withoutGlobalScope('notDeleted')->with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->findOrFail($id);
        $holidayName = $holiday->name;

        // Restore by setting is_deleted to false
        $holiday->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $holiday->refresh();
        $holiday->load(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Holiday restored',
            'event' => 'restored',
            'subject_type' => get_class($holiday),
            'subject_id' => $holiday->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'holiday' => $this->getHolidayData($holiday),
                'locations' => $this->getLocationsData($holiday->locations),
                'categories' => $this->getCategoriesData($holiday->categories),
                'shifts' => $this->getShiftsData($holiday->shifts),
                'created_by' => $this->getUserData($holiday->createdBy),
                'updated_by' => $this->getUserData($holiday->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('holidays')->with('success', "Holiday '{$holidayName}' has been restored successfully.");
    }

    /**
     * Check if holiday can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $holiday = Holiday::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have holiday_id column dynamically (SQL Server compatible)
            // Try multiple approaches to ensure we find all tables
            $tablesWithHolidayId = [];
            
            try {
                // Method 1: Using INFORMATION_SCHEMA (SQL Server compatible)
                $tablesWithHolidayId = DB::select("
                    SELECT TABLE_NAME
                    FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE COLUMN_NAME = 'holiday_id'
                    AND TABLE_SCHEMA = SCHEMA_NAME()
                ");
            } catch (\Exception $e) {
                // If that fails, try alternative query
                try {
                    $tablesWithHolidayId = DB::select("
                        SELECT TABLE_NAME
                        FROM INFORMATION_SCHEMA.COLUMNS
                        WHERE COLUMN_NAME = 'holiday_id'
                    ");
                } catch (\Exception $e2) {
                    // If both fail, use known pivot tables as fallback
                    $tablesWithHolidayId = [
                        (object)['TABLE_NAME' => 'holiday_locations'],
                        (object)['TABLE_NAME' => 'holiday_categories'],
                        (object)['TABLE_NAME' => 'holiday_shifts']
                    ];
                }
            }

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for holiday_id references
            // Exclude pivot tables (holiday_locations, holiday_categories, holiday_shifts) 
            // as they are direct relationships and will be deleted during permanent delete
            $pivotTables = ['holiday_locations', 'holiday_categories', 'holiday_shifts'];
            
            // Log found tables for debugging
            $foundTables = [];
            foreach ($tablesWithHolidayId as $table) {
                $foundTables[] = $table->TABLE_NAME;
            }
            Log::info("Dependency check for holiday {$id}: Found tables with holiday_id: " . implode(', ', $foundTables));
            
            foreach ($tablesWithHolidayId as $table) {
                try {
                    $tableName = $table->TABLE_NAME;
                    
                    // Skip pivot tables - they are direct relationships, not dependencies
                    if (in_array($tableName, $pivotTables)) {
                        Log::info("Skipping pivot table: {$tableName}");
                        continue;
                    }
                    
                    // Check if table exists and has records with this holiday_id
                    $count = DB::table($tableName)->where('holiday_id', $id)->count();
                    Log::info("Checking table {$tableName} for holiday_id {$id}: Found {$count} records");
                    
                    if ($count > 0) {
                        $dependencies[$tableName] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    // Log the error but continue checking other tables
                    Log::warning("Error checking table {$tableName} for holiday_id {$id}: " . $e->getMessage());
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                $dependencyList = [];
                foreach ($dependencies as $table => $count) {
                    $dependencyList[] = "{$table} ({$count} records)";
                }
                $dependencyMessage = implode(', ', $dependencyList);
                
                Log::warning("Dependency check for holiday {$id}: Dependencies found in: {$dependencyMessage}");

                return response()->json([
                    'canDelete' => false,
                    'message' => "This holiday is being used in {$totalDependencies} related record(s) in: {$dependencyMessage} and cannot be permanently deleted."
                ]);
            }
            
            Log::info("Dependency check for holiday {$id}: No dependencies found, can be permanently deleted");

            return response()->json([
                'canDelete' => true,
                'message' => 'Holiday can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a holiday
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $holiday = Holiday::withoutGlobalScope('notDeleted')->findOrFail($id);
            $holidayName = $holiday->name;

            // Get all tables that have holiday_id column dynamically (SQL Server compatible)
            // Try multiple approaches to ensure we find all tables
            $tablesWithHolidayId = [];
            
            try {
                // Method 1: Using INFORMATION_SCHEMA (SQL Server compatible)
                $tablesWithHolidayId = DB::select("
                    SELECT TABLE_NAME
                    FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE COLUMN_NAME = 'holiday_id'
                    AND TABLE_SCHEMA = SCHEMA_NAME()
                ");
            } catch (\Exception $e) {
                // If that fails, try alternative query
                try {
                    $tablesWithHolidayId = DB::select("
                        SELECT TABLE_NAME
                        FROM INFORMATION_SCHEMA.COLUMNS
                        WHERE COLUMN_NAME = 'holiday_id'
                    ");
                } catch (\Exception $e2) {
                    // If both fail, use known pivot tables as fallback
                    $tablesWithHolidayId = [
                        (object)['TABLE_NAME' => 'holiday_locations'],
                        (object)['TABLE_NAME' => 'holiday_categories'],
                        (object)['TABLE_NAME' => 'holiday_shifts']
                    ];
                }
            }

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            // Exclude pivot tables (holiday_locations, holiday_categories, holiday_shifts) 
            // as they are direct relationships and will be deleted during permanent delete
            $pivotTables = ['holiday_locations', 'holiday_categories', 'holiday_shifts'];
            
            // Log found tables for debugging
            $foundTables = [];
            foreach ($tablesWithHolidayId as $table) {
                $foundTables[] = $table->TABLE_NAME;
            }
            Log::info("Permanent delete check for holiday {$id} ({$holidayName}): Found tables with holiday_id: " . implode(', ', $foundTables));
            
            foreach ($tablesWithHolidayId as $table) {
                try {
                    $tableName = $table->TABLE_NAME;
                    
                    // Skip pivot tables - they are direct relationships, not dependencies
                    if (in_array($tableName, $pivotTables)) {
                        Log::info("Skipping pivot table: {$tableName}");
                        continue;
                    }
                    
                    // Check if table exists and has records with this holiday_id
                    $count = DB::table($tableName)->where('holiday_id', $id)->count();
                    Log::info("Checking table {$tableName} for holiday_id {$id}: Found {$count} records");
                    
                    if ($count > 0) {
                        $dependencies[$tableName] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    // Log the error but continue checking other tables
                    Log::warning("Error checking table {$tableName} for holiday_id {$id}: " . $e->getMessage());
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                $dependencyList = [];
                foreach ($dependencies as $table => $count) {
                    $dependencyList[] = "{$table} ({$count} records)";
                }
                $dependencyMessage = implode(', ', $dependencyList);
                
                Log::warning("Cannot permanently delete holiday {$id} ({$holidayName}): Dependencies found in: {$dependencyMessage}");

                return redirect()->route('holidays')->with('error', "Cannot permanently delete holiday '{$holidayName}' as it is still being used in: {$dependencyMessage}.");
            }
            
            Log::info("No dependencies found for holiday {$id} ({$holidayName}), proceeding with permanent delete");

            // Delete related records from all tables that have holiday_id (excluding pivot tables)
            foreach ($tablesWithHolidayId as $table) {
                try {
                    // Skip pivot tables - we'll handle them separately
                    if (in_array($table->TABLE_NAME, ['holiday_locations', 'holiday_categories', 'holiday_shifts'])) {
                        continue;
                    }
                    DB::table($table->TABLE_NAME)->where('holiday_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Delete from pivot tables (holiday_locations, holiday_categories, holiday_shifts)
            // Only delete from pivot tables if no other references exist
            try {
                DB::table('holiday_locations')->where('holiday_id', $id)->delete();
            } catch (\Exception $e) {
                // Skip if table doesn't exist
            }

            try {
                DB::table('holiday_categories')->where('holiday_id', $id)->delete();
            } catch (\Exception $e) {
                // Skip if table doesn't exist
            }

            try {
                DB::table('holiday_shifts')->where('holiday_id', $id)->delete();
            } catch (\Exception $e) {
                // Skip if table doesn't exist
            }

            // Permanently delete the holiday
            $holiday->forceDelete();

            return redirect()->route('holidays')->with('success', "Holiday '{$holidayName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('holidays')->with('error', 'Error permanently deleting holiday: ' . $e->getMessage());
        }
    }

    /**
     * Import holidays from Excel/CSV file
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

            // Validate filename - should start with 'holiday_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'holiday_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "holiday_import_" to import holidays. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "holiday_import_".');
            }

            $import = new HolidayImport();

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
                $message = "Successfully imported {$successCount} holiday(ies).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('holidays')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('holidays')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export holidays to Excel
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

            $fileName = 'holidays_' . date('Y-m-d_His') . '.xlsx';
            $export = new HolidayExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('holidays')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export holidays to PDF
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
                $holidays = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $holidays = Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->get();
            }

            $data = [
                'holidays' => $holidays,
                'title' => 'Holidays Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('holidays.pdf', $data);
            $fileName = 'holidays_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('holidays')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            // Get existing locations, categories, and shifts for sample
            $locations = Location::where('status', 1)->limit(3)->get();
            $locationCodes = $locations->pluck('code')->toArray();
            $sampleLocationCodes = !empty($locationCodes) ? implode(', ', $locationCodes) : 'LOC001';

            $categories = Category::where('status', 1)->limit(3)->get();
            $categoryCodes = $categories->pluck('code')->toArray();
            $sampleCategoryCodes = !empty($categoryCodes) ? implode(', ', $categoryCodes) : 'CAT001';

            $shifts = Shift::where('status', 1)->limit(3)->get();
            $shiftCodes = $shifts->pluck('code')->toArray();
            $sampleShiftCodes = !empty($shiftCodes) ? implode(', ', $shiftCodes) : 'SHIFT001';

            // Create a simple sample holiday data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'date', 'status', 'locations', 'categories', 'shifts'],
                ['New Year', '2025-01-01', '1', $sampleLocationCodes, $sampleCategoryCodes, $sampleShiftCodes],
                ['Republic Day', '2025-01-26', 'Active', '', '', ''],
            ];

            $fileName = 'holiday_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('holidays')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get holiday data for logging
     */
    protected function getHolidayData($holiday)
    {
        if (!$holiday) {
            return null;
        }

        return [
            'id' => $holiday->id,
            'name' => $holiday->name,
            'date' => $holiday->date ? $holiday->date->format('Y-m-d') : null,
            'status' => $holiday->status,
            'status_text' => $holiday->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $holiday->is_deleted ?? false,
            'created_at' => $holiday->created_at ? $holiday->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $holiday->updated_at ? $holiday->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }

    /**
     * Get locations data for logging
     */
    protected function getLocationsData($locations)
    {
        if (!$locations || $locations->isEmpty()) {
            return [];
        }

        return $locations->map(function ($location) {
            return [
                'id' => $location->id,
                'name' => $location->name,
                'code' => $location->code,
            ];
        })->toArray();
    }

    /**
     * Get categories data for logging
     */
    protected function getCategoriesData($categories)
    {
        if (!$categories || $categories->isEmpty()) {
            return [];
        }

        return $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'code' => $category->code,
            ];
        })->toArray();
    }

    /**
     * Get shifts data for logging
     */
    protected function getShiftsData($shifts)
    {
        if (!$shifts || $shifts->isEmpty()) {
            return [];
        }

        return $shifts->map(function ($shift) {
            return [
                'id' => $shift->id,
                'name' => $shift->name,
                'code' => $shift->code,
            ];
        })->toArray();
    }
}

