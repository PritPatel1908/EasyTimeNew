<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class CompanyImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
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

            // Get company data
            $companyData = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'email' => !empty($normalizedRow['email']) ? trim($normalizedRow['email']) : null,
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Check if company already exists by code (including soft deleted ones)
            $existingCompany = Company::withoutGlobalScope('notDeleted')->where('code', $companyData['code'])->first();

            if ($existingCompany) {
                // Update existing company
                $companyData['updated_by'] = Auth::id();
                $existingCompany->update($companyData);
                $company = $existingCompany;
            } else {
                // Create new company
                $companyData['created_by'] = Auth::id();
                $company = Company::create($companyData);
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
                    $company->locations()->sync($locationIds);

                    // Also sync in location_companies table
                    foreach ($locationIds as $locationId) {
                        $location = Location::find($locationId);
                        if ($location) {
                            $location->companies()->syncWithoutDetaching([$company->id]);
                        }
                    }
                }
            }

            $this->successCount++;
            return $company;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Company import error:', [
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

