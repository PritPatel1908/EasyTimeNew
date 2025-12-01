<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Location;
use App\Models\Company;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\DepartmentImport;
use App\Exports\DepartmentExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DepartmentController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the departments index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Department::with(['locations', 'companies', 'createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $departments = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Department::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('departments.index', compact('departments', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new department
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();

        return view('departments.create', compact('locations', 'companies'));
    }

    /**
     * Show the form for cloning a department
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $department->name,
            'code' => $department->code . '_copy', // Add _copy to avoid duplicate
            'email' => $department->email,
            'status' => $department->status,
            'location_ids' => $department->locations->pluck('id')->toArray(),
            'company_ids' => $department->companies->pluck('id')->toArray(),
        ]);

        return redirect()->route('departments.create');
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:departments,code',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id'
        ]);

        $department = Department::create([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Attach locations if provided
        if ($request->has('location_ids') && !empty($request->location_ids)) {
            $department->locations()->attach($request->location_ids);
        }

        // Attach companies if provided
        if ($request->has('company_ids') && !empty($request->company_ids)) {
            $department->companies()->attach($request->company_ids);
        }

        // Load relationships for logging
        $department->load(['locations', 'companies', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Department created',
            'event' => 'created',
            'subject_type' => get_class($department),
            'subject_id' => $department->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'department' => $this->getDepartmentData($department),
                'locations' => $this->getLocationsData($department->locations),
                'companies' => $this->getCompaniesData($department->companies),
                'created_by' => $this->getUserData($department->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('departments')->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified department
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing a department
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::where('status', 1)->orderBy('name')->get();

        return view('departments.edit', compact('department', 'locations', 'companies'));
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldDepartmentData = $this->getDepartmentData($department);
        $oldLocationsData = $this->getLocationsData($department->locations);
        $oldCompaniesData = $this->getCompaniesData($department->companies);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:departments,code,' . $id,
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id'
        ]);

        $department->update([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Sync locations
        if ($request->has('location_ids')) {
            $department->locations()->sync($request->location_ids);
        } else {
            $department->locations()->detach();
        }

        // Sync companies
        if ($request->has('company_ids')) {
            $department->companies()->sync($request->company_ids);
        } else {
            $department->companies()->detach();
        }

        // Reload to get new data with relationships
        $department->refresh();
        $department->load(['locations', 'companies', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Department updated',
            'event' => 'updated',
            'subject_type' => get_class($department),
            'subject_id' => $department->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'department' => $oldDepartmentData,
                    'locations' => $oldLocationsData,
                    'companies' => $oldCompaniesData,
                ],
                'new' => [
                    'department' => $this->getDepartmentData($department),
                    'locations' => $this->getLocationsData($department->locations),
                    'companies' => $this->getCompaniesData($department->companies),
                    'updated_by' => $this->getUserData($department->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('departments')->with('success', 'Department updated successfully.');
    }

    /**
     * Soft delete the specified department
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $department = Department::with(['locations', 'companies', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $departmentName = $department->name;

            // Get data before deletion for logging
            $departmentData = $this->getDepartmentData($department);
            $locationsData = $this->getLocationsData($department->locations);
            $companiesData = $this->getCompaniesData($department->companies);

            // Soft delete by setting is_deleted to true
            $department->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $department->refresh();
            $department->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Department deleted',
                'event' => 'deleted',
                'subject_type' => get_class($department),
                'subject_id' => $department->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'department' => $departmentData,
                    'locations' => $locationsData,
                    'companies' => $companiesData,
                    'created_by' => $this->getUserData($department->createdBy),
                    'updated_by' => $this->getUserData($department->updatedBy),
                    'deleted_by' => $this->getUserData($department->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('departments')->with('success', "Department '{$departmentName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('departments')->with('error', 'Error deleting department: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted department
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::withoutGlobalScope('notDeleted')->with(['locations', 'companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $departmentName = $department->name;

        // Restore by setting is_deleted to false
        $department->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $department->refresh();
        $department->load(['locations', 'companies', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Department restored',
            'event' => 'restored',
            'subject_type' => get_class($department),
            'subject_id' => $department->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'department' => $this->getDepartmentData($department),
                'locations' => $this->getLocationsData($department->locations),
                'companies' => $this->getCompaniesData($department->companies),
                'created_by' => $this->getUserData($department->createdBy),
                'updated_by' => $this->getUserData($department->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('departments')->with('success', "Department '{$departmentName}' has been restored successfully.");
    }

    /**
     * Check if department can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $department = Department::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have department_id column dynamically (SQL Server compatible)
            $tablesWithDepartmentId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'department_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for department_id references
            foreach ($tablesWithDepartmentId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('department_id', $id)->count();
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
                    'message' => "This department is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Department can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a department
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $department = Department::withoutGlobalScope('notDeleted')->findOrFail($id);
            $departmentName = $department->name;

            // Get all tables that have department_id column dynamically (SQL Server compatible)
            $tablesWithDepartmentId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'department_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithDepartmentId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('department_id', $id)->count();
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

                return redirect()->route('departments')->with('error', "Cannot permanently delete department '{$departmentName}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have department_id
            foreach ($tablesWithDepartmentId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('department_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the department
            $department->forceDelete();

            return redirect()->route('departments')->with('success', "Department '{$departmentName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('departments')->with('error', 'Error permanently deleting department: ' . $e->getMessage());
        }
    }

    /**
     * Import departments from Excel/CSV file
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

            // Validate filename - should start with 'department_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'department_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "department_import_" to import departments. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "department_import_".');
            }

            $import = new DepartmentImport();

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
                $message = "Successfully imported {$successCount} department(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('departments')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('departments')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export departments to Excel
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

            $fileName = 'departments_' . date('Y-m-d_His') . '.xlsx';
            $export = new DepartmentExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('departments')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export departments to PDF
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
                $departments = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $departments = Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->get();
            }

            $data = [
                'departments' => $departments,
                'title' => 'Departments Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('departments.pdf', $data);
            $fileName = 'departments_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('departments')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            // Get existing locations and companies for sample
            $locations = Location::where('status', 1)->limit(3)->get();
            $companies = Company::where('status', 1)->limit(3)->get();

            $locationCodes = $locations->pluck('code')->toArray();
            $companyCodes = $companies->pluck('code')->toArray();

            $sampleLocationCodes = !empty($locationCodes) ? implode(', ', $locationCodes) : 'LOC001';
            $sampleCompanyCodes = !empty($companyCodes) ? implode(', ', $companyCodes) : 'COMP001';

            // Create a simple sample department data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'code', 'email', 'status', 'locations', 'companies'],
                ['Human Resources', 'DEPT001', 'hr@company.com', '1', $sampleLocationCodes, $sampleCompanyCodes],
                ['Information Technology', 'DEPT002', 'it@company.com', 'Active', '', ''],
            ];

            $fileName = 'department_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('departments')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get department data for logging
     */
    protected function getDepartmentData($department)
    {
        if (!$department) {
            return null;
        }

        return [
            'id' => $department->id,
            'name' => $department->name,
            'code' => $department->code,
            'email' => $department->email,
            'status' => $department->status,
            'status_text' => $department->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $department->is_deleted ?? false,
            'created_at' => $department->created_at ? $department->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $department->updated_at ? $department->updated_at->format('Y-m-d H:i:s') : null,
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

    /**
     * Get companies data for logging
     */
    protected function getCompaniesData($companies)
    {
        if (!$companies || $companies->isEmpty()) {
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
}
