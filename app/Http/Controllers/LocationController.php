<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Location;
use App\Models\Company;
use App\Models\ActivityLog;
use App\Imports\LocationImport;
use App\Exports\LocationExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
// Removed Filament notifications - using session flash messages instead

class LocationController extends Controller
{
    /**
     * Show the locations index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Location::with(['companies', 'createdBy', 'updatedBy']);

        // Only include deleted records if specifically requested
        if ($request->has('include_deleted') && $request->include_deleted == 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $locations = $query->orderBy('created_at', 'desc')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Location::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? \Carbon\Carbon::parse($minCreatedDate) : \Carbon\Carbon::now();
        $defaultEndDate = \Carbon\Carbon::now();

        return view('locations.index', compact('locations', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new location
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $companies = Company::where('status', 1)->orderBy('name')->get();
        return view('locations.create', compact('companies'));
    }

    /**
     * Show the form for cloning a location
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::with(['companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $companies = Company::where('status', 1)->orderBy('name')->get();

        // Store cloned data in session to pre-fill the form
        $request = request();
        $request->session()->flash('cloned_data', [
            'name' => $location->name,
            'code' => $location->code . '_copy', // Add _copy to avoid duplicate
            'email' => $location->email,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'status' => $location->status,
            'company_ids' => $location->companies->pluck('id')->toArray(),
        ]);

        return redirect()->route('locations.create');
    }

    /**
     * Store a newly created location
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:locations,code',
            'email' => 'nullable|email|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:0,1',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id'
        ]);

        $location = Location::create([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        // Attach companies if provided
        if ($request->has('company_ids') && !empty($request->company_ids)) {
            $location->companies()->attach($request->company_ids);

            // Also create entries in company_locations table
            $companies = Company::whereIn('id', $request->company_ids)->get();
            foreach ($companies as $company) {
                $company->locations()->attach($location->id);
            }
        }

        // Load relationships for logging
        $location->load(['companies', 'createdBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Location created',
            'event' => 'created',
            'subject_type' => get_class($location),
            'subject_id' => $location->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'location' => $this->getLocationData($location),
                'companies' => $this->getCompaniesData($location->companies),
                'created_by' => $this->getUserData($location->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('locations')->with('success', 'Location created successfully.');
    }

    /**
     * Display the specified location
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::with(['companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        return view('locations.show', compact('location'));
    }

    /**
     * Show the form for editing a location
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::with(['companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $companies = Company::where('status', 1)->orderBy('name')->get();

        return view('locations.edit', compact('location', 'companies'));
    }

    /**
     * Update the specified location
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::with(['companies', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldLocationData = $this->getLocationData($location);
        $oldCompaniesData = $this->getCompaniesData($location->companies);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:locations,code,' . $id,
            'email' => 'nullable|email|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:0,1',
            'company_ids' => 'nullable|array',
            'company_ids.*' => 'exists:companies,id'
        ]);

        $location->update([
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // Sync companies
        if ($request->has('company_ids')) {
            // Get current company IDs before sync
            $currentCompanyIds = $location->companies->pluck('id')->toArray();

            // Sync in location_companies table
            $location->companies()->sync($request->company_ids);

            // Get new company IDs
            $newCompanyIds = $request->company_ids;

            // Find companies that were removed
            $removedCompanyIds = array_diff($currentCompanyIds, $newCompanyIds);

            // Remove location from companies that are no longer associated
            if (!empty($removedCompanyIds)) {
                $removedCompanies = Company::whereIn('id', $removedCompanyIds)->get();
                foreach ($removedCompanies as $company) {
                    $company->locations()->detach($location->id);
                }
            }

            // Add location to new companies (only if not already associated)
            $newCompanies = Company::whereIn('id', $newCompanyIds)->get();
            foreach ($newCompanies as $company) {
                $company->locations()->syncWithoutDetaching([$location->id]);
            }
        } else {
            // Get companies before detaching
            $companies = $location->companies;

            $location->companies()->detach();

            // Also detach from company_locations table
            foreach ($companies as $company) {
                $company->locations()->detach($location->id);
            }
        }

        // Reload to get new data with relationships
        $location->refresh();
        $location->load(['companies', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Location updated',
            'event' => 'updated',
            'subject_type' => get_class($location),
            'subject_id' => $location->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'location' => $oldLocationData,
                    'companies' => $oldCompaniesData,
                ],
                'new' => [
                    'location' => $this->getLocationData($location),
                    'companies' => $this->getCompaniesData($location->companies),
                    'updated_by' => $this->getUserData($location->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('locations')->with('success', 'Location updated successfully.');
    }

    /**
     * Soft delete the specified location
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $location = Location::with(['companies', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $locationName = $location->name;

            // Get data before deletion for logging
            $locationData = $this->getLocationData($location);
            $companiesData = $this->getCompaniesData($location->companies);

            // Detach from all companies before soft deleting
            $companies = $location->companies;
            foreach ($companies as $company) {
                $company->locations()->detach($location->id);
            }

            // Soft delete by setting is_deleted to true
            $location->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id()
            ]);

            // Reload to get deleted_by relationship
            $location->refresh();
            $location->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Location deleted',
                'event' => 'deleted',
                'subject_type' => get_class($location),
                'subject_id' => $location->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'location' => $locationData,
                    'companies' => $companiesData,
                    'created_by' => $this->getUserData($location->createdBy),
                    'updated_by' => $this->getUserData($location->updatedBy),
                    'deleted_by' => $this->getUserData($location->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('locations')->with('success', "Location '{$locationName}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('locations')->with('error', 'Error deleting location: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted location
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::withoutGlobalScope('notDeleted')->with(['companies', 'createdBy', 'updatedBy'])->findOrFail($id);
        $locationName = $location->name;

        // Restore by setting is_deleted to false
        $location->update([
            'is_deleted' => false,
            'deleted_by' => null
        ]);

        // Reload to get updated data
        $location->refresh();
        $location->load(['companies', 'createdBy', 'updatedBy']);

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Location restored',
            'event' => 'restored',
            'subject_type' => get_class($location),
            'subject_id' => $location->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'location' => $this->getLocationData($location),
                'companies' => $this->getCompaniesData($location->companies),
                'created_by' => $this->getUserData($location->createdBy),
                'updated_by' => $this->getUserData($location->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('locations')->with('success', "Location '{$locationName}' has been restored successfully.");
    }

    /**
     * Check if location can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $location = Location::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            // Get all tables that have location_id column dynamically (SQL Server compatible)
            $tablesWithLocationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'location_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            // Check each table for location_id references
            foreach ($tablesWithLocationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('location_id', $id)->count();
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
                    'message' => "This location is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Location can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a location
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $location = Location::withoutGlobalScope('notDeleted')->findOrFail($id);
            $locationName = $location->name;

            // Get all tables that have location_id column dynamically (SQL Server compatible)
            $tablesWithLocationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'location_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            // Double-check dependencies before permanent delete
            foreach ($tablesWithLocationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('location_id', $id)->count();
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

                return redirect()->route('locations')->with('error', "Cannot permanently delete location '{$locationName}' as it is still being used in other records.");
            }

            // Delete related records from all tables that have location_id
            foreach ($tablesWithLocationId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('location_id', $id)->delete();
                } catch (\Exception $e) {
                    // Skip tables that don't exist or have errors
                    continue;
                }
            }

            // Permanently delete the location
            $location->forceDelete();

            return redirect()->route('locations')->with('success', "Location '{$locationName}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('locations')->with('error', 'Error permanently deleting location: ' . $e->getMessage());
        }
    }

    /**
     * Import locations from Excel/CSV file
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

            // Validate filename - should start with 'location_import_'
            $originalFileName = strtolower($file->getClientOriginalName());
            if (!str_starts_with($originalFileName, 'location_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "location_import_" to import locations. Please rename your file and try again.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "location_import_".');
            }

            $import = new LocationImport();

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
                $message = "Successfully imported {$successCount} location(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('locations')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('locations')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export locations to Excel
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

            $fileName = 'locations_' . date('Y-m-d_His') . '.xlsx';
            $export = new LocationExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('locations')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export locations to PDF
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
                $locations = Location::with(['companies', 'createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)
                    ->get();
            } else {
                $locations = Location::with(['companies', 'createdBy', 'updatedBy'])->get();
            }

            $data = [
                'locations' => $locations,
                'title' => 'Locations Report',
                'date' => date('Y-m-d H:i:s'),
            ];

            $pdf = Pdf::loadView('locations.pdf', $data);
            $fileName = 'locations_' . date('Y-m-d_His') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('locations')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            // Get existing companies for sample
            $companies = Company::where('status', 1)->limit(3)->get();
            $companyCodes = $companies->pluck('code')->toArray();
            $sampleCompanyCodes = !empty($companyCodes) ? implode(', ', $companyCodes) : 'COMP001';

            // Create a simple sample location data with lowercase headers (as per WithHeadingRow)
            $sampleData = [
                ['name', 'code', 'email', 'latitude', 'longitude', 'status', 'companies'],
                ['Main Office', 'LOC001', 'office@example.com', '28.6139', '77.2090', '1', $sampleCompanyCodes],
                ['Branch Office', 'LOC002', 'branch@example.com', '19.0760', '72.8777', 'Active', ''],
            ];

            $fileName = 'location_import_sample_' . date('Y-m-d_His') . '.xlsx';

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
            return redirect()->route('locations')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get location data for logging
     */
    protected function getLocationData($location)
    {
        if (!$location) {
            return null;
        }

        return [
            'id' => $location->id,
            'name' => $location->name,
            'code' => $location->code,
            'email' => $location->email,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'status' => $location->status,
            'status_text' => $location->status == 1 ? 'Active' : 'Inactive',
            'is_deleted' => $location->is_deleted ?? false,
            'created_at' => $location->created_at ? $location->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $location->updated_at ? $location->updated_at->format('Y-m-d H:i:s') : null,
        ];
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
     * Get user data for logging
     */
    protected function getUserData($user)
    {
        if (!$user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name ?? null,
            'code' => $user->code ?? null,
            'email' => $user->email ?? null,
        ];
    }

    /**
     * Get the real IP address of the system (network IP, not localhost)
     */
    protected function getRealIpAddress(Request $request)
    {
        // First, try to get IP from request headers (for proxies/load balancers)
        $ip = $request->header('X-Forwarded-For');
        if ($ip) {
            $ips = explode(',', $ip);
            $ip = trim($ips[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }

        $ip = $request->header('X-Real-IP');
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $ip;
        }

        // Get the actual network IP address (like ipconfig shows)
        $requestIp = $request->ip();
        
        // If it's localhost, try to get the actual network IP
        if ($requestIp === '127.0.0.1' || $requestIp === '::1' || $requestIp === 'localhost') {
            // Try to get server's network IP
            $serverAddr = $_SERVER['SERVER_ADDR'] ?? null;
            if ($serverAddr && $serverAddr !== '127.0.0.1' && $serverAddr !== '::1') {
                return $serverAddr;
            }

            // Get hostname and resolve to IP
            $hostname = gethostname();
            $hostIp = gethostbyname($hostname);
            
            // If we got a valid IP that's not localhost, use it
            if ($hostIp && $hostIp !== $hostname && $hostIp !== '127.0.0.1') {
                return $hostIp;
            }

            // For Windows, try to get IP from ipconfig command
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $output = shell_exec('ipconfig');
                if ($output) {
                    // Extract IPv4 address from ipconfig output
                    if (preg_match('/IPv4 Address[\.\s]+:\s*(\d+\.\d+\.\d+\.\d+)/i', $output, $matches)) {
                        $ip = $matches[1];
                        if ($ip && $ip !== '127.0.0.1') {
                            return $ip;
                        }
                    }
                }
            }

            // For Linux/Mac, try ifconfig or ip command
            if (strtoupper(substr(PHP_OS, 0, 5)) === 'LINUX') {
                $output = shell_exec('hostname -I 2>/dev/null');
                if ($output) {
                    $ips = explode(' ', trim($output));
                    foreach ($ips as $ip) {
                        $ip = trim($ip);
                        if (filter_var($ip, FILTER_VALIDATE_IP) && $ip !== '127.0.0.1') {
                            return $ip;
                        }
                    }
                }
            }
        }

        // Return the request IP if we couldn't find a better one
        return $requestIp;
    }
}
