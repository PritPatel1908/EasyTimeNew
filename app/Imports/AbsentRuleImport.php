<?php

namespace App\Imports;

use App\Models\AbsentRule;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Log;

class AbsentRuleImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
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
            if (empty($normalizedRow['code'])) {
                throw new \Exception('Code is required');
            }

            // Get absent rule data
            $absentRuleData = [
                'code' => trim($normalizedRow['code']),
                'description' => !empty($normalizedRow['description']) ? trim($normalizedRow['description']) : null,
                'work_hr_less_than_minutes' => isset($normalizedRow['workhrlessthanminutes']) ? intval($normalizedRow['workhrlessthanminutes']) : 0,
                'allow_single_punch' => isset($normalizedRow['allowsinglepunch']) ? (in_array(strtolower($normalizedRow['allowsinglepunch']), ['1', 'true', 'yes']) ? true : false) : false,
                'late_coming_minutes' => !empty($normalizedRow['latecomingminutes']) ? intval($normalizedRow['latecomingminutes']) : null,
                'no_of_late' => !empty($normalizedRow['nooflate']) ? floatval($normalizedRow['nooflate']) : null,
                'consecutive_late_coming' => !empty($normalizedRow['consecutivelatecoming']) ? floatval($normalizedRow['consecutivelatecoming']) : null,
                'ignore_month_end_late' => isset($normalizedRow['ignoremonthendlate']) ? (in_array(strtolower($normalizedRow['ignoremonthendlate']), ['1', 'true', 'yes']) ? true : false) : false,
                'early_going_minutes' => !empty($normalizedRow['earlygoingminutes']) ? intval($normalizedRow['earlygoingminutes']) : null,
                'no_of_early' => !empty($normalizedRow['noofearly']) ? floatval($normalizedRow['noofearly']) : null,
                'consecutive_early_going' => !empty($normalizedRow['consecutiveearlygoing']) ? floatval($normalizedRow['consecutiveearlygoing']) : null,
                'ignore_month_end_early' => isset($normalizedRow['ignoremonthendearly']) ? (in_array(strtolower($normalizedRow['ignoremonthendearly']), ['1', 'true', 'yes']) ? true : false) : false,
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
                'is_deleted' => false,
            ];

            // Check if absent rule already exists by code (including soft deleted ones)
            $existingAbsentRule = AbsentRule::withoutGlobalScope('notDeleted')->where('code', $absentRuleData['code'])->first();

            if ($existingAbsentRule) {
                // Update existing absent rule
                $absentRuleData['updated_by'] = Auth::id();
                $existingAbsentRule->update($absentRuleData);
                $absentRule = $existingAbsentRule;
            } else {
                // Create new absent rule
                $absentRuleData['created_by'] = Auth::id();
                $absentRule = AbsentRule::create($absentRuleData);
            }

            $this->successCount++;
            return $absentRule;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Absent rule import error:', [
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
            'code' => 'required|string|max:255',
            'description' => 'nullable|string',
            'work_hr_less_than_minutes' => 'nullable|integer|min:0',
            'allow_single_punch' => 'nullable|string',
            'late_coming_minutes' => 'nullable|integer|min:0',
            'no_of_late' => 'nullable|numeric|min:0',
            'consecutive_late_coming' => 'nullable|numeric|min:0',
            'ignore_month_end_late' => 'nullable|string',
            'early_going_minutes' => 'nullable|integer|min:0',
            'no_of_early' => 'nullable|numeric|min:0',
            'consecutive_early_going' => 'nullable|numeric|min:0',
            'ignore_month_end_early' => 'nullable|string',
            'status' => 'nullable|string',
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

