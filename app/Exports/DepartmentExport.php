<?php

namespace App\Exports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DepartmentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }

        return Department::with(['locations', 'companies', 'createdBy', 'updatedBy'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Name',
            'Code',
            'Email',
            'Status',
            'Locations (Code/Name)',
            'Companies (Code/Name)',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    /**
     * @param mixed $department
     * @return array
     */
    public function map($department): array
    {
        // Get locations with code or name
        $locations = $department->locations->map(function ($location) {
            return $location->code ?? $location->name;
        })->implode(', ');

        // Get companies with code or name
        $companies = $department->companies->map(function ($company) {
            return $company->code ?? $company->name;
        })->implode(', ');

        // Get created by name or code
        $createdBy = '';
        if ($department->createdBy) {
            $createdBy = $department->createdBy->code ?? $department->createdBy->name;
        }

        // Get updated by name or code
        $updatedBy = '';
        if ($department->updatedBy) {
            $updatedBy = $department->updatedBy->code ?? $department->updatedBy->name;
        }

        return [
            $department->name,
            $department->code,
            $department->email ?? '-',
            $department->status == 1 ? 'Active' : 'Inactive',
            $locations ?: '-',
            $companies ?: '-',
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $department->created_at ? $department->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '4F46E5',
                    ],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 30,
            'D' => 12,
            'E' => 40,
            'F' => 40,
            'G' => 25,
            'H' => 25,
            'I' => 20,
        ];
    }
}
