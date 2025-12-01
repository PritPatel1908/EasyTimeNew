<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SubDepartment;
use App\Models\Department;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\SubDepartmentImport;
use App\Exports\SubDepartmentExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SubDepartmentController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the sub-departments index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = SubDepartment::with(['createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $subDepartments = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = SubDepartment::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('sub_departments.index', compact('subDepartments', 'defaultStartDate', 'defaultEndDate'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $departments = Department::where('status', 1)->orderBy('name')->get();
        return view('sub_departments.create', compact('departments'));
    }

    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::findOrFail($id);
        $departments = Department::where('status', 1)->orderBy('name')->get();

        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $sd->name,
            'code' => $sd->code . '_copy',
            'email' => $sd->email,
            'status' => $sd->status,
            'department_id' => is_array($sd->department_id) && !empty($sd->department_id) ? $sd->department_id[0] : null,
        ]);

        return redirect()->route('sub-departments.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:sub_departments,code',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'department_id' => 'required|exists:departments,id'
        ]);

        $sd = SubDepartment::create([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'department_id' => $request->department_id ? [$request->department_id] : null,
            'created_by' => Auth::id(),
        ]);

        // Load relationships for logging
        $sd->load(['department', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Sub Department created',
            'event' => 'created',
            'subject_type' => get_class($sd),
            'subject_id' => $sd->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'sub_department' => $this->getSubDepartmentData($sd),
                'department' => $this->getDepartmentData($sd->department),
                'created_by' => $this->getUserData($sd->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('sub-departments')->with('success', 'Sub-department created successfully.');
    }

    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::with(['createdBy', 'updatedBy'])->findOrFail($id);
        return view('sub_departments.show', compact('sd'));
    }

    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::findOrFail($id);
        $departments = Department::where('status', 1)->orderBy('name')->get();
        return view('sub_departments.edit', compact('sd', 'departments'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::with(['department', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldSubDepartmentData = $this->getSubDepartmentData($sd);
        $oldDepartmentData = $this->getDepartmentData($sd->department);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:sub_departments,code,' . $id,
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'department_id' => 'required|exists:departments,id'
        ]);

        $sd->update([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'department_id' => $request->department_id ? [$request->department_id] : null,
            'updated_by' => Auth::id(),
        ]);

        // Reload to get new data with relationships
        $sd->refresh();
        $sd->load(['department', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Sub Department updated',
            'event' => 'updated',
            'subject_type' => get_class($sd),
            'subject_id' => $sd->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'sub_department' => $oldSubDepartmentData,
                    'department' => $oldDepartmentData,
                ],
                'new' => [
                    'sub_department' => $this->getSubDepartmentData($sd),
                    'department' => $this->getDepartmentData($sd->department),
                    'updated_by' => $this->getUserData($sd->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('sub-departments')->with('success', 'Sub-department updated successfully.');
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $sd = SubDepartment::with(['department', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $name = $sd->name;

            // Get data before deletion for logging
            $subDepartmentData = $this->getSubDepartmentData($sd);
            $departmentData = $this->getDepartmentData($sd->department);

            // Soft delete by setting is_deleted to true
            $sd->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $sd->refresh();
            $sd->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Sub Department deleted',
                'event' => 'deleted',
                'subject_type' => get_class($sd),
                'subject_id' => $sd->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'sub_department' => $subDepartmentData,
                    'department' => $departmentData,
                    'created_by' => $this->getUserData($sd->createdBy),
                    'updated_by' => $this->getUserData($sd->updatedBy),
                    'deleted_by' => $this->getUserData($sd->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('sub-departments')->with('success', "Sub-department '{$name}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('sub-departments')->with('error', 'Error deleting sub-department: ' . $e->getMessage());
        }
    }

    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::withoutGlobalScope('notDeleted')->with(['department', 'createdBy', 'updatedBy'])->findOrFail($id);
        $name = $sd->name;

        // Restore by setting is_deleted to false
        $sd->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $sd->refresh();
        $sd->load(['department', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Sub Department restored',
            'event' => 'restored',
            'subject_type' => get_class($sd),
            'subject_id' => $sd->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'sub_department' => $this->getSubDepartmentData($sd),
                'department' => $this->getDepartmentData($sd->department),
                'created_by' => $this->getUserData($sd->createdBy),
                'updated_by' => $this->getUserData($sd->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('sub-departments')->with('success', "Sub-department '{$name}' has been restored successfully.");
    }

    public function toggleStatus($id)
    {
        if (!Auth::check()) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            return redirect('/logout');
        }

        try {
            $sd = SubDepartment::findOrFail($id);

            // Check if already deleted
            if ($sd->is_deleted) {
                if (request()->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Cannot change status of deleted sub-department'], 400);
                }
                return redirect()->route('sub-departments')->with('error', 'Cannot change status of deleted sub-department.');
            }

            // Toggle status
            $newStatus = $sd->status == 1 ? 0 : 1;
            $sd->update([
                'status' => $newStatus,
                'updated_by' => Auth::id()
            ]);

            $statusText = $newStatus == 1 ? 'Active' : 'Inactive';

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Sub-department status changed to {$statusText} successfully.",
                    'status' => $newStatus,
                    'status_text' => $statusText
                ]);
            }

            return redirect()->route('sub-departments')->with('success', "Sub-department status changed to {$statusText} successfully.");
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Error changing status: ' . $e->getMessage()], 500);
            }
            return redirect()->route('sub-departments')->with('error', 'Error changing status: ' . $e->getMessage());
        }
    }

    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $sd = SubDepartment::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have sub_department_id column dynamically (SQL Server compatible)
            $tablesWithSubDepartmentId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'sub_department_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for sub_department_id references
            foreach ($tablesWithSubDepartmentId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('sub_department_id', $id)->count();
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
                    'message' => "This sub-department is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Sub-department can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $sd = SubDepartment::withoutGlobalScope('notDeleted')->findOrFail($id);
            $name = $sd->name;

            // Get all tables that have sub_department_id column dynamically (SQL Server compatible)
            $tablesWithSubDepartmentId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'sub_department_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithSubDepartmentId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('sub_department_id', $id)->count();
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

                return redirect()->route('sub-departments')->with('error', "Cannot permanently delete sub-department '{$name}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have sub_department_id
            foreach ($tablesWithSubDepartmentId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('sub_department_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the sub-department
            $sd->forceDelete();

            return redirect()->route('sub-departments')->with('success', "Sub-department '{$name}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('sub-departments')->with('error', 'Error permanently deleting sub-department: ' . $e->getMessage());
        }
    }

    // Import/Export/Sample
    public function import(Request $request)
    {
        if (!Auth::check()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            return redirect('/logout');
        }

        try {
            $request->validate(['file' => 'required|mimes:xlsx,xls,csv|max:2048']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage(), 'errors' => $e->errors()], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        try {
            $file = $request->file('file');
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'sub_department_import_')) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Invalid file name. File name must start with "sub_department_import_" to import sub-departments.'], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "sub_department_import_".');
            }

            $import = new SubDepartmentImport();
            Excel::import($import, $file);

            $successCount = $import->getSuccessCount();
            $errors = $import->getErrors();
            $message = count($errors) > 0 ? "Import completed with {$successCount} successful import(s) and " . count($errors) . " error(s)." : "Successfully imported {$successCount} sub-department(s).";

            if ($request->ajax()) {
                return response()->json(['success' => $successCount > 0, 'message' => $message, 'count' => $successCount, 'errors' => $errors]);
            }
            return redirect()->route('sub-departments')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Import failed: ' . $e->getMessage()], 500);
            }
            return redirect()->route('sub-departments')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }
        try {
            $selectedIds = $request->get('selected_ids');
            if ($selectedIds) {
                $selectedIds = array_filter(explode(',', $selectedIds));
            }
            $fileName = 'sub_departments_' . date('Y-m-d_His') . '.xlsx';
            return Excel::download(new SubDepartmentExport($selectedIds), $fileName);
        } catch (\Exception $e) {
            return redirect()->route('sub-departments')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }
        try {
            $selectedIds = $request->get('selected_ids');
            if ($selectedIds) {
                $selectedIds = array_filter(explode(',', $selectedIds));
                $subDepartments = SubDepartment::with(['createdBy', 'updatedBy'])->whereIn('id', $selectedIds)->get();
            } else {
                $subDepartments = SubDepartment::with(['createdBy', 'updatedBy'])->get();
            }
            $data = ['subDepartments' => $subDepartments, 'title' => 'Sub-Departments Report', 'date' => date('Y-m-d H:i:s')];
            $pdf = Pdf::loadView('sub_departments.pdf', $data);
            return $pdf->download('sub_departments_' . date('Y-m-d_His') . '.pdf');
        } catch (\Exception $e) {
            return redirect()->route('sub-departments')->with('error', 'PDF export failed: ' . $e->getMessage());
        }
    }

    public function downloadSample()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }
        try {
            $sampleData = [
                ['name', 'code', 'email', 'status', 'departments'],
                ['Back Office', 'SUBD001', 'backoffice@company.com', '1', 'DEPT001, DEPT002'],
                ['Support', 'SUBD002', 'support@company.com', 'Active', 'DEPT001'],
            ];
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
            return Excel::download($export, 'sub_department_import_sample_' . date('Y-m-d_His') . '.xlsx');
        } catch (\Exception $e) {
            return redirect()->route('sub-departments')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get sub department data for logging
     */
    protected function getSubDepartmentData($subDepartment)
    {
        if (!$subDepartment) {
            return null;
        }

        return [
            'id' => $subDepartment->id,
            'name' => $subDepartment->name,
            'code' => $subDepartment->code,
            'email' => $subDepartment->email,
            'status' => $subDepartment->status,
            'status_text' => $subDepartment->status == 1 ? 'Active' : 'Inactive',
            'department_id' => $subDepartment->department_id,
            'is_deleted' => $subDepartment->is_deleted ?? false,
            'created_at' => $subDepartment->created_at ? $subDepartment->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $subDepartment->updated_at ? $subDepartment->updated_at->format('Y-m-d H:i:s') : null,
        ];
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
        ];
    }
}
