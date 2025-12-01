<?php

namespace App\Exports;

use App\Models\Designation;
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

class DesignationExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return Designation::with(['createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }

        return Designation::with(['createdBy', 'updatedBy'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Name',
            'Code',
            'Status',
            'Locations (Code/Name)',
            'Companies (Code/Name)',
            'Categories (Code/Name)',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    /**
     * @param mixed $designation
     * @return array
     */
    public function map($designation): array
    {
        // Get locations with code or name
        $locations = '';
        if ($designation->location_id && is_array($designation->location_id)) {
            $locationModels = \App\Models\Location::whereIn('id', $designation->location_id)->get();
            $locations = $locationModels->map(function ($location) {
                return $location->code ?? $location->name;
            })->implode(', ');
        }

        // Get companies with code or name
        $companies = '';
        if ($designation->company_id && is_array($designation->company_id)) {
            $companyModels = \App\Models\Company::whereIn('id', $designation->company_id)->get();
            $companies = $companyModels->map(function ($company) {
                return $company->code ?? $company->name;
            })->implode(', ');
        }

        // Get categories with code or name
        $categories = '';
        if ($designation->category_id && is_array($designation->category_id)) {
            $categoryModels = \App\Models\Category::whereIn('id', $designation->category_id)->get();
            $categories = $categoryModels->map(function ($category) {
                return $category->code ?? $category->name;
            })->implode(', ');
        }

        // Get created by name or code
        $createdBy = '';
        if ($designation->createdBy) {
            $createdBy = $designation->createdBy->code ?? $designation->createdBy->name;
        }

        // Get updated by name or code
        $updatedBy = '';
        if ($designation->updatedBy) {
            $updatedBy = $designation->updatedBy->code ?? $designation->updatedBy->name;
        }

        return [
            $designation->name,
            $designation->code,
            $designation->status == 1 ? 'Active' : 'Inactive',
            $locations ?: '-',
            $companies ?: '-',
            $categories ?: '-',
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $designation->created_at ? $designation->created_at->format('Y-m-d H:i:s') : '-',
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
            'C' => 12,
            'D' => 40,
            'E' => 40,
            'F' => 40,
            'G' => 25,
            'H' => 25,
            'I' => 20,
        ];
    }
}

