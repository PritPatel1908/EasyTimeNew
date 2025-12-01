<?php

namespace App\Exports;

use App\Models\Unit;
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

class UnitExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return Unit::with(['locations', 'createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }

        return Unit::with(['locations', 'createdBy', 'updatedBy'])->get();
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
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    /**
     * @param mixed $unit
     * @return array
     */
    public function map($unit): array
    {
        // Get locations with code or name
        $locations = $unit->locations->map(function ($location) {
            return $location->code ?? $location->name;
        })->implode(', ');

        // Get created by name or code
        $createdBy = '';
        if ($unit->createdBy) {
            $createdBy = $unit->createdBy->code ?? $unit->createdBy->name;
        }

        // Get updated by name or code
        $updatedBy = '';
        if ($unit->updatedBy) {
            $updatedBy = $unit->updatedBy->code ?? $unit->updatedBy->name;
        }

        return [
            $unit->name,
            $unit->code,
            $unit->email ?? '-',
            $unit->status == 1 ? 'Active' : 'Inactive',
            $locations ?: '-',
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $unit->created_at ? $unit->created_at->format('Y-m-d H:i:s') : '-',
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
            'F' => 25,
            'G' => 25,
            'H' => 20,
        ];
    }
}
