<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\Location;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\CompanyImport;
use App\Exports\CompanyExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CompanyController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the companies index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Company::with(['locations', 'createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $companies = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Company::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('companies.index', compact('companies', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new company
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::where('status', 1)->orderBy('name')->get();
        return view('companies.create', compact('locations'));
    }

    /**
     * Show the form for cloning a company
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $company->name,
            'code' => $company->code . '_copy', // Add _copy to avoid duplicate
            'email' => $company->email,
            'status' => $company->status,
            'location_ids' => $company->locations->pluck('id')->toArray(),
        ]);

        return redirect()->route('companies.create');
    }

    /**
     * Store a newly created company
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:companies,code',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id'
        ]);

        $company = Company::create([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Attach locations if provided
        if ($request->has('location_ids') && !empty($request->location_ids)) {
            $company->locations()->attach($request->location_ids);

            // Also create entries in location_companies table
            $locations = Location::whereIn('id', $request->location_ids)->get();
            foreach ($locations as $location) {
                $location->companies()->attach($company->id);
            }
        }

        // Load relationships for logging
        $company->load(['locations', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Company created',
            'event' => 'created',
            'subject_type' => get_class($company),
            'subject_id' => $company->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'company' => $this->getCompanyData($company),
                'locations' => $this->getLocationsData($company->locations),
                'created_by' => $this->getUserData($company->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('companies')->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified company
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing a company
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locations = Location::where('status', 1)->orderBy('name')->get();

        return view('companies.edit', compact('company', 'locations'));
    }

    /**
     * Update the specified company
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldCompanyData = $this->getCompanyData($company);
        $oldLocationsData = $this->getLocationsData($company->locations);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:companies,code,' . $id,
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id'
        ]);

        $company->update([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Sync locations
        if ($request->has('location_ids')) {
            // Get current location IDs before sync
            $currentLocationIds = $company->locations->pluck('id')->toArray();

            // Sync in location_companies table
            $company->locations()->sync($request->location_ids);

            // Get new location IDs
            $newLocationIds = $request->location_ids;

            // Find locations that were removed
            $removedLocationIds = array_diff($currentLocationIds, $newLocationIds);

            // Remove company from locations that are no longer associated
            if (!empty($removedLocationIds)) {
                $removedLocations = Location::whereIn('id', $removedLocationIds)->get();
                foreach ($removedLocations as $location) {
                    $location->companies()->detach($company->id);
                }
            }

            // Add company to new locations (only if not already associated)
            $newLocations = Location::whereIn('id', $newLocationIds)->get();
            foreach ($newLocations as $location) {
                $location->companies()->syncWithoutDetaching([$company->id]);
            }
        } else {
            // Get locations before detaching
            $locations = $company->locations;

            $company->locations()->detach();

            // Also detach from location_companies table
            foreach ($locations as $location) {
                $location->companies()->detach($company->id);
            }
        }

        // Reload to get new data with relationships
        $company->refresh();
        $company->load(['locations', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Company updated',
            'event' => 'updated',
            'subject_type' => get_class($company),
            'subject_id' => $company->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'company' => $oldCompanyData,
                    'locations' => $oldLocationsData,
                ],
                'new' => [
                    'company' => $this->getCompanyData($company),
                    'locations' => $this->getLocationsData($company->locations),
                    'updated_by' => $this->getUserData($company->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('companies')->with('success', 'Company updated successfully.');
    }

    /**
     * Soft delete the specified company
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $company = Company::with(['locations', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $companyName = $company->name;

            // Get data before deletion for logging
            $companyData = $this->getCompanyData($company);
            $locationsData = $this->getLocationsData($company->locations);

            // Detach from all locations before soft deleting
            $locations = $company->locations;
            foreach ($locations as $location) {
                $location->companies()->detach($company->id);
            }

            // Soft delete by setting is_deleted to true
            $company->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $company->refresh();
            $company->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Company deleted',
                'event' => 'deleted',
                'subject_type' => get_class($company),
                'subject_id' => $company->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'company' => $companyData,
                    'locations' => $locationsData,
                    'created_by' => $this->getUserData($company->createdBy),
                    'updated_by' => $this->getUserData($company->updatedBy),
                    'deleted_by' => $this->getUserData($company->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('companies')->with('success', "Company '{$companyName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('companies')->with('error', 'Error deleting company: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted company
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::withoutGlobalScope('notDeleted')->with(['locations', 'createdBy', 'updatedBy'])->findOrFail($id);
        $companyName = $company->name;

        // Restore by setting is_deleted to false
        $company->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $company->refresh();
        $company->load(['locations', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Company restored',
            'event' => 'restored',
            'subject_type' => get_class($company),
            'subject_id' => $company->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'company' => $this->getCompanyData($company),
                'locations' => $this->getLocationsData($company->locations),
                'created_by' => $this->getUserData($company->createdBy),
                'updated_by' => $this->getUserData($company->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('companies')->with('success', "Company '{$companyName}' has been restored successfully.");
    }

    /**
     * Check if company can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $company = Company::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have company_id column dynamically (SQL Server compatible)
            $tablesWithCompanyId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'company_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for company_id references
            foreach ($tablesWithCompanyId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('company_id', $id)->count();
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
                    'message' => "This company is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Company can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a company
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $company = Company::withoutGlobalScope('notDeleted')->findOrFail($id);
            $companyName = $company->name;

            // Get all tables that have company_id column dynamically (SQL Server compatible)
            $tablesWithCompanyId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'company_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithCompanyId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('company_id', $id)->count();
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

                return redirect()->route('companies')->with('error', "Cannot permanently delete company '{$companyName}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have company_id
            foreach ($tablesWithCompanyId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('company_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the company
            $company->forceDelete();

            return redirect()->route('companies')->with('success', "Company '{$companyName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('companies')->with('error', 'Error permanently deleting company: ' . $e->getMessage());
        }
    }

    /**
     * Import companies from Excel/CSV file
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

            // Validate filename - should start with 'company_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'company_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "company_import_" to import companies. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "company_import_".');
            }

            $import = new CompanyImport();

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
                $message = "Successfully imported {$successCount} company(ies).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('companies')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('companies')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export companies to Excel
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

            $fileName = 'companies_' . date('Y-m-d_His') . '.xlsx';
            $export = new CompanyExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('companies')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export companies to PDF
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
                $companies = Company::with(['locations', 'createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $companies = Company::with(['locations', 'createdBy', 'updatedBy'])->get();
            }

            $data = [
                'companies' => $companies,
                'title' => 'Companies Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('companies.pdf', $data);
            $fileName = 'companies_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('companies')->with('error', 'PDF export failed: ' . $e->getMessage());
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

            // Create a simple sample company data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'code', 'email', 'status', 'locations'],
                ['ABC Corporation', 'COMP001', 'contact@abccorp.com', '1', $sampleLocationCodes],
                ['XYZ Industries', 'COMP002', 'info@xyzind.com', 'Active', ''],
            ];

            $fileName = 'company_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('companies')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get company data for logging
     */
    protected function getCompanyData($company)
    {
        if (!$company) {
            return null;
        }

        return [
            'id' => $company->id,
            'name' => $company->name,
            'code' => $company->code,
            'email' => $company->email,
            'status' => $company->status,
            'status_text' => $company->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $company->is_deleted ?? false,
            'created_at' => $company->created_at ? $company->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $company->updated_at ? $company->updated_at->format('Y-m-d H:i:s') : null,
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
