<?php

namespace App\Imports;

use App\Models\Designation;
use App\Models\Location;
use App\Models\Company;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class DesignationImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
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

            // Get designation data
            $designationData = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Handle location relationships
            $locationIds = [];
            if (isset($normalizedRow['locations']) && !empty($normalizedRow['locations'])) {
                // Locations can be comma-separated codes or names
                $locationCodesOrNames = array_map('trim', explode(',', $normalizedRow['locations']));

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
            }
            $designationData['location_id'] = !empty($locationIds) ? $locationIds : null;

            // Handle company relationships
            $companyIds = [];
            if (isset($normalizedRow['companies']) && !empty($normalizedRow['companies'])) {
                // Companies can be comma-separated codes or names
                $companyCodesOrNames = array_map('trim', explode(',', $normalizedRow['companies']));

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
            }
            $designationData['company_id'] = !empty($companyIds) ? $companyIds : null;

            // Handle category relationships
            $categoryIds = [];
            if (isset($normalizedRow['categories']) && !empty($normalizedRow['categories'])) {
                // Categories can be comma-separated codes or names
                $categoryCodesOrNames = array_map('trim', explode(',', $normalizedRow['categories']));

                foreach ($categoryCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    // Try to find by code first, then by name
                    $category = Category::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($category) {
                        $categoryIds[] = $category->id;
                    }
                }
            }
            $designationData['category_id'] = !empty($categoryIds) ? $categoryIds : null;

            // Check if designation already exists by code (including soft deleted ones)
            $existingDesignation = Designation::withoutGlobalScope('notDeleted')->where('code', $designationData['code'])->first();

            if ($existingDesignation) {
                // Update existing designation
                $designationData['updated_by'] = Auth::id();
                $existingDesignation->update($designationData);
                $designation = $existingDesignation;
            } else {
                // Create new designation
                $designationData['created_by'] = Auth::id();
                $designation = Designation::create($designationData);
            }

            $this->successCount++;
            return $designation;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Designation import error:', [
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
            'status' => 'nullable|string',
            'locations' => 'nullable|string',
            'companies' => 'nullable|string',
            'categories' => 'nullable|string',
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

