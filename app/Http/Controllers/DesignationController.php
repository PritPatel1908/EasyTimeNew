<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Designation;
use App\Models\Location;
use App\Models\Company;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\DesignationImport;
use App\Exports\DesignationExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DesignationController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the designations index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Designation::with(['createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $designations = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Designation::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('designations.index', compact('designations', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new designation
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();

        return view('designations.create', compact('locations', 'companies', 'categories'));
    }

    /**
     * Show the form for cloning a designation
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::with(['createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::with('locations')->where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $designation->name,
            'code' => $designation->code . '_copy', // Add _copy to avoid duplicate
            'status' => $designation->status,
            'location_ids' => is_array($designation->location_id) ? $designation->location_id : [],
            'company_ids' => is_array($designation->company_id) ? $designation->company_id : [],
            'category_ids' => is_array($designation->category_id) ? $designation->category_id : [],
        ]);

        return redirect()->route('designations.create');
    }

    /**
     * Store a newly created designation
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:designations,code',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        // Process location_ids
        $locationIds = $request->input('location_ids', []);
        $locationIds = is_array($locationIds) && !empty($locationIds) ? array_map('intval', array_filter($locationIds)) : null;
        
        // Process company_ids
        $companyIds = $request->input('company_ids', []);
        $companyIds = is_array($companyIds) && !empty($companyIds) ? array_map('intval', array_filter($companyIds)) : null;
        
        // Process category_ids
        $categoryIds = $request->input('category_ids', []);
        $categoryIds = is_array($categoryIds) && !empty($categoryIds) ? array_map('intval', array_filter($categoryIds)) : null;

        $designation = Designation::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
            'category_id' => $categoryIds,
            'created_by' => Auth::id(),
        ]);

        // Load relationships for logging
        $designation->load(['createdBy']);
        $locations = $designation->location_id ? Location::whereIn('id', $designation->location_id)->get() : collect();
        $companies = $designation->company_id ? Company::whereIn('id', $designation->company_id)->get() : collect();
        $categories = $designation->category_id ? Category::whereIn('id', $designation->category_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Designation created',
            'event' => 'created',
            'subject_type' => get_class($designation),
            'subject_id' => $designation->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'designation' => $this->getDesignationData($designation),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'categories' => $this->getCategoriesData($categories),
                'created_by' => $this->getUserData($designation->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('designations')->with('success', 'Designation created successfully.');
    }

    /**
     * Display the specified designation
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::with(['createdBy', 'updatedBy'])->findOrFail($id);
        return view('designations.show', compact('designation'));
    }

    /**
     * Show the form for editing a designation
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::with(['createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();
        $companies = Company::where('status', 1)->orderBy('name')->get();
        $categories = Category::where('status', 1)->orderBy('name')->get();

        return view('designations.edit', compact('designation', 'locations', 'companies', 'categories'));
    }

    /**
     * Update the specified designation
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::with(['createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldLocations = $designation->location_id ? Location::whereIn('id', $designation->location_id)->get() : collect();
        $oldCompanies = $designation->company_id ? Company::whereIn('id', $designation->company_id)->get() : collect();
        $oldCategories = $designation->category_id ? Category::whereIn('id', $designation->category_id)->get() : collect();
        $oldDesignationData = $this->getDesignationData($designation);
        $oldLocationsData = $this->getLocationsData($oldLocations);
        $oldCompaniesData = $this->getCompaniesData($oldCompanies);
        $oldCategoriesData = $this->getCategoriesData($oldCategories);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:designations,code,' . $id,
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        // Process location_ids
        $locationIds = $request->input('location_ids', []);
        $locationIds = is_array($locationIds) && !empty($locationIds) ? array_map('intval', array_filter($locationIds)) : null;
        
        // Process company_ids
        $companyIds = $request->input('company_ids', []);
        $companyIds = is_array($companyIds) && !empty($companyIds) ? array_map('intval', array_filter($companyIds)) : null;
        
        // Process category_ids
        $categoryIds = $request->input('category_ids', []);
        $categoryIds = is_array($categoryIds) && !empty($categoryIds) ? array_map('intval', array_filter($categoryIds)) : null;

        $designation->update([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
            'category_id' => $categoryIds,
            'updated_by' => Auth::id(),
        ]);

        // Reload to get new data with relationships
        $designation->refresh();
        $designation->load(['createdBy', 'updatedBy']);
        $newLocations = $designation->location_id ? Location::whereIn('id', $designation->location_id)->get() : collect();
        $newCompanies = $designation->company_id ? Company::whereIn('id', $designation->company_id)->get() : collect();
        $newCategories = $designation->category_id ? Category::whereIn('id', $designation->category_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Designation updated',
            'event' => 'updated',
            'subject_type' => get_class($designation),
            'subject_id' => $designation->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'designation' => $oldDesignationData,
                    'locations' => $oldLocationsData,
                    'companies' => $oldCompaniesData,
                    'categories' => $oldCategoriesData,
                ],
                'new' => [
                    'designation' => $this->getDesignationData($designation),
                    'locations' => $this->getLocationsData($newLocations),
                    'companies' => $this->getCompaniesData($newCompanies),
                    'categories' => $this->getCategoriesData($newCategories),
                    'updated_by' => $this->getUserData($designation->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('designations')->with('success', 'Designation updated successfully.');
    }

    /**
     * Soft delete the specified designation
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $designation = Designation::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $designationName = $designation->name;

            // Get data before deletion for logging
            $locations = $designation->location_id ? Location::whereIn('id', $designation->location_id)->get() : collect();
            $companies = $designation->company_id ? Company::whereIn('id', $designation->company_id)->get() : collect();
            $categories = $designation->category_id ? Category::whereIn('id', $designation->category_id)->get() : collect();
            $designationData = $this->getDesignationData($designation);
            $locationsData = $this->getLocationsData($locations);
            $companiesData = $this->getCompaniesData($companies);
            $categoriesData = $this->getCategoriesData($categories);

            // Soft delete by setting is_deleted to true
            $designation->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $designation->refresh();
            $designation->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Designation deleted',
                'event' => 'deleted',
                'subject_type' => get_class($designation),
                'subject_id' => $designation->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'designation' => $designationData,
                    'locations' => $locationsData,
                    'companies' => $companiesData,
                    'categories' => $categoriesData,
                    'created_by' => $this->getUserData($designation->createdBy),
                    'updated_by' => $this->getUserData($designation->updatedBy),
                    'deleted_by' => $this->getUserData($designation->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('designations')->with('success', "Designation '{$designationName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('designations')->with('error', 'Error deleting designation: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted designation
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::withoutGlobalScope('notDeleted')->with(['createdBy', 'updatedBy'])->findOrFail($id);
        $designationName = $designation->name;

        // Restore by setting is_deleted to false
        $designation->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $designation->refresh();
        $designation->load(['createdBy', 'updatedBy']);
        $locations = $designation->location_id ? Location::whereIn('id', $designation->location_id)->get() : collect();
        $companies = $designation->company_id ? Company::whereIn('id', $designation->company_id)->get() : collect();
        $categories = $designation->category_id ? Category::whereIn('id', $designation->category_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Designation restored',
            'event' => 'restored',
            'subject_type' => get_class($designation),
            'subject_id' => $designation->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'designation' => $this->getDesignationData($designation),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'categories' => $this->getCategoriesData($categories),
                'created_by' => $this->getUserData($designation->createdBy),
                'updated_by' => $this->getUserData($designation->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('designations')->with('success', "Designation '{$designationName}' has been restored successfully.");
    }

    /**
     * Check if designation can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $designation = Designation::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have designation_id column dynamically (SQL Server compatible)
            $tablesWithDesignationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'designation_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for designation_id references
            foreach ($tablesWithDesignationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('designation_id', $id)->count();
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
                    'message' => "This designation is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Designation can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a designation
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $designation = Designation::withoutGlobalScope('notDeleted')->findOrFail($id);
            $designationName = $designation->name;

            // Get all tables that have designation_id column dynamically (SQL Server compatible)
            $tablesWithDesignationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'designation_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithDesignationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('designation_id', $id)->count();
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

                return redirect()->route('designations')->with('error', "Cannot permanently delete designation '{$designationName}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have designation_id
            foreach ($tablesWithDesignationId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('designation_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the designation
            $designation->forceDelete();

            return redirect()->route('designations')->with('success', "Designation '{$designationName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('designations')->with('error', 'Error permanently deleting designation: ' . $e->getMessage());
        }
    }

    /**
     * Import designations from Excel/CSV file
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

            // Validate filename - should start with 'designation_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'designation_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "designation_import_" to import designations. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "designation_import_".');
            }

            $import = new DesignationImport();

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
                $message = "Successfully imported {$successCount} designation(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('designations')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('designations')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export designations to Excel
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

            $fileName = 'designations_' . date('Y-m-d_His') . '.xlsx';
            $export = new DesignationExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('designations')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export designations to PDF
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
                $designations = Designation::with(['createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $designations = Designation::with(['createdBy', 'updatedBy'])->get();
            }

            $data = [
                'designations' => $designations,
                'title' => 'Designations Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('designations.pdf', $data);
            $fileName = 'designations_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('designations')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            // Get existing locations, companies, and categories for sample
            $locations = Location::where('status', 1)->limit(3)->get();
            $companies = Company::where('status', 1)->limit(3)->get();
            $categories = Category::where('status', 1)->limit(3)->get();

            $locationCodes = $locations->pluck('code')->toArray();
            $companyCodes = $companies->pluck('code')->toArray();
            $categoryCodes = $categories->pluck('code')->toArray();

            $sampleLocationCodes = !empty($locationCodes) ? implode(', ', $locationCodes) : 'LOC001';
            $sampleCompanyCodes = !empty($companyCodes) ? implode(', ', $companyCodes) : 'COMP001';
            $sampleCategoryCodes = !empty($categoryCodes) ? implode(', ', $categoryCodes) : 'CAT001';

            // Create a simple sample designation data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'code', 'status', 'locations', 'companies', 'categories'],
                ['Manager', 'DESG001', '1', $sampleLocationCodes, $sampleCompanyCodes, $sampleCategoryCodes],
                ['Developer', 'DESG002', 'Active', '', '', ''],
            ];

            $fileName = 'designation_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('designations')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get designation data for logging
     */
    protected function getDesignationData($designation)
    {
        if (!$designation) {
            return null;
        }

        return [
            'id' => $designation->id,
            'name' => $designation->name,
            'code' => $designation->code,
            'status' => $designation->status,
            'status_text' => $designation->status == 1 ? 'Active' : 'Inactive',
            'location_id' => $designation->location_id,
            'company_id' => $designation->company_id,
            'category_id' => $designation->category_id,
            'is_deleted' => $designation->is_deleted ?? false,
            'created_at' => $designation->created_at ? $designation->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $designation->updated_at ? $designation->updated_at->format('Y-m-d H:i:s') : null,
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
                'email' => $category->email,
                'status' => $category->status,
            ];
        })->toArray();
    }
}

