<?php

namespace App\Exports;

use App\Models\SubDepartment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SubDepartmentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return SubDepartment::with(['department', 'createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }
        return SubDepartment::with(['department', 'createdBy', 'updatedBy'])->get();
    }

    public function headings(): array
    {
        return ['Name', 'Code', 'Email', 'Status', 'Departments (Code/Name)', 'Created By (Name/Code)', 'Updated By (Name/Code)', 'Created Date'];
    }

    public function map($sd): array
    {
        $departments = collect($sd->department_id ?? [])->map(function ($id) use ($sd) {
            $dept = $sd->department()->getQuery()->getModel()::find($id);
            return $dept ? ($dept->code ?? $dept->name) : null;
        })->filter()->implode(', ');

        $createdBy = $sd->createdBy ? ($sd->createdBy->code ?? $sd->createdBy->name) : '';
        $updatedBy = $sd->updatedBy ? ($sd->updatedBy->code ?? $sd->updatedBy->name) : '';

        return [
            $sd->name,
            $sd->code,
            $sd->email ?? '-',
            $sd->status == 1 ? 'Active' : 'Inactive',
            $departments ?: '-',
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $sd->created_at ? $sd->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return ['A' => 25, 'B' => 15, 'C' => 30, 'D' => 12, 'E' => 40, 'F' => 25, 'G' => 25, 'H' => 20];
    }
}
