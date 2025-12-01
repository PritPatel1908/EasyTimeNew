<?php

namespace App\Imports;

use App\Models\Department;
use App\Models\Location;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class DepartmentImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    protected $errors = [];
    protected $successCount = 0;

    /**
     * @return int
     */
    public function batchSize(): int
    {
        return 100;
    }

    /**
     * @return int
     */
    public function chunkSize(): int
    {
        return 100;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            // Normalize array keys to handle different header formats
            $normalizedRow = [];
            foreach ($row as $key => $value) {
                $normalizedKey = strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', $key)));
                $normalizedRow[$normalizedKey] = $value;
            }

            // Validate required fields
            if (empty($normalizedRow['name']) || empty($normalizedRow['code'])) {
                throw new \Exception('Name and Code are required fields');
            }

            // Get department data
            $departmentData = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'email' => !empty($normalizedRow['email']) ? trim($normalizedRow['email']) : null,
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Check if department already exists by code (including soft deleted ones)
            $existingDepartment = Department::withoutGlobalScope('notDeleted')->where('code', $departmentData['code'])->first();

            if ($existingDepartment) {
                // Update existing department
                $departmentData['updated_by'] = Auth::id();
                $existingDepartment->update($departmentData);
                $department = $existingDepartment;
            } else {
                // Create new department
                $departmentData['created_by'] = Auth::id();
                $department = Department::create($departmentData);
            }

            // Handle location relationships
            if (isset($normalizedRow['locations']) && !empty($normalizedRow['locations'])) {
                // Locations can be comma-separated codes or names
                $locationCodesOrNames = array_map('trim', explode(',', $normalizedRow['locations']));
                $locationIds = [];

                foreach ($locationCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    // Try to find by code first, then by name
                    $location = Location::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($location) {
                        $locationIds[] = $location->id;
                    }
                }

                if (!empty($locationIds)) {
                    $department->locations()->sync($locationIds);
                }
            }

            // Handle company relationships
            if (isset($normalizedRow['companies']) && !empty($normalizedRow['companies'])) {
                // Companies can be comma-separated codes or names
                $companyCodesOrNames = array_map('trim', explode(',', $normalizedRow['companies']));
                $companyIds = [];

                foreach ($companyCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    // Try to find by code first, then by name
                    $company = Company::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($company) {
                        $companyIds[] = $company->id;
                    }
                }

                if (!empty($companyIds)) {
                    $department->companies()->sync($companyIds);
                }
            }

            $this->successCount++;
            return $department;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Department import error:', [
                'error' => $e->getMessage(),
                'row' => $row
            ]);
            $this->errors[] = [
                'row' => $row,
                'error' => $e->getMessage()
            ];
            return null;
        }
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'status' => 'nullable|string',
            'locations' => 'nullable|string',
            'companies' => 'nullable|string',
        ];
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }
}
