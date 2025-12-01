<?php

namespace App\Imports;

use App\Models\HalfDayRule;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class HalfDayRuleImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    protected $successCount = 0;
    protected $errors = [];

    public function model(array $row)
    {
        try {
            // Normalize column names (handle different case variations)
            $code = $this->getValue($row, ['code', 'Code', 'CODE']);
            $description = $this->getValue($row, ['description', 'Description', 'DESCRIPTION']);
            $status = $this->getValue($row, ['status', 'Status', 'STATUS']);
            $singlePunchAllowed = $this->getValue($row, ['single_punch_allowed', 'single punch allowed', 'Single Punch Allowed']);
            $lateComingMinutes = $this->getValue($row, ['late_coming_minutes', 'late coming minutes', 'Late Coming (Minutes)']);
            $workHrLessThanMinutes = $this->getValue($row, ['work_hr_less_than_minutes', 'work hr less than minutes', 'Work Hours Less Than (Minutes)']);
            $noOfLate = $this->getValue($row, ['no_of_late', 'no of late', 'No. of Late']);
            $consecutiveLateComing = $this->getValue($row, ['consecutive_late_coming', 'consecutive late coming', 'Consecutive Late Coming']);
            $ignoreMonthEndLate = $this->getValue($row, ['ignore_month_end_late', 'ignore month end late', 'Ignore Month End Late']);
            $earlyGoingMinutes = $this->getValue($row, ['early_going_minutes', 'early going minutes', 'Early Going (Minutes)']);
            $noOfEarly = $this->getValue($row, ['no_of_early', 'no of early', 'No. of Early']);
            $consecutiveEarlyGoing = $this->getValue($row, ['consecutive_early_going', 'consecutive early going', 'Consecutive Early Going']);
            $ignoreMonthEndEarly = $this->getValue($row, ['ignore_month_end_early', 'ignore month end early', 'Ignore Month End Early']);

            // Check if code already exists
            if (HalfDayRule::where('code', $code)->exists()) {
                $this->errors[] = [
                    'error' => "Half Day Rule with code '{$code}' already exists.",
                    'row' => $row
                ];
                return null;
            }

            // Convert status
            $statusValue = 1;
            if (is_string($status)) {
                $status = strtolower(trim($status));
                if (in_array($status, ['0', 'inactive', 'false', 'no'])) {
                    $statusValue = 0;
                }
            } elseif ($status === 0 || $status === false) {
                $statusValue = 0;
            }

            // Convert boolean values
            $singlePunchAllowedValue = $this->convertToBoolean($singlePunchAllowed);
            $ignoreMonthEndLateValue = $this->convertToBoolean($ignoreMonthEndLate);

            $halfDayRule = HalfDayRule::create([
                'code' => $code,
                'description' => $description ?? null,
                'status' => $statusValue,
                'single_punch_allowed' => $singlePunchAllowedValue,
                'late_coming_minutes' => $lateComingMinutes ?? 0,
                'work_hr_less_than_minutes' => $workHrLessThanMinutes ?? 0,
                'no_of_late' => $noOfLate ? (float)$noOfLate : null,
                'consecutive_late_coming' => $consecutiveLateComing ? (int)$consecutiveLateComing : null,
                'ignore_month_end_late' => $ignoreMonthEndLateValue,
                'early_going_minutes' => $earlyGoingMinutes ?? 0,
                'no_of_early' => $noOfEarly ? (float)$noOfEarly : null,
                'consecutive_early_going' => $consecutiveEarlyGoing ? (float)$consecutiveEarlyGoing : null,
                'ignore_month_end_early' => $ignoreMonthEndEarly ? (float)$ignoreMonthEndEarly : null,
                'is_deleted' => false,
                'created_by' => Auth::id(),
            ]);

            $this->successCount++;
            return $halfDayRule;
        } catch (\Exception $e) {
            $this->errors[] = [
                'error' => 'Error importing row: ' . $e->getMessage(),
                'row' => $row
            ];
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'code' => ['required'],
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->errors[] = [
                'error' => implode(', ', $failure->errors()),
                'row' => $failure->values()
            ];
        }
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    protected function getValue(array $row, array $keys)
    {
        foreach ($keys as $key) {
            if (isset($row[$key])) {
                $value = $row[$key];
                return $value !== null && $value !== '' ? $value : null;
            }
        }
        return null;
    }

    protected function convertToBoolean($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_numeric($value)) {
            return (bool)$value;
        }
        if (is_string($value)) {
            $value = strtolower(trim($value));
            return in_array($value, ['1', 'yes', 'true', 'y', 'on']);
        }
        return false;
    }
}

