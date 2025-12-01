<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class CategoryExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            return Category::with(['createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        }
        return Category::with(['createdBy', 'updatedBy'])->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Code',
            'Email',
            'Locations (Code/Name)',
            'Companies (Code/Name)',
            'Status',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    public function map($category): array
    {
        $createdBy = $category->createdBy ? ($category->createdBy->code ?? $category->createdBy->name) : '-';
        $updatedBy = $category->updatedBy ? ($category->updatedBy->code ?? $category->updatedBy->name) : '-';

        return [
            $category->name,
            $category->code,
            $category->email ?? '-',
            '-',
            '-',
            $category->is_deleted ? 'Deleted' : ($category->status == 1 ? 'Active' : 'Inactive'),
            $createdBy ?: '-',
            $updatedBy ?: '-',
            $category->created_at ? $category->created_at->format('Y-m-d H:i:s') : '-',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 30,
            'D' => 40,
            'E' => 40,
            'F' => 12,
            'G' => 25,
            'H' => 25,
            'I' => 20,
        ];
    }
}


