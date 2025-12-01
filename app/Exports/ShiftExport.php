<?php

namespace App\Exports;

use App\Models\Company;
use App\Models\Location;
use App\Models\Shift;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ShiftExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    public function collection()
    {
        $query = Shift::with(['createdBy', 'updatedBy']);

        if ($this->selectedIds !== null && is_array($this->selectedIds) && count($this->selectedIds) > 0) {
            $query->whereIn('id', $this->selectedIds);
        }

        $shifts = $query->orderBy('created_at', 'desc')->get();

        return $this->loadDisplayCollections($shifts);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Code',
            'Status',
            'In Time',
            'Out Time',
            'Night Shift',
            'Locations (Code/Name)',
            'Companies (Code/Name)',
            'Created By (Name/Code)',
            'Updated By (Name/Code)',
            'Created Date',
        ];
    }

    public function map($shift): array
    {
        $locations = $shift->locationCollection?->map(function ($location) {
            return $location->code ?? $location->name;
        })->implode(', ') ?? '-';

        $companies = $shift->companyCollection?->map(function ($company) {
            return $company->code ?? $company->name;
        })->implode(', ') ?? '-';

        $createdBy = $shift->createdBy ? ($shift->createdBy->code ?? $shift->createdBy->name) : '-';
        $updatedBy = $shift->updatedBy ? ($shift->updatedBy->code ?? $shift->updatedBy->name) : '-';

        return [
            $shift->name,
            $shift->code,
            $shift->status == 1 ? 'Active' : 'Inactive',
            $shift->in_time ? $shift->in_time->format('H:i') : '-',
            $shift->out_time ? $shift->out_time->format('H:i') : '-',
            $shift->is_night_shift ? 'Yes' : 'No',
            $locations ?: '-',
            $companies ?: '-',
            $createdBy,
            $updatedBy,
            $shift->created_at ? $shift->created_at->format('Y-m-d H:i:s') : '-',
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
            'A' => 25,
            'B' => 15,
            'C' => 12,
            'D' => 12,
            'E' => 12,
            'F' => 15,
            'G' => 35,
            'H' => 35,
            'I' => 25,
            'J' => 25,
            'K' => 20,
        ];
    }

    protected function loadDisplayCollections(Collection $items): Collection
    {
        $locationIds = $items->flatMap(function ($shift) {
            return $this->normalizeIds($shift->location_id);
        })->unique()->filter();

        $companyIds = $items->flatMap(function ($shift) {
            return $this->normalizeIds($shift->company_id);
        })->unique()->filter();

        $locations = $locationIds->isNotEmpty()
            ? Location::whereIn('id', $locationIds)->get()->keyBy('id')
            : collect();

        $companies = $companyIds->isNotEmpty()
            ? Company::whereIn('id', $companyIds)->get()->keyBy('id')
            : collect();

        return $items->map(function ($shift) use ($locations, $companies) {
            $shift->locationCollection = collect($this->normalizeIds($shift->location_id))
                ->map(fn($id) => $locations->get($id))
                ->filter()
                ->values();

            $shift->companyCollection = collect($this->normalizeIds($shift->company_id))
                ->map(fn($id) => $companies->get($id))
                ->filter()
                ->values();

            return $shift;
        });
    }

    protected function normalizeIds($value): array
    {
        if (empty($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_unique(array_filter(array_map('intval', $value))));
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_values(array_unique(array_filter(array_map('intval', $decoded))));
            }
        }

        return [intval($value)];
    }
}

