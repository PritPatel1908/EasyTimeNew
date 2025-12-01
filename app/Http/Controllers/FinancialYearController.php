<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\FinancialYear;
use App\Models\Location;
use App\Models\Company;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;

class FinancialYearController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the financial years index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = FinancialYear::with(['createdBy', 'updatedBy']);

        // Include deleted records if requested
        if ($request->has('include_deleted') && $request->include_deleted === 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $financialYears = $query->orderBy('created_at', 'desc')->get();
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();

        // Check if any financial year is already started
        $startedYear = FinancialYear::where('is_started', true)->where('is_deleted', false)->first();
        $hasStartedYear = $startedYear ? true : false;

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = FinancialYear::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? Carbon::parse($minCreatedDate) : Carbon::now();
        $defaultEndDate = Carbon::now();

        return view('financial_years.index', compact('financialYears', 'locations', 'companies', 'defaultStartDate', 'defaultEndDate', 'hasStartedYear', 'startedYear'));
    }

    /**
     * Show the form for creating a new financial year
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        // Check if any financial year is already started
        $startedYear = FinancialYear::where('is_started', true)->where('is_deleted', false)->first();
        if ($startedYear) {
            return redirect()->route('financial_years')->with('error', "Cannot create new financial year. Financial year '{$startedYear->name}' is already started. Please close it first.");
        }

        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();
        return view('financial_years.create', compact('locations', 'companies'));
    }

    /**
     * Show the form for cloning a financial year
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        // Check if any financial year is already started
        $startedYear = FinancialYear::where('is_started', true)->where('is_deleted', false)->first();
        if ($startedYear) {
            return redirect()->route('financial_years')->with('error', "Cannot clone financial year. Financial year '{$startedYear->name}' is already started. Please close it first.");
        }

        $financialYear = FinancialYear::findOrFail($id);

        $request = request();
        $request->session()->flash('cloned_data', $this->prepareClonedFinancialYearData($financialYear));

        return redirect()->route('financial_years.create');
    }

    /**
     * Store a newly created financial year
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        // Check if any financial year is already started
        $startedYear = FinancialYear::where('is_started', true)->where('is_deleted', false)->first();
        if ($startedYear) {
            return redirect()->back()->withInput()->with('error', 'Cannot create new financial year. A financial year is already started. Please close the current financial year first.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:financial_years,code',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:0,1',
            'location_id' => 'nullable|array',
            'location_id.*' => 'integer|exists:locations,id',
            'company_id' => 'nullable|array',
            'company_id.*' => 'integer|exists:companies,id',
        ]);

        $financialYearData = $this->buildFinancialYearPayload($request);
        $financialYearData['created_by'] = Auth::id();
        $financialYearData['is_started'] = false;
        $financialYearData['is_closed'] = false;

        $financialYear = FinancialYear::create($financialYearData);

        // Load relationships for logging
        $financialYear->load(['createdBy']);
        $locations = $financialYear->location_id ? Location::whereIn('id', $financialYear->location_id)->get() : collect();
        $companies = $financialYear->company_id ? Company::whereIn('id', $financialYear->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Financial Year created',
            'event' => 'created',
            'subject_type' => get_class($financialYear),
            'subject_id' => $financialYear->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'financial_year' => $this->getFinancialYearData($financialYear),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'created_by' => $this->getUserData($financialYear->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('financial_years')->with('success', 'Financial Year created successfully.');
    }

    /**
     * Display the specified financial year
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $financialYear = FinancialYear::findOrFail($id);
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();

        return view('financial_years.show', compact('financialYear', 'locations', 'companies'));
    }

    /**
     * Show the form for editing a financial year
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $financialYear = FinancialYear::findOrFail($id);
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();
        return view('financial_years.edit', compact('financialYear', 'locations', 'companies'));
    }

    /**
     * Update the specified financial year
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $financialYear = FinancialYear::with(['createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldLocations = $financialYear->location_id ? Location::whereIn('id', $financialYear->location_id)->get() : collect();
        $oldCompanies = $financialYear->company_id ? Company::whereIn('id', $financialYear->company_id)->get() : collect();
        $oldFinancialYearData = $this->getFinancialYearData($financialYear);
        $oldLocationsData = $this->getLocationsData($oldLocations);
        $oldCompaniesData = $this->getCompaniesData($oldCompanies);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:financial_years,code,' . $id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:0,1',
            'location_id' => 'nullable|array',
            'location_id.*' => 'integer|exists:locations,id',
            'company_id' => 'nullable|array',
            'company_id.*' => 'integer|exists:companies,id',
        ]);

        $financialYearData = $this->buildFinancialYearPayload($request);
        $financialYearData['updated_by'] = Auth::id();
        // Don't update is_started and is_closed from form - they are managed by actions

        $financialYear->update($financialYearData);

        // Reload to get new data with relationships
        $financialYear->refresh();
        $financialYear->load(['createdBy', 'updatedBy']);
        $newLocations = $financialYear->location_id ? Location::whereIn('id', $financialYear->location_id)->get() : collect();
        $newCompanies = $financialYear->company_id ? Company::whereIn('id', $financialYear->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Financial Year updated',
            'event' => 'updated',
            'subject_type' => get_class($financialYear),
            'subject_id' => $financialYear->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'financial_year' => $oldFinancialYearData,
                    'locations' => $oldLocationsData,
                    'companies' => $oldCompaniesData,
                ],
                'new' => [
                    'financial_year' => $this->getFinancialYearData($financialYear),
                    'locations' => $this->getLocationsData($newLocations),
                    'companies' => $this->getCompaniesData($newCompanies),
                    'updated_by' => $this->getUserData($financialYear->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('financial_years')->with('success', 'Financial Year updated successfully.');
    }

    /**
     * Soft delete the specified financial year (boolean is_deleted)
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $financialYear = FinancialYear::with(['createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $name = $financialYear->name;

            // Get data before deletion for logging
            $locations = $financialYear->location_id ? Location::whereIn('id', $financialYear->location_id)->get() : collect();
            $companies = $financialYear->company_id ? Company::whereIn('id', $financialYear->company_id)->get() : collect();
            $financialYearData = $this->getFinancialYearData($financialYear);
            $locationsData = $this->getLocationsData($locations);
            $companiesData = $this->getCompaniesData($companies);

            $financialYear->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id(),
            ]);

            // Reload to get deleted_by relationship
            $financialYear->refresh();
            $financialYear->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Financial Year deleted',
                'event' => 'deleted',
                'subject_type' => get_class($financialYear),
                'subject_id' => $financialYear->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'financial_year' => $financialYearData,
                    'locations' => $locationsData,
                    'companies' => $companiesData,
                    'created_by' => $this->getUserData($financialYear->createdBy),
                    'updated_by' => $this->getUserData($financialYear->updatedBy),
                    'deleted_by' => $this->getUserData($financialYear->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('financial_years')->with('success', "Financial Year '{$name}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('financial_years')->with('error', 'Error deleting financial year: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted financial year
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $financialYear = FinancialYear::withoutGlobalScope('notDeleted')->with(['createdBy', 'updatedBy'])->findOrFail($id);
        $name = $financialYear->name;

        $financialYear->update([
            'is_deleted' => false,
            'deleted_by' => null,
        ]);

        // Reload to get updated data
        $financialYear->refresh();
        $financialYear->load(['createdBy', 'updatedBy']);
        $locations = $financialYear->location_id ? Location::whereIn('id', $financialYear->location_id)->get() : collect();
        $companies = $financialYear->company_id ? Company::whereIn('id', $financialYear->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Financial Year restored',
            'event' => 'restored',
            'subject_type' => get_class($financialYear),
            'subject_id' => $financialYear->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'financial_year' => $this->getFinancialYearData($financialYear),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'created_by' => $this->getUserData($financialYear->createdBy),
                'updated_by' => $this->getUserData($financialYear->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('financial_years')->with('success', "Financial Year '{$name}' has been restored successfully.");
    }

    /**
     * Check if financial year can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $financialYear = FinancialYear::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            $tablesWithFinancialYearId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'financial_year_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            foreach ($tablesWithFinancialYearId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('financial_year_id', $id)->count();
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
                    'message' => "This financial year is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Financial Year can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a financial year
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $financialYear = FinancialYear::withoutGlobalScope('notDeleted')->findOrFail($id);
            $name = $financialYear->name;

            $tablesWithFinancialYearId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'financial_year_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            foreach ($tablesWithFinancialYearId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('financial_year_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return redirect()->route('financial_years')->with('error', "Cannot permanently delete financial year '{$name}' as it is still being used in other records.");
            }

            foreach ($tablesWithFinancialYearId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('financial_year_id', $id)->delete();
                } catch (\Exception $e) {
                    continue;
                }
            }

            $financialYear->forceDelete();

            return redirect()->route('financial_years')->with('success', "Financial Year '{$name}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('financial_years')->with('error', 'Error permanently deleting financial year: ' . $e->getMessage());
        }
    }

    /**
     * Start a financial year
     */
    public function start($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $financialYear = FinancialYear::findOrFail($id);

            // Check if any other financial year is already started
            $startedYear = FinancialYear::where('is_started', true)
                ->where('is_deleted', false)
                ->where('id', '!=', $id)
                ->first();

            if ($startedYear) {
                return redirect()->route('financial_years')->with('error', "Cannot start this financial year. Financial year '{$startedYear->name}' is already started. Please close it first.");
            }

            if ($financialYear->is_closed) {
                return redirect()->route('financial_years')->with('error', "Cannot start a closed financial year.");
            }

            $financialYear->update([
                'is_started' => true,
                'updated_by' => Auth::id(),
            ]);

            // Log activity
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Financial Year started',
                'event' => 'updated',
                'subject_type' => get_class($financialYear),
                'subject_id' => $financialYear->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'financial_year' => $this->getFinancialYearData($financialYear),
                    'action' => 'started',
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('financial_years')->with('success', "Financial Year '{$financialYear->name}' has been started successfully.");
        } catch (\Exception $e) {
            return redirect()->route('financial_years')->with('error', 'Error starting financial year: ' . $e->getMessage());
        }
    }

    /**
     * Close a financial year
     */
    public function close($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $financialYear = FinancialYear::findOrFail($id);

            if (!$financialYear->is_started) {
                return redirect()->route('financial_years')->with('error', "Cannot close a financial year that hasn't been started.");
            }

            $financialYear->update([
                'is_closed' => true,
                'updated_by' => Auth::id(),
            ]);

            // Log activity
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Financial Year closed',
                'event' => 'updated',
                'subject_type' => get_class($financialYear),
                'subject_id' => $financialYear->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'financial_year' => $this->getFinancialYearData($financialYear),
                    'action' => 'closed',
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('financial_years')->with('success', "Financial Year '{$financialYear->name}' has been closed successfully.");
        } catch (\Exception $e) {
            return redirect()->route('financial_years')->with('error', 'Error closing financial year: ' . $e->getMessage());
        }
    }

    private function buildFinancialYearPayload(Request $request): array
    {
        $locationIds = $this->normalizeIdArray($request->input('location_id', []));
        $companyIds = $this->normalizeIdArray($request->input('company_id', []));

        $payload = [
            'name' => $request->name,
            'code' => $request->code,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
        ];

        return $payload;
    }

    private function prepareClonedFinancialYearData(FinancialYear $financialYear): array
    {
        return [
            'name' => $financialYear->name,
            'code' => $financialYear->code . '_copy',
            'start_date' => $financialYear->start_date ? $financialYear->start_date->format('Y-m-d') : null,
            'end_date' => $financialYear->end_date ? $financialYear->end_date->format('Y-m-d') : null,
            'status' => $financialYear->status,
            'location_id' => $this->normalizeStoredIds($financialYear->location_id),
            'company_id' => $this->normalizeStoredIds($financialYear->company_id),
            // Don't clone is_started and is_closed - they should always be false for new/cloned records
        ];
    }

    private function normalizeStoredIds($value): array
    {
        if (is_array($value)) {
            return array_values(array_map('intval', array_filter($value, fn($id) => $id !== null && $id !== '')));
        }

        if ($value === null || $value === '') {
            return [];
        }

        return [(int) $value];
    }

    private function normalizeIdArray($values): array
    {
        if (!is_array($values)) {
            return [];
        }

        $filtered = array_filter($values, function ($value) {
            return $value !== null && $value !== '' && $value !== 'all';
        });

        return array_values(array_map('intval', $filtered));
    }

    /**
     * Get financial year data for logging
     */
    protected function getFinancialYearData($financialYear)
    {
        if (!$financialYear) {
            return null;
        }

        return [
            'id' => $financialYear->id,
            'name' => $financialYear->name,
            'code' => $financialYear->code,
            'start_date' => $financialYear->start_date ? $financialYear->start_date->format('Y-m-d') : null,
            'end_date' => $financialYear->end_date ? $financialYear->end_date->format('Y-m-d') : null,
            'status' => $financialYear->status,
            'status_text' => $financialYear->status == 1 ? 'Active' : 'Inactive',
            'location_id' => $financialYear->location_id,
            'company_id' => $financialYear->company_id,
            'is_started' => $financialYear->is_started ?? false,
            'is_closed' => $financialYear->is_closed ?? false,
            'is_deleted' => $financialYear->is_deleted ?? false,
            'created_at' => $financialYear->created_at ? $financialYear->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $financialYear->updated_at ? $financialYear->updated_at->format('Y-m-d H:i:s') : null,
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

