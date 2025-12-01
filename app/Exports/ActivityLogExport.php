<?php

namespace App\Exports;

use App\Models\ActivityLog;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ActivityLogExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = ActivityLog::with(['causer', 'subject']);

        // Apply date range filter if provided
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Log Name',
            'Description',
            'Event',
            'Subject Type',
            'Subject ID',
            'Causer (User)',
            'Causer Type',
            'Causer ID',
            'Properties',
            'Created At',
        ];
    }

    /**
     * @param mixed $activityLog
     * @return array
     */
    public function map($activityLog): array
    {
        // Get causer name
        $causerName = '-';
        if ($activityLog->causer) {
            if (method_exists($activityLog->causer, 'name')) {
                $causerName = $activityLog->causer->name;
            } elseif (method_exists($activityLog->causer, 'code')) {
                $causerName = $activityLog->causer->code;
            } elseif (method_exists($activityLog->causer, 'email')) {
                $causerName = $activityLog->causer->email;
            }
        }

        // Get properties as readable string
        $properties = '-';
        if ($activityLog->properties && is_array($activityLog->properties) && count($activityLog->properties) > 0) {
            $properties = json_encode($activityLog->properties, JSON_PRETTY_PRINT);
        }

        return [
            $activityLog->id,
            $activityLog->log_name ?? '-',
            $activityLog->description ?? '-',
            $activityLog->event ?? '-',
            $activityLog->subject_type ?? '-',
            $activityLog->subject_id ?? '-',
            $causerName,
            $activityLog->causer_type ?? '-',
            $activityLog->causer_id ?? '-',
            $properties,
            $activityLog->created_at ? $activityLog->created_at->format('Y-m-d H:i:s') : '-',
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
            'A' => 10,
            'B' => 15,
            'C' => 40,
            'D' => 20,
            'E' => 25,
            'F' => 12,
            'G' => 25,
            'H' => 15,
            'I' => 12,
            'J' => 50,
            'K' => 20,
        ];
    }
}

