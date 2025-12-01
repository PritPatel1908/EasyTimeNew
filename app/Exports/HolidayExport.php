<?php

namespace App\Exports;

use App\Models\Holiday;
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

class HolidayExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }

        return Holiday::with(['locations', 'categories', 'shifts', 'createdBy', 'updatedBy'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Name',
            'Date',
            'Status',
            'Locations (Code/Name)',
            'Categories (Code/Name)',
            'Shifts (Code/Name)',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    /**
     * @param mixed $holiday
     * @return array
     */
    public function map($holiday): array
    {
        // Get locations with code or name
        $locations = $holiday->locations->map(function ($location) {
            return $location->code ?? $location->name;
        })->implode(', ');

        // Get categories with code or name
        $categories = $holiday->categories->map(function ($category) {
            return $category->code ?? $category->name;
        })->implode(', ');

        // Get shifts with code or name
        $shifts = $holiday->shifts->map(function ($shift) {
            return $shift->code ?? $shift->name;
        })->implode(', ');

        // Get created by name or code
        $createdBy = '';
        if ($holiday->createdBy) {
            $createdBy = $holiday->createdBy->code ?? $holiday->createdBy->name;
        }

        // Get updated by name or code
        $updatedBy = '';
        if ($holiday->updatedBy) {
            $updatedBy = $holiday->updatedBy->code ?? $holiday->updatedBy->name;
        }

        return [
            $holiday->name,
            $holiday->date ? $holiday->date->format('Y-m-d') : '-',
            $holiday->status == 1 ? 'Active' : 'Inactive',
            $locations ?: '-',
            $categories ?: '-',
            $shifts ?: '-',
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $holiday->created_at ? $holiday->created_at->format('Y-m-d H:i:s') : '-',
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

