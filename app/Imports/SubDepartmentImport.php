<?php

namespace App\Imports;

use App\Models\SubDepartment;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;

class SubDepartmentImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    protected $errors = [];
    protected $successCount = 0;

    public function batchSize(): int
    {
        return 100;
    }
    public function chunkSize(): int
    {
        return 100;
    }

    public function model(array $row)
    {
        try {
            $normalizedRow = [];
            foreach ($row as $key => $value) {
                $normalizedKey = strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', $key)));
                $normalizedRow[$normalizedKey] = $value;
            }

            if (empty($normalizedRow['name']) || empty($normalizedRow['code'])) {
                throw new \Exception('Name and Code are required fields');
            }

            $data = [
                'name' => trim($normalizedRow['name']),
                'code' => trim($normalizedRow['code']),
                'email' => !empty($normalizedRow['email']) ? trim($normalizedRow['email']) : null,
                'status' => isset($normalizedRow['status']) ? (is_numeric($normalizedRow['status']) ? intval($normalizedRow['status']) : (in_array(strtolower($normalizedRow['status']), ['active', '1']) ? 1 : 0)) : 1,
            ];

            $existing = SubDepartment::withTrashed()->where('code', $data['code'])->first();
            if ($existing) {
                $data['updated_by'] = Auth::id();
                $existing->update($data);
                $sd = $existing;
            } else {
                $data['created_by'] = Auth::id();
                $sd = SubDepartment::create($data);
            }

            if (isset($normalizedRow['departments']) && !empty($normalizedRow['departments'])) {
                $deptCodesOrNames = array_map('trim', explode(',', $normalizedRow['departments']));
                $deptIds = [];
                foreach ($deptCodesOrNames as $codeOrName) {
                    if (!$codeOrName) {
                        continue;
                    }
                    $dept = Department::where('code', $codeOrName)->orWhere('name', $codeOrName)->first();
                    if ($dept) {
                        $deptIds[] = $dept->id;
                    }
                }
                $sd->update(['department_id' => !empty($deptIds) ? array_values($deptIds) : null]);
            }

            $this->successCount++;
            return $sd;
        } catch (\Exception $e) {
            $this->errors[] = ['row' => $row, 'error' => $e->getMessage()];
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'status' => 'nullable|string',
            'departments' => 'nullable|string',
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
