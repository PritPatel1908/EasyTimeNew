<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\Location;
use App\Models\Shift;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ShiftImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    protected $errors = [];
    protected $successCount = 0;

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Eloquent\Model[]|null
     */
    public function model(array $row)
    {
        try {
            $normalizedRow = $this->normalizeRow($row);

            if (empty($normalizedRow['name']) || empty($normalizedRow['code'])) {
                throw new \Exception('Name and Code are required fields');
            }

            $status = $this->resolveStatus($normalizedRow['status'] ?? 1);
            $locationIds = $this->resolveEntityIds($normalizedRow['locations'] ?? null, Location::class);
            $companyIds = $this->resolveEntityIds($normalizedRow['companies'] ?? null, Company::class);

            $shiftData = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'status' => $status,
                'location_id' => !empty($locationIds) ? $locationIds : null,
                'company_id' => !empty($companyIds) ? $companyIds : null,
                'in_time' => $this->parseTime($normalizedRow['in_time'] ?? $normalizedRow['intime'] ?? null),
                'out_time' => $this->parseTime($normalizedRow['out_time'] ?? $normalizedRow['outtime'] ?? null),
                'first_half_end_time' => $this->parseTime($normalizedRow['first_half_end_time'] ?? null),
                'second_half_start_time' => $this->parseTime($normalizedRow['second_half_start_time'] ?? null),
                'brack_start_time' => $this->parseTime(
                    $normalizedRow['break_start_time'] ?? $normalizedRow['brack_start_time'] ?? null
                ),
                'brack_end_time' => $this->parseTime(
                    $normalizedRow['break_end_time'] ?? $normalizedRow['brack_end_time'] ?? null
                ),
                'auto_from' => $this->parseTime($normalizedRow['auto_from'] ?? null),
                'auto_to' => $this->parseTime($normalizedRow['auto_to'] ?? null),
                'is_night_shift' => $this->toBoolean($normalizedRow['is_night_shift'] ?? null),
                'set_cutoff' => $this->toBoolean($normalizedRow['set_cutoff'] ?? null),
                'cutoff_time' => $this->parseTime($normalizedRow['cutoff_time'] ?? null),
                'is_deleted' => false,
            ];

            if (!$shiftData['set_cutoff']) {
                $shiftData['cutoff_time'] = null;
            }

            $existingShift = Shift::withoutGlobalScope('notDeleted')
                ->where('code', $shiftData['code'])
                ->first();

            if ($existingShift) {
                $shiftData['updated_by'] = Auth::id();
                $existingShift->update($shiftData);
                $shift = $existingShift;
            } else {
                $shiftData['created_by'] = Auth::id();
                $shift = Shift::create($shiftData);
            }

            $this->successCount++;
            return $shift;
        } catch (\Exception $e) {
            Log::error('Shift import error:', [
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

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'status' => 'nullable|string',
            'locations' => 'nullable|string',
            'companies' => 'nullable|string',
            'in_time' => 'nullable|string',
            'out_time' => 'nullable|string',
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

    protected function normalizeRow(array $row): array
    {
        $normalizedRow = [];

        foreach ($row as $key => $value) {
            $normalizedKey = strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', $key)));
            $normalizedRow[$normalizedKey] = $value;
        }

        return $normalizedRow;
    }

    protected function resolveStatus($value): int
    {
        if (is_numeric($value)) {
            return intval($value) === 1 ? 1 : 0;
        }

        if (is_string($value)) {
            return in_array(strtolower(trim($value)), ['active', '1', 'yes', 'true'], true) ? 1 : 0;
        }

        return 1;
    }

    protected function toBoolean($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return intval($value) === 1;
        }

        if (is_string($value)) {
            return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'y'], true);
        }

        return false;
    }

    protected function parseTime($value): ?string
    {
        if (!$value) {
            return null;
        }

        $value = trim($value);
        $formats = ['H:i', 'H:i:s', 'h:i A', 'h:iA'];

        foreach ($formats as $format) {
            try {
                $time = \Carbon\Carbon::createFromFormat($format, $value);
                return $time->format('H:i:s');
            } catch (\Exception $e) {
                continue;
            }
        }

        return null;
    }

    protected function resolveEntityIds($value, $modelClass): array
    {
        if (empty($value)) {
            return [];
        }

        $items = array_map('trim', explode(',', $value));
        $ids = [];

        foreach ($items as $item) {
            if (empty($item)) {
                continue;
            }

            $entity = $modelClass::where('code', $item)
                ->orWhere('name', $item)
                ->first();

            if ($entity) {
                $ids[] = $entity->id;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }
}

