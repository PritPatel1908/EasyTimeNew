<?php

namespace App\Imports;

use App\Models\Holiday;
use App\Models\Location;
use App\Models\Category;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class HolidayImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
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
            if (empty($normalizedRow['name']) || empty($normalizedRow['date'])) {
                throw new \Exception('Name and Date are required fields');
            }

            // Get holiday data
            $holidayData = [
                'name' => trim($normalizedRow['name']),
                'date' => trim($normalizedRow['date']),
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Check if holiday already exists by name and date (including soft deleted ones)
            $existingHoliday = Holiday::withoutGlobalScope('notDeleted')
                ->where('name', $holidayData['name'])
                ->where('date', $holidayData['date'])
                ->first();

            if ($existingHoliday) {
                // Update existing holiday
                $holidayData['updated_by'] = Auth::id();
                $existingHoliday->update($holidayData);
                $holiday = $existingHoliday;
            } else {
                // Create new holiday
                $holidayData['created_by'] = Auth::id();
                $holiday = Holiday::create($holidayData);
            }

            // Handle location relationships
            if (isset($normalizedRow['locations']) && !empty($normalizedRow['locations'])) {
                $locationCodesOrNames = array_map('trim', explode(',', $normalizedRow['locations']));
                $locationIds = [];

                foreach ($locationCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    $location = Location::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($location) {
                        $locationIds[] = $location->id;
                    }
                }

                if (!empty($locationIds)) {
                    $holiday->locations()->sync($locationIds);
                }
            }

            // Handle category relationships
            if (isset($normalizedRow['categories']) && !empty($normalizedRow['categories'])) {
                $categoryCodesOrNames = array_map('trim', explode(',', $normalizedRow['categories']));
                $categoryIds = [];

                foreach ($categoryCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    $category = Category::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($category) {
                        $categoryIds[] = $category->id;
                    }
                }

                if (!empty($categoryIds)) {
                    $holiday->categories()->sync($categoryIds);
                }
            }

            // Handle shift relationships
            if (isset($normalizedRow['shifts']) && !empty($normalizedRow['shifts'])) {
                $shiftCodesOrNames = array_map('trim', explode(',', $normalizedRow['shifts']));
                $shiftIds = [];

                foreach ($shiftCodesOrNames as $codeOrName) {
                    if (empty($codeOrName)) {
                        continue;
                    }
                    $shift = Shift::where('code', $codeOrName)
                        ->orWhere('name', $codeOrName)
                        ->first();
                    if ($shift) {
                        $shiftIds[] = $shift->id;
                    }
                }

                if (!empty($shiftIds)) {
                    $holiday->shifts()->sync($shiftIds);
                }
            }

            $this->successCount++;
            return $holiday;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Holiday import error:', [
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
            'date' => 'required|date',
            'status' => 'nullable|string',
            'locations' => 'nullable|string',
            'categories' => 'nullable|string',
            'shifts' => 'nullable|string',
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

