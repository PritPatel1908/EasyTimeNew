<?php

namespace Database\Seeders;

use App\Models\LateComingRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LateComingRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LateComingRule::create([
            'code' => 'Default Late Coming Rule',
            'ignore_late_coming_minutes' => '10',
            'description' => 'Default Late Coming Rule Description',
        ]);
    }
}
