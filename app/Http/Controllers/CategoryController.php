<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Location;
use App\Models\Company;
use App\Models\LeaveType;
use App\Models\CategoryOvertimeSlab;
use App\Models\CoffAgainstWoHlSlab;
use App\Models\ActivityLog;
use App\Traits\AuditLogTrait;
use App\Imports\CategoryImport;
use App\Exports\CategoryExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoryController extends Controller
{
    use AuditLogTrait;
    /**
     * Show the categories index page
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = Category::with(['createdBy', 'updatedBy']);

        // Include deleted records if requested
        if ($request->has('include_deleted') && $request->include_deleted === 'true') {
            $query = $query->withoutGlobalScope('notDeleted');
        }

        $categories = $query->orderBy('created_at', 'desc')->get();
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();

        // Get the minimum created_at date (oldest record) for default start date
        // Always get from all records (including deleted) to get the absolute oldest date
        $minCreatedDate = Category::withoutGlobalScope('notDeleted')->min('created_at');
        
        // If no records exist, use current date as fallback
        $defaultStartDate = $minCreatedDate ? Carbon::parse($minCreatedDate) : Carbon::now();
        $defaultEndDate = Carbon::now();

        return view('categories.index', compact('categories', 'locations', 'companies', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();
        $leaveTypes = LeaveType::select('id', 'code', 'description')->orderBy('code')->get();
        return view('categories.create', compact('locations', 'companies', 'leaveTypes'));
    }

    /**
     * Show the form for cloning a category
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::with(['overtime_slabs', 'c_off_against_wo_hl_slabs'])->findOrFail($id);

        $request = request();
        $request->session()->flash('cloned_data', $this->prepareClonedCategoryData($category));

        return redirect()->route('categories.create');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:categories,code',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_id' => 'nullable|array',
            'location_id.*' => 'integer|exists:locations,id',
            'company_id' => 'nullable|array',
            'company_id.*' => 'integer|exists:companies,id',
            'single_punch_allowed_present' => 'nullable|boolean',
            'single_punch_allowed_half_day' => 'nullable|boolean',
            'need_approval_for_overtime' => 'nullable|boolean',
            'regular_ot_on_wo' => 'nullable|boolean',
            'skip_overtime' => 'nullable|date_format:H:i',
            'max_short_leave_minutes_per_month' => 'nullable|integer|min:0',
            'max_short_leave_minutes_per_application' => 'nullable|integer|min:0',
            'max_occurance_of_short_leave_in_month' => 'nullable|integer|min:0',
            'advance_short_leave_application' => 'nullable|integer|min:0',
            'is_week_off_paid' => 'nullable|boolean',
            'is_holiday_paid' => 'nullable|boolean',
            'is_eligible_for_c_off' => 'nullable|boolean',
            'allow_halfday_c_off' => 'nullable|boolean',
            'allow_backdated_leave' => 'nullable|boolean',
            'backdated_day_limit' => 'nullable|integer|min:0',
            'advance_day_limit' => 'nullable|integer|min:0',
            'c_off_lapse_in_days' => 'nullable|integer|min:0',
            'maximum_accumulation' => 'nullable|integer|min:0',
            'maximum_request_in_a_month' => 'nullable|integer|min:0',
            'maximum_request_in_a_year' => 'nullable|integer|min:0',
            'min_avail' => 'nullable|numeric|min:0',
            'max_avail' => 'nullable|numeric|min:0',
            'overtime_slabs' => 'nullable|array',
            'overtime_slabs.*.value_from' => 'nullable|date_format:H:i',
            'overtime_slabs.*.value_to' => 'nullable|date_format:H:i',
            'overtime_slabs.*.head_value' => 'nullable|date_format:H:i',
            'overtime_slabs.*.decimal_value' => 'nullable|numeric',
            'leave_type_id' => 'nullable|array',
            'leave_type_id.*' => 'integer|exists:leave_types,id',
            'coff_wo_hl_slabs' => 'nullable|array',
            'coff_wo_hl_slabs.*.from_time' => 'nullable|date_format:H:i',
            'coff_wo_hl_slabs.*.to_time' => 'nullable|date_format:H:i',
            'coff_wo_hl_slabs.*.credit_days' => 'nullable|numeric|min:0',
        ]);

        $categoryData = $this->buildCategoryPayload($request);
        $categoryData['created_by'] = Auth::id();

        $category = Category::create($categoryData);

        // Save overtime slabs
        if ($request->has('overtime_slabs')) {
            foreach ($request->overtime_slabs as $slab) {
                if (!is_array($slab)) {
                    continue;
                }

                $valueFrom = $this->normalizeTime($slab['value_from'] ?? null);
                $valueTo = $this->normalizeTime($slab['value_to'] ?? null);
                $headValue = $this->normalizeTime($slab['head_value'] ?? null);
                $decimalValue = $this->normalizeDecimal($slab['decimal_value'] ?? null);

                if ($valueFrom || $valueTo || $headValue || $decimalValue !== null) {
                    CategoryOvertimeSlab::create([
                        'category_id' => $category->id,
                        'value_from' => $valueFrom,
                        'value_to' => $valueTo,
                        'head_value' => $headValue,
                        'decimal_value' => $decimalValue,
                    ]);
                }
            }
        }

        if ($request->boolean('is_eligible_for_c_off') && $request->has('coff_wo_hl_slabs')) {
            $this->syncCoffWohlSlabs($category, $request->coff_wo_hl_slabs);
        }

        // Load relationships for logging
        $category->load(['createdBy', 'overtime_slabs', 'c_off_against_wo_hl_slabs']);
        $locations = $category->location_id ? Location::whereIn('id', $category->location_id)->get() : collect();
        $companies = $category->company_id ? Company::whereIn('id', $category->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Category created',
            'event' => 'created',
            'subject_type' => get_class($category),
            'subject_id' => $category->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'category' => $this->getCategoryData($category),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'overtime_slabs' => $this->getOvertimeSlabsData($category->overtime_slabs),
                'c_off_slabs' => $this->getCoffSlabsData($category->c_off_against_wo_hl_slabs),
                'created_by' => $this->getUserData($category->createdBy),
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('categories')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified category
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::with(['overtime_slabs', 'c_off_against_wo_hl_slabs'])->findOrFail($id);
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();
        $leaveTypes = LeaveType::select('id', 'code', 'description')->orderBy('code')->get();

        return view('categories.show', compact('category', 'locations', 'companies', 'leaveTypes'));
    }

    /**
     * Show the form for editing a category
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::with(['overtime_slabs', 'c_off_against_wo_hl_slabs'])->findOrFail($id);
        $locations = Location::select('id', 'name', 'code')->orderBy('name')->get();
        $companies = Company::select('id', 'name', 'code')->orderBy('name')->get();
        $leaveTypes = LeaveType::select('id', 'code', 'description')->orderBy('code')->get();
        return view('categories.edit', compact('category', 'locations', 'companies', 'leaveTypes'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::with(['overtime_slabs', 'c_off_against_wo_hl_slabs', 'createdBy', 'updatedBy'])->findOrFail($id);

        // Get old data before update for logging
        $oldLocations = $category->location_id ? Location::whereIn('id', $category->location_id)->get() : collect();
        $oldCompanies = $category->company_id ? Company::whereIn('id', $category->company_id)->get() : collect();
        $oldCategoryData = $this->getCategoryData($category);
        $oldLocationsData = $this->getLocationsData($oldLocations);
        $oldCompaniesData = $this->getCompaniesData($oldCompanies);
        $oldOvertimeSlabsData = $this->getOvertimeSlabsData($category->overtime_slabs);
        $oldCoffSlabsData = $this->getCoffSlabsData($category->c_off_against_wo_hl_slabs);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:categories,code,' . $id,
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
            'location_id' => 'nullable|array',
            'location_id.*' => 'integer|exists:locations,id',
            'company_id' => 'nullable|array',
            'company_id.*' => 'integer|exists:companies,id',
            'single_punch_allowed_present' => 'nullable|boolean',
            'single_punch_allowed_half_day' => 'nullable|boolean',
            'need_approval_for_overtime' => 'nullable|boolean',
            'regular_ot_on_wo' => 'nullable|boolean',
            'skip_overtime' => 'nullable|date_format:H:i',
            'max_short_leave_minutes_per_month' => 'nullable|integer|min:0',
            'max_short_leave_minutes_per_application' => 'nullable|integer|min:0',
            'max_occurance_of_short_leave_in_month' => 'nullable|integer|min:0',
            'advance_short_leave_application' => 'nullable|integer|min:0',
            'is_week_off_paid' => 'nullable|boolean',
            'is_holiday_paid' => 'nullable|boolean',
            'is_eligible_for_c_off' => 'nullable|boolean',
            'allow_halfday_c_off' => 'nullable|boolean',
            'allow_backdated_leave' => 'nullable|boolean',
            'backdated_day_limit' => 'nullable|integer|min:0',
            'advance_day_limit' => 'nullable|integer|min:0',
            'c_off_lapse_in_days' => 'nullable|integer|min:0',
            'maximum_accumulation' => 'nullable|integer|min:0',
            'maximum_request_in_a_month' => 'nullable|integer|min:0',
            'maximum_request_in_a_year' => 'nullable|integer|min:0',
            'min_avail' => 'nullable|numeric|min:0',
            'max_avail' => 'nullable|numeric|min:0',
            'overtime_slabs' => 'nullable|array',
            'overtime_slabs.*.value_from' => 'nullable|date_format:H:i',
            'overtime_slabs.*.value_to' => 'nullable|date_format:H:i',
            'overtime_slabs.*.head_value' => 'nullable|date_format:H:i',
            'overtime_slabs.*.decimal_value' => 'nullable|numeric',
            'leave_type_id' => 'nullable|array',
            'leave_type_id.*' => 'integer|exists:leave_types,id',
            'coff_wo_hl_slabs' => 'nullable|array',
            'coff_wo_hl_slabs.*.from_time' => 'nullable|date_format:H:i',
            'coff_wo_hl_slabs.*.to_time' => 'nullable|date_format:H:i',
            'coff_wo_hl_slabs.*.credit_days' => 'nullable|numeric|min:0',
        ]);

        $categoryData = $this->buildCategoryPayload($request);
        $categoryData['updated_by'] = Auth::id();

        $category->update($categoryData);

        // Delete existing overtime slabs
        $category->overtime_slabs()->delete();
        $category->c_off_against_wo_hl_slabs()->delete();

        // Save new overtime slabs
        if ($request->has('overtime_slabs')) {
            foreach ($request->overtime_slabs as $slab) {
                if (!is_array($slab)) {
                    continue;
                }

                $valueFrom = $this->normalizeTime($slab['value_from'] ?? null);
                $valueTo = $this->normalizeTime($slab['value_to'] ?? null);
                $headValue = $this->normalizeTime($slab['head_value'] ?? null);
                $decimalValue = $this->normalizeDecimal($slab['decimal_value'] ?? null);

                if ($valueFrom || $valueTo || $headValue || $decimalValue !== null) {
                    CategoryOvertimeSlab::create([
                        'category_id' => $category->id,
                        'value_from' => $valueFrom,
                        'value_to' => $valueTo,
                        'head_value' => $headValue,
                        'decimal_value' => $decimalValue,
                    ]);
                }
            }
        }

        if ($request->boolean('is_eligible_for_c_off') && $request->has('coff_wo_hl_slabs')) {
            $this->syncCoffWohlSlabs($category, $request->coff_wo_hl_slabs);
        }

        // Reload to get new data with relationships
        $category->refresh();
        $category->load(['overtime_slabs', 'c_off_against_wo_hl_slabs', 'createdBy', 'updatedBy']);
        $newLocations = $category->location_id ? Location::whereIn('id', $category->location_id)->get() : collect();
        $newCompanies = $category->company_id ? Company::whereIn('id', $category->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Category updated',
            'event' => 'updated',
            'subject_type' => get_class($category),
            'subject_id' => $category->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'old' => [
                    'category' => $oldCategoryData,
                    'locations' => $oldLocationsData,
                    'companies' => $oldCompaniesData,
                    'overtime_slabs' => $oldOvertimeSlabsData,
                    'c_off_slabs' => $oldCoffSlabsData,
                ],
                'new' => [
                    'category' => $this->getCategoryData($category),
                    'locations' => $this->getLocationsData($newLocations),
                    'companies' => $this->getCompaniesData($newCompanies),
                    'overtime_slabs' => $this->getOvertimeSlabsData($category->overtime_slabs),
                    'c_off_slabs' => $this->getCoffSlabsData($category->c_off_against_wo_hl_slabs),
                    'updated_by' => $this->getUserData($category->updatedBy),
                ],
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return redirect()->route('categories')->with('success', 'Category updated successfully.');
    }

    /**
     * Soft delete the specified category (boolean is_deleted)
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $category = Category::with(['overtime_slabs', 'c_off_against_wo_hl_slabs', 'createdBy', 'updatedBy', 'deletedBy'])->findOrFail($id);
            $name = $category->name;

            // Get data before deletion for logging
            $locations = $category->location_id ? Location::whereIn('id', $category->location_id)->get() : collect();
            $companies = $category->company_id ? Company::whereIn('id', $category->company_id)->get() : collect();
            $categoryData = $this->getCategoryData($category);
            $locationsData = $this->getLocationsData($locations);
            $companiesData = $this->getCompaniesData($companies);
            $overtimeSlabsData = $this->getOvertimeSlabsData($category->overtime_slabs);
            $coffSlabsData = $this->getCoffSlabsData($category->c_off_against_wo_hl_slabs);

            $category->update([
                'is_deleted' => true,
                'deleted_by' => Auth::id(),
            ]);

            // Reload to get deleted_by relationship
            $category->refresh();
            $category->load('deletedBy');

            // Log activity with relational data
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Category deleted',
                'event' => 'deleted',
                'subject_type' => get_class($category),
                'subject_id' => $category->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'category' => $categoryData,
                    'locations' => $locationsData,
                    'companies' => $companiesData,
                    'overtime_slabs' => $overtimeSlabsData,
                    'c_off_slabs' => $coffSlabsData,
                    'created_by' => $this->getUserData($category->createdBy),
                    'updated_by' => $this->getUserData($category->updatedBy),
                    'deleted_by' => $this->getUserData($category->deletedBy),
                    'ip_address' => $this->getRealIpAddress(request()),
                    'user_agent' => request()->userAgent(),
                ],
            ]);

            return redirect()->route('categories')->with('success', "Category '{$name}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('categories')->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted category
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::withoutGlobalScope('notDeleted')->with(['overtime_slabs', 'c_off_against_wo_hl_slabs', 'createdBy', 'updatedBy'])->findOrFail($id);
        $name = $category->name;

        $category->update([
            'is_deleted' => false,
            'deleted_by' => null,
        ]);

        // Reload to get updated data
        $category->refresh();
        $category->load(['overtime_slabs', 'c_off_against_wo_hl_slabs', 'createdBy', 'updatedBy']);
        $locations = $category->location_id ? Location::whereIn('id', $category->location_id)->get() : collect();
        $companies = $category->company_id ? Company::whereIn('id', $category->company_id)->get() : collect();

        // Log activity with relational data
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Category restored',
            'event' => 'restored',
            'subject_type' => get_class($category),
            'subject_id' => $category->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'category' => $this->getCategoryData($category),
                'locations' => $this->getLocationsData($locations),
                'companies' => $this->getCompaniesData($companies),
                'overtime_slabs' => $this->getOvertimeSlabsData($category->overtime_slabs),
                'c_off_slabs' => $this->getCoffSlabsData($category->c_off_against_wo_hl_slabs),
                'created_by' => $this->getUserData($category->createdBy),
                'updated_by' => $this->getUserData($category->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('categories')->with('success', "Category '{$name}' has been restored successfully.");
    }

    /**
     * Check if category can be permanently deleted
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $category = Category::withoutGlobalScope('notDeleted')->findOrFail($id);

        try {
            $tablesWithCategoryId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'category_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            foreach ($tablesWithCategoryId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('category_id', $id)->count();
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
                    'message' => "This category is being used in {$totalDependencies} related record(s) and cannot be permanently deleted."
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Category can be permanently deleted.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Permanently delete a category
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $category = Category::withoutGlobalScope('notDeleted')->findOrFail($id);
            $name = $category->name;

            $tablesWithCategoryId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'category_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            foreach ($tablesWithCategoryId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('category_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return redirect()->route('categories')->with('error', "Cannot permanently delete category '{$name}' as it is still being used in other records.");
            }

            foreach ($tablesWithCategoryId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('category_id', $id)->delete();
                } catch (\Exception $e) {
                    continue;
                }
            }

            $category->forceDelete();

            return redirect()->route('categories')->with('success', "Category '{$name}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('categories')->with('error', 'Error permanently deleting category: ' . $e->getMessage());
        }
    }

    /**
     * Import categories from Excel/CSV file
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
            if (!str_starts_with($originalFileName, 'category_import_')) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid file name. File name must start with "category_import_" to import categories.'
                    ], 422);
                }
                return redirect()->back()->with('error', 'Invalid file name. File name must start with "category_import_".');
            }

            $import = new CategoryImport();
            Excel::import($import, $file);

            $successCount = $import->getSuccessCount();
            $errors = method_exists($import, 'getErrors') ? $import->getErrors() : [];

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
                $message = "Successfully imported {$successCount} category(s).";
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => $successCount > 0,
                    'message' => $message,
                    'count' => $successCount,
                    'errors' => $detailedErrors
                ]);
            }

            return redirect()->route('categories')->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('categories')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export categories to Excel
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
            $fileName = 'categories_' . date('Y-m-d_His') . '.xlsx';
            $export = new CategoryExport($selectedIds);
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return redirect()->route('categories')->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export categories to PDF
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
                $categories = Category::with(['createdBy', 'updatedBy'])
                    ->whereIn('id', $selectedIds)->get();
            } else {
                $categories = Category::with(['createdBy', 'updatedBy'])->get();
            }

            $data = [
                'categories' => $categories,
                'title' => 'Categories Report',
                'date' => date('Y-m-d H:i:s'),
            ];
            $pdf = Pdf::loadView('categories.pdf', $data);
            $fileName = 'categories_' . date('Y-m-d_His') . '.pdf';
            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return redirect()->route('categories')->with('error', 'PDF export failed: ' . $e->getMessage());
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
            $sampleData = [
                ['name', 'code', 'email', 'status'],
                ['Manager', 'CAT001', 'manager@company.com', '1'],
                ['Staff', 'CAT002', 'staff@company.com', 'Active'],
            ];
            $fileName = 'category_import_sample_' . date('Y-m-d_His') . '.xlsx';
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
            return redirect()->route('categories')->with('error', 'Sample download failed: ' . $e->getMessage());
        }
    }

    private function buildCategoryPayload(Request $request): array
    {
        $isEligibleForCoff = $request->boolean('is_eligible_for_c_off');
        $allowBackdated = $isEligibleForCoff && $request->boolean('allow_backdated_leave');

        $locationIds = $this->normalizeIdArray($request->input('location_id', []));
        $companyIds = $this->normalizeIdArray($request->input('company_id', []));
        $leaveTypeIds = $this->normalizeIdArray($request->input('leave_type_id', []));

        $payload = [
            'name' => $request->name,
            'code' => $request->code,
            'email' => $request->email,
            'status' => $request->status,
            'location_id' => $locationIds,
            'company_id' => $companyIds,
            'is_week_off_paid' => $request->boolean('is_week_off_paid'),
            'is_holiday_paid' => $request->boolean('is_holiday_paid'),
            'single_punch_allowed_present' => $request->boolean('single_punch_allowed_present'),
            'single_punch_allowed_half_day' => $request->boolean('single_punch_allowed_half_day'),
            'skip_overtime' => $this->normalizeTime($request->input('skip_overtime')),
            'need_approval_for_overtime' => $request->boolean('need_approval_for_overtime'),
            'regular_ot_on_wo' => $request->boolean('regular_ot_on_wo'),
            'max_short_leave_minutes_per_month' => $this->nullableInt($request, 'max_short_leave_minutes_per_month'),
            'max_short_leave_minutes_per_application' => $this->nullableInt($request, 'max_short_leave_minutes_per_application'),
            'max_occurance_of_short_leave_in_month' => $this->nullableInt($request, 'max_occurance_of_short_leave_in_month'),
            'advance_short_leave_application' => $this->nullableInt($request, 'advance_short_leave_application'),
            'is_eligible_for_c_off' => $isEligibleForCoff,
            'allow_halfday_c_off' => $isEligibleForCoff ? $request->boolean('allow_halfday_c_off') : false,
            'allow_backdated_leave' => $allowBackdated,
            'backdated_day_limit' => $allowBackdated ? $this->nullableInt($request, 'backdated_day_limit') : null,
            'advance_day_limit' => $isEligibleForCoff ? $this->nullableInt($request, 'advance_day_limit') : null,
            'c_off_lapse_in_days' => $isEligibleForCoff ? $this->nullableInt($request, 'c_off_lapse_in_days') : null,
            'maximum_accumulation' => $isEligibleForCoff ? $this->nullableInt($request, 'maximum_accumulation') : null,
            'maximum_request_in_a_month' => $isEligibleForCoff ? $this->nullableInt($request, 'maximum_request_in_a_month') : null,
            'maximum_request_in_a_year' => $isEligibleForCoff ? $this->nullableInt($request, 'maximum_request_in_a_year') : null,
            'leave_type_id' => $isEligibleForCoff ? $leaveTypeIds : [],
            'min_avail' => $isEligibleForCoff ? $this->nullableDecimal($request, 'min_avail') : null,
            'max_avail' => $isEligibleForCoff ? $this->nullableDecimal($request, 'max_avail') : null,
        ];

        return $payload;
    }

    private function prepareClonedCategoryData(Category $category): array
    {
        $isEligibleForCoff = (bool) $category->is_eligible_for_c_off;
        $allowBackdated = $isEligibleForCoff && (bool) $category->allow_backdated_leave;

        $overtimeSlabs = $category->overtime_slabs->map(function (CategoryOvertimeSlab $slab) {
            return [
                'value_from' => $this->formatTimeForForm($slab->value_from),
                'value_to' => $this->formatTimeForForm($slab->value_to),
                'head_value' => $this->formatTimeForForm($slab->head_value),
                'decimal_value' => $slab->decimal_value,
            ];
        })->values()->toArray();

        $coffWohlSlabs = $category->c_off_against_wo_hl_slabs->map(function (CoffAgainstWoHlSlab $slab) {
            return [
                'from_time' => $this->formatTimeForForm($slab->from_time),
                'to_time' => $this->formatTimeForForm($slab->to_time),
                'credit_days' => $slab->credit_days,
            ];
        })->values()->toArray();

        return [
            'name' => $category->name,
            'code' => $category->code . '_copy',
            'email' => $category->email,
            'status' => $category->status,
            'location_id' => $this->normalizeStoredIds($category->location_id),
            'company_id' => $this->normalizeStoredIds($category->company_id),
            'leave_type_id' => $isEligibleForCoff ? $this->normalizeStoredIds($category->leave_type_id) : [],
            'single_punch_allowed_present' => $category->single_punch_allowed_present,
            'single_punch_allowed_half_day' => $category->single_punch_allowed_half_day,
            'need_approval_for_overtime' => $category->need_approval_for_overtime,
            'regular_ot_on_wo' => $category->regular_ot_on_wo,
            'skip_overtime' => $this->formatTimeForForm($category->skip_overtime),
            'max_short_leave_minutes_per_month' => $category->max_short_leave_minutes_per_month,
            'max_short_leave_minutes_per_application' => $category->max_short_leave_minutes_per_application,
            'max_occurance_of_short_leave_in_month' => $category->max_occurance_of_short_leave_in_month,
            'advance_short_leave_application' => $category->advance_short_leave_application,
            'is_week_off_paid' => $category->is_week_off_paid,
            'is_holiday_paid' => $category->is_holiday_paid,
            'is_eligible_for_c_off' => $isEligibleForCoff,
            'allow_halfday_c_off' => $isEligibleForCoff ? $category->allow_halfday_c_off : false,
            'allow_backdated_leave' => $allowBackdated,
            'backdated_day_limit' => $allowBackdated ? $category->backdated_day_limit : null,
            'advance_day_limit' => $isEligibleForCoff ? $category->advance_day_limit : null,
            'c_off_lapse_in_days' => $isEligibleForCoff ? $category->c_off_lapse_in_days : null,
            'maximum_accumulation' => $isEligibleForCoff ? $category->maximum_accumulation : null,
            'maximum_request_in_a_month' => $isEligibleForCoff ? $category->maximum_request_in_a_month : null,
            'maximum_request_in_a_year' => $isEligibleForCoff ? $category->maximum_request_in_a_year : null,
            'min_avail' => $isEligibleForCoff ? $category->min_avail : null,
            'max_avail' => $isEligibleForCoff ? $category->max_avail : null,
            'overtime_slabs' => $overtimeSlabs,
            'coff_wo_hl_slabs' => $isEligibleForCoff ? $coffWohlSlabs : [],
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

    private function formatTimeForForm($value): ?string
    {
        if (!$value) {
            return null;
        }

        if ($value instanceof Carbon) {
            return $value->format('H:i');
        }

        $stringValue = (string) $value;

        if (preg_match('/^\d{2}:\d{2}/', $stringValue, $matches)) {
            return $matches[0];
        }

        try {
            return Carbon::parse($stringValue)->format('H:i');
        } catch (\Throwable $e) {
            return null;
        }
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

    private function normalizeTime(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('H:i', $value)->format('H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function normalizeDecimal($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private function nullableInt(Request $request, string $field): ?int
    {
        return $request->filled($field) || $request->input($field) === '0'
            ? (int) $request->input($field)
            : null;
    }

    private function nullableDecimal(Request $request, string $field): ?float
    {
        return $request->filled($field) || $request->input($field) === '0' || $request->input($field) === '0.0'
            ? (float) $request->input($field)
            : null;
    }

    private function syncCoffWohlSlabs(Category $category, array $slabs): void
    {
        foreach ($slabs as $slab) {
            if (!is_array($slab)) {
                continue;
            }

            $fromTime = $this->normalizeTime($slab['from_time'] ?? null);
            $toTime = $this->normalizeTime($slab['to_time'] ?? null);
            $creditDays = $this->normalizeDecimal($slab['credit_days'] ?? null);

            if ($fromTime || $toTime || $creditDays !== null) {
                CoffAgainstWoHlSlab::create([
                    'category_id' => $category->id,
                    'from_time' => $fromTime,
                    'to_time' => $toTime,
                    'credit_days' => $creditDays,
                ]);
            }
        }
    }

    /**
     * Get category data for logging
     */
    protected function getCategoryData($category)
    {
        if (!$category) {
            return null;
        }

        return [
            'id' => $category->id,
            'name' => $category->name,
            'code' => $category->code,
            'email' => $category->email,
            'status' => $category->status,
            'status_text' => $category->status == 1 ? 'Active' : 'Inactive',
            'location_id' => $category->location_id,
            'company_id' => $category->company_id,
            'single_punch_allowed_present' => $category->single_punch_allowed_present ?? false,
            'single_punch_allowed_half_day' => $category->single_punch_allowed_half_day ?? false,
            'is_week_off_paid' => $category->is_week_off_paid ?? false,
            'is_holiday_paid' => $category->is_holiday_paid ?? false,
            'is_eligible_for_c_off' => $category->is_eligible_for_c_off ?? false,
            'is_deleted' => $category->is_deleted ?? false,
            'created_at' => $category->created_at ? $category->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $category->updated_at ? $category->updated_at->format('Y-m-d H:i:s') : null,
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
     * Get overtime slabs data for logging
     */
    protected function getOvertimeSlabsData($slabs)
    {
        if (!$slabs || $slabs->isEmpty()) {
            return [];
        }

        return $slabs->map(function ($slab) {
            return [
                'id' => $slab->id,
                'value_from' => $slab->value_from,
                'value_to' => $slab->value_to,
                'head_value' => $slab->head_value,
                'decimal_value' => $slab->decimal_value,
            ];
        })->toArray();
    }

    /**
     * Get C-Off slabs data for logging
     */
    protected function getCoffSlabsData($slabs)
    {
        if (!$slabs || $slabs->isEmpty()) {
            return [];
        }

        return $slabs->map(function ($slab) {
            return [
                'id' => $slab->id,
                'from_time' => $slab->from_time,
                'to_time' => $slab->to_time,
                'credit_days' => $slab->credit_days,
            ];
        })->toArray();
    }
}
