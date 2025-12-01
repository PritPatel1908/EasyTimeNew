<?php

namespace Database\Seeders;

use App\Models\OvertimeRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OverTimeRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $overtimerule = OvertimeRule::create([
            'code' => 'Default OverTime Rule',
            'ignore_early_come' => true,
            'ignore_late_come' => true,
            'ignore_early_come_minutes' => '00:30',
            'ignore_late_come_minutes' => '00:30',
            'description' => 'Default OverTime Rule Description',
        ]);

        $overtimerule->overtime_slabs()->create([
            'value_from' => '00:00',
            'value_to' => '01:00',
            'head_value' => '00:00',
            'overtime_rule_id' => $overtimerule->id,
        ]);

        $overtimerule->overtime_slabs()->create([
            'value_from' => '01:00',
            'value_to' => '02:00',
            'head_value' => '01:00',
            'overtime_rule_id' => $overtimerule->id,
        ]);

        $overtimerule->overtime_slabs()->create([
            'value_from' => '02:00',
            'value_to' => '03:00',
            'head_value' => '02:00',
            'overtime_rule_id' => $overtimerule->id,
        ]);
    }
}
