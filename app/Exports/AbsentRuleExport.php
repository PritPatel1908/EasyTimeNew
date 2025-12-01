<?php

namespace App\Exports;

use App\Models\AbsentRule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsentRuleExport implements FromCollection, WithHeadings, WithMapping
{
    protected $selectedIds;

    public function __construct($selectedIds = null)
    {
        $this->selectedIds = $selectedIds;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->selectedIds && !empty($this->selectedIds)) {
            return AbsentRule::with(['createdBy', 'updatedBy'])
                ->whereIn('id', $this->selectedIds)
                ->get();
        } else {
            return AbsentRule::with(['createdBy', 'updatedBy'])->get();
        }
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Code',
            'Description',
            'Work Hr Less Than (Minutes)',
            'Allow Single Punch',
            'Late Coming Minutes',
            'No. of Late',
            'Consecutive Late Coming',
            'Ignore Month End Late',
            'Early Going Minutes',
            'No. of Early',
            'Consecutive Early Going',
            'Ignore Month End Early',
            'Status',
            'Created By',
            'Created Date',
            'Updated By',
            'Updated Date',
        ];
    }

    /**
     * @param mixed $absentRule
     * @return array
     */
    public function map($absentRule): array
    {
        return [
            $absentRule->code,
            $absentRule->description ?? '',
            $absentRule->work_hr_less_than_minutes ?? 0,
            $absentRule->allow_single_punch ? 'Yes' : 'No',
            $absentRule->late_coming_minutes ?? '',
            $absentRule->no_of_late ?? '',
            $absentRule->consecutive_late_coming ?? '',
            $absentRule->ignore_month_end_late ? 'Yes' : 'No',
            $absentRule->early_going_minutes ?? '',
            $absentRule->no_of_early ?? '',
            $absentRule->consecutive_early_going ?? '',
            $absentRule->ignore_month_end_early ? 'Yes' : 'No',
            $absentRule->status == 1 ? 'Active' : 'Inactive',
            $absentRule->createdBy ? $absentRule->createdBy->name : '',
            $absentRule->created_at ? $absentRule->created_at->format('Y-m-d H:i:s') : '',
            $absentRule->updatedBy ? $absentRule->updatedBy->name : '',
            $absentRule->updated_at ? $absentRule->updated_at->format('Y-m-d H:i:s') : '',
        ];
    }
}

