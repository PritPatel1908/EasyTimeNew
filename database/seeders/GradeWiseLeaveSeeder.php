<?php

namespace Database\Seeders;

use App\Models\GradeWiseLeave;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GradeWiseLeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grade_wise_leave = GradeWiseLeave::create([
            'name' => 'Annual Leave',
            'financial_year_id' => 1,
            'is_monthly' => true,
        ]);

        if ($grade_wise_leave->is_monthly) {
            $grade_wise_leave->grade_wise_monthly_leave_details()->create([
                'grade_wise_leave_id' => $grade_wise_leave->id,
                'leave_type_id' => 3,
                'allow_c_f' => true,
                'increment' => 2,
                'proportionate' => 1,
                'allow_leave_encashment' => true,
                'count_weekly_off_as_present' => true,
                'count_holiday_as_present' => true,
                'start_credit' => 1,
                'credit_after_days' => 0,
                'start_use_based_on' => 1,
                'start_use_after_days' => 6,
                'allow_sandwich' => true,
                'sandwich_leave_id' => 6,
                'allow_backdate_leave' => true,
                'backdate_day_limit' => 2,
                'allow_advance_leave' => true,
                'advance_day_limit' => 4,
                'max_accumulation' => 20,
                'is_paid' => true,
                'allow_negative_balance' => true,
                'negative_balance' => -1
            ]);

            $grade_wise_leave->grade_wise_monthly_leave_details()->create([
                'grade_wise_leave_id' => $grade_wise_leave->id,
                'leave_type_id' => 6,
                'allow_c_f' => true,
                'increment' => 4,
                'proportionate' => 1,
                'count_weekly_off_as_present' => true,
                'count_holiday_as_present' => true,
                'start_credit' => 1,
                'credit_after_days' => 0,
                'start_use_based_on' => 1,
                'allow_leave_encashment' => false,
                'allow_leave_lapse' => true,
                'start_use_after_days' => 6,
                'allow_sandwich' => true,
                'sandwich_leave_id' => 3,
                'allow_backdate_leave' => true,
                'backdate_day_limit' => 2,
                'allow_advance_leave' => true,
                'advance_day_limit' => 4,
                'max_accumulation' => 20,
                'is_paid' => true,
                'allow_negative_balance' => true,
                'negative_balance' => -1
            ]);
        } else {
            $grade_wise_leave->grade_wise_yearly_leave_details()->create([
                'grade_wise_leave_id' => $grade_wise_leave->id,
                'leave_type_id' => 3,
                'eligible' => 12,
                'allow_c_f' => true,
                'allow_leave_encashment' => true,
                'opening' => 1,
                'based_on' => 1,
                'allow_sandwich' => true,
                'sandwich_leave_id' => 3,
                'min_utilization' => 5,
                'max_accumulation' => 30,
                'is_paid' => true,
                'allow_negative_balance' => true,
                'negative_balance' => -1
            ]);
        }
    }
}
