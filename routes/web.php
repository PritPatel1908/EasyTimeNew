<?php

use Carbon\Carbon;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use App\Filament\Extras\InfoPage;
use App\Filament\Pages\AboutPage;
use App\Http\Middleware\UserLogger;
use App\Filament\Pages\TimeCardView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Str;

Route::get('/csv-preview', function (Request $request) {
    $filePath = public_path(Crypt::decryptString($request->query('file_path')));

    if (!file_exists($filePath)) {
        abort(404, 'CSV file not found.');
    }

    $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
    $fileType = strtolower($fileExtension);

    if ($fileType === 'csv') {
        $csvContent = file_get_contents($filePath);
        $rows = array_map('str_getcsv', explode("\n", $csvContent));
    } elseif ($fileType === 'xlsx') {
        $rows = [];
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        foreach ($worksheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];

            foreach ($cellIterator as $cell) {
                $rowData[] = $cell->getValue();
            }

            $rows[] = $rowData;
        }
    } else {
        abort(400, 'Unsupported file type. Only CSV and XLSX are supported.');
    }

    return view('file-preview', [
        'rows' => $rows,
        'fileType' => $fileType,
        'fileName' => basename($filePath)
    ]);
})->name('file_preview');

Route::get('/attendance/{month}', function ($month) {
    // Validate authenticated user
    if (!Auth::check()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $user = Auth::user();
    $year = substr($month, 0, 4);
    $monthNum = substr($month, 5, 2);

    $startDate = Carbon::create($year, $monthNum, 1)->startOfDay();
    $endDate = now()->month == $monthNum ? now() : Carbon::create($year, $monthNum)->endOfMonth();

    // Get attendance records for the user
    $attendance = \App\Models\Attendance::where('user_id', $user->id)
        ->whereBetween('date', [$startDate, $endDate])
        ->get(['date', 'status_id']);

    // Get all status masters with their colors
    $statuses = \App\Models\StatusMaster::select(['id', 'code'])->get();

    return response()->json([
        'attendance' => $attendance,
        'statuses' => $statuses
    ]);
})->middleware('auth:sanctum');

// Common routes
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    } else {
        return redirect('/logout');
    }
});

// Dashboard route
Route::get('/dashboard', function () {
    if (Auth::check()) {
        return view('dashboard');
    } else {
        return redirect('/logout');
    }
})->middleware('auth')->name('dashboard');

// Cloudflare RUM endpoint (mock for local development)
Route::any('/cdn-cgi/rum', function (Request $request) {
    // Mock endpoint for Cloudflare RUM data
    // In production, this would be handled by Cloudflare
    return response()->json(['status' => 'ok'], 200);
});

// Authentication routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::any('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Locations
Route::get('/locations', [App\Http\Controllers\LocationController::class, 'index'])->name('locations');
Route::get('/locations/create', [App\Http\Controllers\LocationController::class, 'create'])->name('locations.create');
Route::get('/locations/{id}/clone', [App\Http\Controllers\LocationController::class, 'clone'])->name('locations.clone');
Route::post('/locations', [App\Http\Controllers\LocationController::class, 'store'])->name('locations.store');
Route::get('/locations/{id}', [App\Http\Controllers\LocationController::class, 'show'])->name('locations.show');
Route::get('/locations/{id}/edit', [App\Http\Controllers\LocationController::class, 'edit'])->name('locations.edit');
Route::put('/locations/{id}', [App\Http\Controllers\LocationController::class, 'update'])->name('locations.update');
Route::delete('/locations/{id}', [App\Http\Controllers\LocationController::class, 'destroy'])->name('locations.destroy');
Route::post('/locations/{id}/restore', [App\Http\Controllers\LocationController::class, 'restore'])->name('locations.restore');
Route::get('/locations/{id}/check-dependencies', [App\Http\Controllers\LocationController::class, 'checkDependencies'])->name('locations.check-dependencies');
Route::post('/locations/{id}/permanent-delete', [App\Http\Controllers\LocationController::class, 'permanentDelete'])->name('locations.permanent-delete');

// Location Import/Export
Route::post('/locations/import', [App\Http\Controllers\LocationController::class, 'import'])->name('locations.import');
Route::get('/locations/export/excel', [App\Http\Controllers\LocationController::class, 'exportExcel'])->name('locations.export.excel');
Route::get('/locations/export/pdf', [App\Http\Controllers\LocationController::class, 'exportPdf'])->name('locations.export.pdf');
Route::get('/locations/sample/download', [App\Http\Controllers\LocationController::class, 'downloadSample'])->name('locations.sample.download');

// Companies
Route::get('/companies', [App\Http\Controllers\CompanyController::class, 'index'])->name('companies');
Route::get('/companies/create', [App\Http\Controllers\CompanyController::class, 'create'])->name('companies.create');
Route::get('/companies/{id}/clone', [App\Http\Controllers\CompanyController::class, 'clone'])->name('companies.clone');
Route::post('/companies', [App\Http\Controllers\CompanyController::class, 'store'])->name('companies.store');
Route::get('/companies/{id}', [App\Http\Controllers\CompanyController::class, 'show'])->name('companies.show');
Route::get('/companies/{id}/edit', [App\Http\Controllers\CompanyController::class, 'edit'])->name('companies.edit');
Route::put('/companies/{id}', [App\Http\Controllers\CompanyController::class, 'update'])->name('companies.update');
Route::delete('/companies/{id}', [App\Http\Controllers\CompanyController::class, 'destroy'])->name('companies.destroy');
Route::post('/companies/{id}/restore', [App\Http\Controllers\CompanyController::class, 'restore'])->name('companies.restore');
Route::get('/companies/{id}/check-dependencies', [App\Http\Controllers\CompanyController::class, 'checkDependencies'])->name('companies.check-dependencies');
Route::post('/companies/{id}/permanent-delete', [App\Http\Controllers\CompanyController::class, 'permanentDelete'])->name('companies.permanent-delete');

// Company Import/Export
Route::post('/companies/import', [App\Http\Controllers\CompanyController::class, 'import'])->name('companies.import');
Route::get('/companies/export/excel', [App\Http\Controllers\CompanyController::class, 'exportExcel'])->name('companies.export.excel');
Route::get('/companies/export/pdf', [App\Http\Controllers\CompanyController::class, 'exportPdf'])->name('companies.export.pdf');
Route::get('/companies/sample/download', [App\Http\Controllers\CompanyController::class, 'downloadSample'])->name('companies.sample.download');

// Absent Rules
Route::get('/absent-rules', [App\Http\Controllers\AbsentRuleController::class, 'index'])->name('absent-rules');
Route::get('/absent-rules/create', [App\Http\Controllers\AbsentRuleController::class, 'create'])->name('absent-rules.create');
Route::get('/absent-rules/{id}/clone', [App\Http\Controllers\AbsentRuleController::class, 'clone'])->name('absent-rules.clone');
Route::post('/absent-rules', [App\Http\Controllers\AbsentRuleController::class, 'store'])->name('absent-rules.store');
Route::get('/absent-rules/{id}', [App\Http\Controllers\AbsentRuleController::class, 'show'])->name('absent-rules.show');
Route::get('/absent-rules/{id}/edit', [App\Http\Controllers\AbsentRuleController::class, 'edit'])->name('absent-rules.edit');
Route::put('/absent-rules/{id}', [App\Http\Controllers\AbsentRuleController::class, 'update'])->name('absent-rules.update');
Route::delete('/absent-rules/{id}', [App\Http\Controllers\AbsentRuleController::class, 'destroy'])->name('absent-rules.destroy');
Route::post('/absent-rules/{id}/restore', [App\Http\Controllers\AbsentRuleController::class, 'restore'])->name('absent-rules.restore');
Route::get('/absent-rules/{id}/check-dependencies', [App\Http\Controllers\AbsentRuleController::class, 'checkDependencies'])->name('absent-rules.check-dependencies');
Route::post('/absent-rules/{id}/permanent-delete', [App\Http\Controllers\AbsentRuleController::class, 'permanentDelete'])->name('absent-rules.permanent-delete');

// Absent Rule Import/Export
Route::post('/absent-rules/import', [App\Http\Controllers\AbsentRuleController::class, 'import'])->name('absent-rules.import');
Route::get('/absent-rules/export/excel', [App\Http\Controllers\AbsentRuleController::class, 'exportExcel'])->name('absent-rules.export.excel');
Route::get('/absent-rules/export/pdf', [App\Http\Controllers\AbsentRuleController::class, 'exportPdf'])->name('absent-rules.export.pdf');
Route::get('/absent-rules/sample/download', [App\Http\Controllers\AbsentRuleController::class, 'downloadSample'])->name('absent-rules.sample.download');

// Holidays
Route::get('/holidays', [App\Http\Controllers\HolidayController::class, 'index'])->name('holidays');
Route::get('/holidays/create', [App\Http\Controllers\HolidayController::class, 'create'])->name('holidays.create');
Route::get('/holidays/{id}/clone', [App\Http\Controllers\HolidayController::class, 'clone'])->name('holidays.clone');
Route::post('/holidays', [App\Http\Controllers\HolidayController::class, 'store'])->name('holidays.store');
Route::get('/holidays/{id}', [App\Http\Controllers\HolidayController::class, 'show'])->name('holidays.show');
Route::get('/holidays/{id}/edit', [App\Http\Controllers\HolidayController::class, 'edit'])->name('holidays.edit');
Route::put('/holidays/{id}', [App\Http\Controllers\HolidayController::class, 'update'])->name('holidays.update');
Route::delete('/holidays/{id}', [App\Http\Controllers\HolidayController::class, 'destroy'])->name('holidays.destroy');
Route::post('/holidays/{id}/restore', [App\Http\Controllers\HolidayController::class, 'restore'])->name('holidays.restore');
Route::get('/holidays/{id}/check-dependencies', [App\Http\Controllers\HolidayController::class, 'checkDependencies'])->name('holidays.check-dependencies');
Route::post('/holidays/{id}/permanent-delete', [App\Http\Controllers\HolidayController::class, 'permanentDelete'])->name('holidays.permanent-delete');

// Holiday Import/Export
Route::post('/holidays/import', [App\Http\Controllers\HolidayController::class, 'import'])->name('holidays.import');
Route::get('/holidays/export/excel', [App\Http\Controllers\HolidayController::class, 'exportExcel'])->name('holidays.export.excel');
Route::get('/holidays/export/pdf', [App\Http\Controllers\HolidayController::class, 'exportPdf'])->name('holidays.export.pdf');
Route::get('/holidays/sample/download', [App\Http\Controllers\HolidayController::class, 'downloadSample'])->name('holidays.sample.download');

// Sub-Departments
Route::get('/sub-departments', [App\Http\Controllers\SubDepartmentController::class, 'index'])->name('sub-departments');
Route::get('/sub-departments/create', [App\Http\Controllers\SubDepartmentController::class, 'create'])->name('sub-departments.create');
Route::get('/sub-departments/{id}/clone', [App\Http\Controllers\SubDepartmentController::class, 'clone'])->name('sub-departments.clone');
Route::post('/sub-departments', [App\Http\Controllers\SubDepartmentController::class, 'store'])->name('sub-departments.store');
Route::get('/sub-departments/{id}', [App\Http\Controllers\SubDepartmentController::class, 'show'])->name('sub-departments.show');
Route::get('/sub-departments/{id}/edit', [App\Http\Controllers\SubDepartmentController::class, 'edit'])->name('sub-departments.edit');
Route::put('/sub-departments/{id}', [App\Http\Controllers\SubDepartmentController::class, 'update'])->name('sub-departments.update');
Route::delete('/sub-departments/{id}', [App\Http\Controllers\SubDepartmentController::class, 'destroy'])->name('sub-departments.destroy');
Route::post('/sub-departments/{id}/restore', [App\Http\Controllers\SubDepartmentController::class, 'restore'])->name('sub-departments.restore');
Route::post('/sub-departments/{id}/toggle-status', [App\Http\Controllers\SubDepartmentController::class, 'toggleStatus'])->name('sub-departments.toggle-status');
Route::get('/sub-departments/{id}/check-dependencies', [App\Http\Controllers\SubDepartmentController::class, 'checkDependencies'])->name('sub-departments.check-dependencies');
Route::post('/sub-departments/{id}/permanent-delete', [App\Http\Controllers\SubDepartmentController::class, 'permanentDelete'])->name('sub-departments.permanent-delete');

// Sub-Department Import/Export
Route::post('/sub-departments/import', [App\Http\Controllers\SubDepartmentController::class, 'import'])->name('sub-departments.import');
Route::get('/sub-departments/export/excel', [App\Http\Controllers\SubDepartmentController::class, 'exportExcel'])->name('sub-departments.export.excel');
Route::get('/sub-departments/export/pdf', [App\Http\Controllers\SubDepartmentController::class, 'exportPdf'])->name('sub-departments.export.pdf');
Route::get('/sub-departments/sample/download', [App\Http\Controllers\SubDepartmentController::class, 'downloadSample'])->name('sub-departments.sample.download');

// Departments
Route::get('/departments', [App\Http\Controllers\DepartmentController::class, 'index'])->name('departments');
Route::get('/departments/create', [App\Http\Controllers\DepartmentController::class, 'create'])->name('departments.create');
Route::get('/departments/{id}/clone', [App\Http\Controllers\DepartmentController::class, 'clone'])->name('departments.clone');
Route::post('/departments', [App\Http\Controllers\DepartmentController::class, 'store'])->name('departments.store');
Route::get('/departments/{id}', [App\Http\Controllers\DepartmentController::class, 'show'])->name('departments.show');
Route::get('/departments/{id}/edit', [App\Http\Controllers\DepartmentController::class, 'edit'])->name('departments.edit');
Route::put('/departments/{id}', [App\Http\Controllers\DepartmentController::class, 'update'])->name('departments.update');
Route::delete('/departments/{id}', [App\Http\Controllers\DepartmentController::class, 'destroy'])->name('departments.destroy');
Route::post('/departments/{id}/restore', [App\Http\Controllers\DepartmentController::class, 'restore'])->name('departments.restore');
Route::get('/departments/{id}/check-dependencies', [App\Http\Controllers\DepartmentController::class, 'checkDependencies'])->name('departments.check-dependencies');
Route::post('/departments/{id}/permanent-delete', [App\Http\Controllers\DepartmentController::class, 'permanentDelete'])->name('departments.permanent-delete');

// Department Import/Export
Route::post('/departments/import', [App\Http\Controllers\DepartmentController::class, 'import'])->name('departments.import');
Route::get('/departments/export/excel', [App\Http\Controllers\DepartmentController::class, 'exportExcel'])->name('departments.export.excel');
Route::get('/departments/export/pdf', [App\Http\Controllers\DepartmentController::class, 'exportPdf'])->name('departments.export.pdf');
Route::get('/departments/sample/download', [App\Http\Controllers\DepartmentController::class, 'downloadSample'])->name('departments.sample.download');

Route::get('/shift-rotations', [App\Http\Controllers\ShiftRotationController::class, 'index'])->name('shift-rotations');
Route::get('/shift-rotations/create', [App\Http\Controllers\ShiftRotationController::class, 'create'])->name('shift-rotations.create');
Route::get('/shift-rotations/{id}/clone', [App\Http\Controllers\ShiftRotationController::class, 'clone'])->name('shift-rotations.clone');
Route::post('/shift-rotations', [App\Http\Controllers\ShiftRotationController::class, 'store'])->name('shift-rotations.store');
Route::get('/shift-rotations/{id}', [App\Http\Controllers\ShiftRotationController::class, 'show'])->name('shift-rotations.show');
Route::get('/shift-rotations/{id}/edit', [App\Http\Controllers\ShiftRotationController::class, 'edit'])->name('shift-rotations.edit');
Route::put('/shift-rotations/{id}', [App\Http\Controllers\ShiftRotationController::class, 'update'])->name('shift-rotations.update');
Route::delete('/shift-rotations/{id}', [App\Http\Controllers\ShiftRotationController::class, 'destroy'])->name('shift-rotations.destroy');
Route::post('/shift-rotations/{id}/restore', [App\Http\Controllers\ShiftRotationController::class, 'restore'])->name('shift-rotations.restore');
Route::get('/shift-rotations/{id}/check-dependencies', [App\Http\Controllers\ShiftRotationController::class, 'checkDependencies'])->name('shift-rotations.check-dependencies');
Route::post('/shift-rotations/{id}/permanent-delete', [App\Http\Controllers\ShiftRotationController::class, 'permanentDelete'])->name('shift-rotations.permanent-delete');

Route::get('/shifts', [App\Http\Controllers\ShiftController::class, 'index'])->name('shifts');
Route::get('/shifts/create', [App\Http\Controllers\ShiftController::class, 'create'])->name('shifts.create');
Route::get('/shifts/{id}/clone', [App\Http\Controllers\ShiftController::class, 'clone'])->name('shifts.clone');
Route::post('/shifts', [App\Http\Controllers\ShiftController::class, 'store'])->name('shifts.store');
Route::get('/shifts/{id}', [App\Http\Controllers\ShiftController::class, 'show'])->name('shifts.show');
Route::get('/shifts/{id}/edit', [App\Http\Controllers\ShiftController::class, 'edit'])->name('shifts.edit');
Route::put('/shifts/{id}', [App\Http\Controllers\ShiftController::class, 'update'])->name('shifts.update');
Route::delete('/shifts/{id}', [App\Http\Controllers\ShiftController::class, 'destroy'])->name('shifts.destroy');
Route::post('/shifts/{id}/restore', [App\Http\Controllers\ShiftController::class, 'restore'])->name('shifts.restore');
Route::get('/shifts/{id}/check-dependencies', [App\Http\Controllers\ShiftController::class, 'checkDependencies'])->name('shifts.check-dependencies');
Route::post('/shifts/{id}/permanent-delete', [App\Http\Controllers\ShiftController::class, 'permanentDelete'])->name('shifts.permanent-delete');
Route::post('/shifts/import', [App\Http\Controllers\ShiftController::class, 'import'])->name('shifts.import');
Route::get('/shifts/export/excel', [App\Http\Controllers\ShiftController::class, 'exportExcel'])->name('shifts.export.excel');
Route::get('/shifts/export/pdf', [App\Http\Controllers\ShiftController::class, 'exportPdf'])->name('shifts.export.pdf');
Route::get('/shifts/sample/download', [App\Http\Controllers\ShiftController::class, 'downloadSample'])->name('shifts.sample.download');

// Half Day Rules
Route::get('/half-day-rules', [App\Http\Controllers\HalfDayRuleController::class, 'index'])->name('half-day-rules');
Route::get('/half-day-rules/create', [App\Http\Controllers\HalfDayRuleController::class, 'create'])->name('half-day-rules.create');
Route::get('/half-day-rules/{id}/clone', [App\Http\Controllers\HalfDayRuleController::class, 'clone'])->name('half-day-rules.clone');
Route::post('/half-day-rules', [App\Http\Controllers\HalfDayRuleController::class, 'store'])->name('half-day-rules.store');
Route::get('/half-day-rules/{id}', [App\Http\Controllers\HalfDayRuleController::class, 'show'])->name('half-day-rules.show');
Route::get('/half-day-rules/{id}/edit', [App\Http\Controllers\HalfDayRuleController::class, 'edit'])->name('half-day-rules.edit');
Route::put('/half-day-rules/{id}', [App\Http\Controllers\HalfDayRuleController::class, 'update'])->name('half-day-rules.update');
Route::delete('/half-day-rules/{id}', [App\Http\Controllers\HalfDayRuleController::class, 'destroy'])->name('half-day-rules.destroy');
Route::post('/half-day-rules/{id}/restore', [App\Http\Controllers\HalfDayRuleController::class, 'restore'])->name('half-day-rules.restore');
Route::get('/half-day-rules/{id}/check-dependencies', [App\Http\Controllers\HalfDayRuleController::class, 'checkDependencies'])->name('half-day-rules.check-dependencies');
Route::post('/half-day-rules/{id}/permanent-delete', [App\Http\Controllers\HalfDayRuleController::class, 'permanentDelete'])->name('half-day-rules.permanent-delete');
Route::post('/half-day-rules/import', [App\Http\Controllers\HalfDayRuleController::class, 'import'])->name('half-day-rules.import');
Route::get('/half-day-rules/export/excel', [App\Http\Controllers\HalfDayRuleController::class, 'exportExcel'])->name('half-day-rules.export.excel');
Route::get('/half-day-rules/export/pdf', [App\Http\Controllers\HalfDayRuleController::class, 'exportPdf'])->name('half-day-rules.export.pdf');
Route::get('/half-day-rules/sample/download', [App\Http\Controllers\HalfDayRuleController::class, 'downloadSample'])->name('half-day-rules.sample.download');

// Designations
Route::get('/designations', [App\Http\Controllers\DesignationController::class, 'index'])->name('designations');
Route::get('/designations/create', [App\Http\Controllers\DesignationController::class, 'create'])->name('designations.create');
Route::get('/designations/{id}/clone', [App\Http\Controllers\DesignationController::class, 'clone'])->name('designations.clone');
Route::post('/designations', [App\Http\Controllers\DesignationController::class, 'store'])->name('designations.store');
Route::get('/designations/{id}', [App\Http\Controllers\DesignationController::class, 'show'])->name('designations.show');
Route::get('/designations/{id}/edit', [App\Http\Controllers\DesignationController::class, 'edit'])->name('designations.edit');
Route::put('/designations/{id}', [App\Http\Controllers\DesignationController::class, 'update'])->name('designations.update');
Route::delete('/designations/{id}', [App\Http\Controllers\DesignationController::class, 'destroy'])->name('designations.destroy');
Route::post('/designations/{id}/restore', [App\Http\Controllers\DesignationController::class, 'restore'])->name('designations.restore');
Route::get('/designations/{id}/check-dependencies', [App\Http\Controllers\DesignationController::class, 'checkDependencies'])->name('designations.check-dependencies');
Route::post('/designations/{id}/permanent-delete', [App\Http\Controllers\DesignationController::class, 'permanentDelete'])->name('designations.permanent-delete');

// Designation Import/Export
Route::post('/designations/import', [App\Http\Controllers\DesignationController::class, 'import'])->name('designations.import');
Route::get('/designations/export/excel', [App\Http\Controllers\DesignationController::class, 'exportExcel'])->name('designations.export.excel');
Route::get('/designations/export/pdf', [App\Http\Controllers\DesignationController::class, 'exportPdf'])->name('designations.export.pdf');
Route::get('/designations/sample/download', [App\Http\Controllers\DesignationController::class, 'downloadSample'])->name('designations.sample.download');

// Categories
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories');
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])->name('categories.create');
Route::get('/categories/{id}/clone', [App\Http\Controllers\CategoryController::class, 'clone'])->name('categories.clone');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{id}/edit', [App\Http\Controllers\CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
Route::post('/categories/{id}/restore', [App\Http\Controllers\CategoryController::class, 'restore'])->name('categories.restore');
Route::get('/categories/{id}/check-dependencies', [App\Http\Controllers\CategoryController::class, 'checkDependencies'])->name('categories.check-dependencies');
Route::post('/categories/{id}/permanent-delete', [App\Http\Controllers\CategoryController::class, 'permanentDelete'])->name('categories.permanent-delete');

// Category Import/Export
Route::post('/categories/import', [App\Http\Controllers\CategoryController::class, 'import'])->name('categories.import');
Route::get('/categories/export/excel', [App\Http\Controllers\CategoryController::class, 'exportExcel'])->name('categories.export.excel');
Route::get('/categories/export/pdf', [App\Http\Controllers\CategoryController::class, 'exportPdf'])->name('categories.export.pdf');
Route::get('/categories/sample/download', [App\Http\Controllers\CategoryController::class, 'downloadSample'])->name('categories.sample.download');

// Financial Years
Route::get('/financial_years', [App\Http\Controllers\FinancialYearController::class, 'index'])->name('financial_years');
Route::get('/financial_years/create', [App\Http\Controllers\FinancialYearController::class, 'create'])->name('financial_years.create');
Route::get('/financial_years/{id}/clone', [App\Http\Controllers\FinancialYearController::class, 'clone'])->name('financial_years.clone');
Route::post('/financial_years', [App\Http\Controllers\FinancialYearController::class, 'store'])->name('financial_years.store');
Route::get('/financial_years/{id}', [App\Http\Controllers\FinancialYearController::class, 'show'])->name('financial_years.show');
Route::get('/financial_years/{id}/edit', [App\Http\Controllers\FinancialYearController::class, 'edit'])->name('financial_years.edit');
Route::put('/financial_years/{id}', [App\Http\Controllers\FinancialYearController::class, 'update'])->name('financial_years.update');
Route::delete('/financial_years/{id}', [App\Http\Controllers\FinancialYearController::class, 'destroy'])->name('financial_years.destroy');
Route::post('/financial_years/{id}/restore', [App\Http\Controllers\FinancialYearController::class, 'restore'])->name('financial_years.restore');
Route::get('/financial_years/{id}/check-dependencies', [App\Http\Controllers\FinancialYearController::class, 'checkDependencies'])->name('financial_years.check-dependencies');
Route::post('/financial_years/{id}/permanent-delete', [App\Http\Controllers\FinancialYearController::class, 'permanentDelete'])->name('financial_years.permanent-delete');
Route::post('/financial_years/{id}/start', [App\Http\Controllers\FinancialYearController::class, 'start'])->name('financial_years.start');
Route::post('/financial_years/{id}/close', [App\Http\Controllers\FinancialYearController::class, 'close'])->name('financial_years.close');

// Units (Mills)
Route::get('/units', [App\Http\Controllers\UnitController::class, 'index'])->name('units');
Route::get('/units/create', [App\Http\Controllers\UnitController::class, 'create'])->name('units.create');
Route::get('/units/{id}/clone', [App\Http\Controllers\UnitController::class, 'clone'])->name('units.clone');
Route::post('/units', [App\Http\Controllers\UnitController::class, 'store'])->name('units.store');
Route::get('/units/{id}', [App\Http\Controllers\UnitController::class, 'show'])->name('units.show');
Route::get('/units/{id}/edit', [App\Http\Controllers\UnitController::class, 'edit'])->name('units.edit');
Route::put('/units/{id}', [App\Http\Controllers\UnitController::class, 'update'])->name('units.update');
Route::delete('/units/{id}', [App\Http\Controllers\UnitController::class, 'destroy'])->name('units.destroy');
Route::post('/units/{id}/restore', [App\Http\Controllers\UnitController::class, 'restore'])->name('units.restore');
Route::get('/units/{id}/check-dependencies', [App\Http\Controllers\UnitController::class, 'checkDependencies'])->name('units.check-dependencies');
Route::post('/units/{id}/permanent-delete', [App\Http\Controllers\UnitController::class, 'permanentDelete'])->name('units.permanent-delete');

// Unit Import/Export
Route::post('/units/import', [App\Http\Controllers\UnitController::class, 'import'])->name('units.import');
Route::get('/units/export/excel', [App\Http\Controllers\UnitController::class, 'exportExcel'])->name('units.export.excel');
Route::get('/units/export/pdf', [App\Http\Controllers\UnitController::class, 'exportPdf'])->name('units.export.pdf');
Route::get('/units/sample/download', [App\Http\Controllers\UnitController::class, 'downloadSample'])->name('units.sample.download');

// Activity Logs (Audit Log)
Route::get('/activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs');
Route::get('/activity-logs/export/excel', [App\Http\Controllers\ActivityLogController::class, 'exportExcel'])->name('activity-logs.export.excel');
