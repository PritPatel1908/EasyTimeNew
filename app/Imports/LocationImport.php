<?php

namespace App\Imports;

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

class LocationImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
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

            // Get location data
            $locationData = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'email' => !empty($normalizedRow['email']) ? trim($normalizedRow['email']) : null,
                'latitude' => isset($normalizedRow['latitude']) && $normalizedRow['latitude'] !== '' && is_numeric($normalizedRow['latitude']) ? floatval($normalizedRow['latitude']) : null,
                'longitude' => isset($normalizedRow['longitude']) && $normalizedRow['longitude'] !== '' && is_numeric($normalizedRow['longitude']) ? floatval($normalizedRow['longitude']) : null,
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Check if location already exists by code (including soft deleted ones)
            $existingLocation = Location::withoutGlobalScope('notDeleted')->where('code', $locationData['code'])->first();

            if ($existingLocation) {
                // Update existing location
                $locationData['updated_by'] = Auth::id();
                $existingLocation->update($locationData);
                $location = $existingLocation;
            } else {
                // Create new location
                $locationData['created_by'] = Auth::id();
                $location = Location::create($locationData);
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
                    $location->companies()->sync($companyIds);

                    // Also sync in company_locations table
                    foreach ($companyIds as $companyId) {
                        $company = Company::find($companyId);
                        if ($company) {
                            $company->locations()->syncWithoutDetaching([$location->id]);
                        }
                    }
                }
            }

            $this->successCount++;
            return $location;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Location import error:', [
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
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'nullable|string',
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
