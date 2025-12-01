<?php

namespace Database\Seeders;

use App\Models\AbsentRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AbsentRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AbsentRule::create([
            'code' => 'Default Absent Rule',
            'description' => 'Default Absent Rule Description',
            'late_coming_minutes' => '10',
            'work_hr_less_than_minutes' => '200',
            'no_of_late' => '3',
            'consecutive_late_coming' => '3',
            'ignore_month_end_late' => true,
            'early_going_minutes' => '10',
            'no_of_early' => '3',
            'consecutive_early_going' => '3',
            'ignore_month_end_early' => true
        ]);
    }
}
