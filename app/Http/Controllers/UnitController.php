<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Unit;
use App\Models\Location;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\UnitImport;
use App\Exports\UnitExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
// Removed Filament notifications - using session flash messages instead

class UnitController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the units index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Unit::with(['locations', 'createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $units = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Unit::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('units.index', compact('units', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new unit
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        return view('units.create', compact('locations'));
    }

    /**
     * Show the form for cloning a unit
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $unit->name,
            'code' => $unit->code . '_copy', // Add _copy to avoid duplicate
            'email' => $unit->email,
            'status' => $unit->status,
            'location_ids' => $unit->locations->pluck('id')->toArray(),
        ]);

        return redirect()->route('units.create');
    }

    /**
     * Store a newly created unit
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:units,code',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id'
        ]);

        $unit = Unit::create([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Attach locations if provided
        if ($request->has('location_ids') && !empty($request->location_ids)) {
            $unit->locations()->attach($request->location_ids);
        }

        // Load relationships for logging
        $unit->load(['locations', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Unit created',
            'event' => 'created',
            'subject_type' => get_class($unit),
            'subject_id' => $unit->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'unit' => $this->getUnitData($unit),
                'locations' => $this->getLocationsData($unit->locations),
                'created_by' => $this->getUserData($unit->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('units')->with('success', 'Unit created successfully.');
    }

    /**
     * Display the specified unit
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('units.show', compact('unit'));
    }

    /**
     * Show the form for editing a unit
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();

        return view('units.edit', compact('unit', 'locations'));
    }

    /**
     * Update the specified unit
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldUnitData = $this->getUnitData($unit);
        $oldLocationsData = $this->getLocationsData($unit->locations);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:units,code,' . $id,
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id'
        ]);

        $unit->update([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Sync locations
        $unit->locations()->sync($request->has('location_ids') ? $request->location_ids : []);

        // Reload to get new data with relationships
        $unit->refresh();
        $unit->load(['locations', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Unit updated',
            'event' => 'updated',
            'subject_type' => get_class($unit),
            'subject_id' => $unit->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'unit' => $oldUnitData,
                    'locations' => $oldLocationsData,
                ],
                'new' => [
                    'unit' => $this->getUnitData($unit),
                    'locations' => $this->getLocationsData($unit->locations),
                    'updated_by' => $this->getUserData($unit->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('units')->with('success', 'Unit updated successfully.');
    }

    /**
     * Soft delete the specified unit
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $unit = Unit::with(['locations', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $unitName = $unit->name;

            // Get data before deletion for logging
            $unitData = $this->getUnitData($unit);
            $locationsData = $this->getLocationsData($unit->locations);

            // Detach from all locations before soft deleting
            $unit->locations()->detach();

            // Soft delete by setting is_deleted to true
            $unit->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $unit->refresh();
            $unit->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Unit deleted',
                'event' => 'deleted',
                'subject_type' => get_class($unit),
                'subject_id' => $unit->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'unit' => $unitData,
                    'locations' => $locationsData,
                    'created_by' => $this->getUserData($unit->createdBy),
                    'updated_by' => $this->getUserData($unit->updatedBy),
                    'deleted_by' => $this->getUserData($unit->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('units')->with('success', "Unit '{$unitName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('units')->with('error', 'Error deleting unit: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted unit
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::withoutGlobalScope('notDeleted')->with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $unitName = $unit->name;

        // Restore by setting is_deleted to false
        $unit->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $unit->refresh();
        $unit->load(['locations', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Unit restored',
            'event' => 'restored',
            'subject_type' => get_class($unit),
            'subject_id' => $unit->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'unit' => $this->getUnitData($unit),
                'locations' => $this->getLocationsData($unit->locations),
                'created_by' => $this->getUserData($unit->createdBy),
                'updated_by' => $this->getUserData($unit->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('units')->with('success', "Unit '{$unitName}' has been restored successfully.");
    }

    /**
     * Check if unit can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $unit = Unit::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have unit_id column dynamically (SQL Server compatible)
            $tablesWithLocationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'unit_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for unit_id references
            foreach ($tablesWithLocationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('unit_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                $dependencyList = [];
                foreach ($dependencies as $table => $count) {
                    $dependencyList[] = "{$table} ({$count} records)";
                }

                return response()->json([
                    'canDelete' => false,
                    'message' => "This unit is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Unit can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a unit
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $unit = Unit::withoutGlobalScope('notDeleted')->findOrFail($id);
            $unitName = $unit->name;

            // Get all tables that have unit_id column dynamically (SQL Server compatible)
            $tablesWithLocationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'unit_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithLocationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('unit_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                $dependencyList = [];
                foreach ($dependencies as $table => $count) {
                    $dependencyList[] = "{$table} ({$count} records)";
                }

                return redirect()->route('units')->with('error', "Cannot permanently delete unit '{$unitName}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have unit_id
            foreach ($tablesWithLocationId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('unit_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the unit
            $unit->forceDelete();

            return redirect()->route('units')->with('success', "Unit '{$unitName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('units')->with('error', 'Error permanently deleting unit: ' . $e->getMessage());
        }
    }

    /**
     * Import units from Excel/CSV file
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

            // Validate filename - should start with 'unit_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'unit_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "unit_import_" to import units. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "unit_import_".');
            }

            $import = new UnitImport();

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
                $message = "Successfully imported {$successCount} unit(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('units')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('units')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export units to Excel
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

            $fileName = 'units_' . date('Y-m-d_His') . '.xlsx';
            $export = new UnitExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('units')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export units to PDF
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
                $units = Unit::with(['locations', 'createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $units = Unit::with(['locations', 'createdBy', 'updatedBy'])->get();
            }

            $data = [
                'units' => $units,
                'title' => 'Units Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('units.pdf', $data);
            $fileName = 'units_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('units')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            // Get existing locations for sample
            $locations = Location::where('status', 1)->limit(3)->get();
            $locationCodes = $locations->pluck('code')->toArray();
            $sampleLocationCodes = !empty($locationCodes) ? implode(', ', $locationCodes) : 'LOC001';

            // Create a simple sample unit data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'code', 'email', 'status', 'locations'],
                ['Production Unit', 'UNIT001', 'production@example.com', '1', $sampleLocationCodes],
                ['Warehouse Unit', 'UNIT002', 'warehouse@example.com', 'Active', ''],
            ];

            $fileName = 'unit_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('units')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get unit data for logging
     */
    protected function getUnitData($unit)
    {
        if (!$unit) {
            return null;
        }

        return [
            'id' => $unit->id,
            'name' => $unit->name,
            'code' => $unit->code,
            'email' => $unit->email,
            'status' => $unit->status,
            'status_text' => $unit->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $unit->is_deleted ?? false,
            'created_at' => $unit->created_at ? $unit->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $unit->updated_at ? $unit->updated_at->format('Y-m-d H:i:s') : null,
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
                'email' => $location->email,
                'status' => $location->status,
            ];
        })->toArray();
    }
}
