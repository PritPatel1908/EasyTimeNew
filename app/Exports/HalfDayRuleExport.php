<?php

namespace App\Exports;

use App\Models\HalfDayRule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HalfDayRuleExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        $query = HalfDayRule::with(['createdBy', 'updatedBy']);

        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            $query->whereIn('id', $this->selectedIds);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Code',
            'Description',
            'Status',
            'Single Punch Allowed',
            'Late Coming (Minutes)',
            'Work Hours Less Than (Minutes)',
            'No. of Late',
            'Consecutive Late Coming',
            'Ignore Month End Late',
            'Early Going (Minutes)',
            'No. of Early',
            'Consecutive Early Going',
            'Ignore Month End Early',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    public function map($halfDayRule): array
    {
        $createdBy = $halfDayRule->createdBy ? ($halfDayRule->createdBy->code ?? $halfDayRule->createdBy->name) : '-';
        $updatedBy = $halfDayRule->updatedBy ? ($halfDayRule->updatedBy->code ?? $halfDayRule->updatedBy->name) : '-';

        return [
            $halfDayRule->code,
            $halfDayRule->description ?? '-',
            $halfDayRule->status == 1 ? 'Active' : 'Inactive',
            $halfDayRule->single_punch_allowed ? 'Yes' : 'No',
            $halfDayRule->late_coming_minutes ?? 0,
            $halfDayRule->work_hr_less_than_minutes ?? 0,
            $halfDayRule->no_of_late ?? '-',
            $halfDayRule->consecutive_late_coming ?? '-',
            $halfDayRule->ignore_month_end_late ? 'Yes' : 'No',
            $halfDayRule->early_going_minutes ?? 0,
            $halfDayRule->no_of_early ?? '-',
            $halfDayRule->consecutive_early_going ?? '-',
            $halfDayRule->ignore_month_end_early ?? '-',
            $createdBy,
            $updatedBy,
            $halfDayRule->created_at ? $halfDayRule->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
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

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 30,
            'C' => 12,
            'D' => 20,
            'E' => 25,
            'F' => 30,
            'G' => 15,
            'H' => 25,
            'I' => 20,
            'J' => 25,
            'K' => 15,
            'L' => 25,
            'M' => 20,
            'N' => 25,
            'O' => 25,
            'P' => 20,
        ];
    }
}

