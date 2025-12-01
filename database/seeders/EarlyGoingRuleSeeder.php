<?php

namespace Database\Seeders;

use App\Models\EarlyGoingRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EarlyGoingRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EarlyGoingRule::create([
            'code' => 'Default Early Going Rule',
            'ignore_early_going_minutes' => '10',
            'description' => 'Default Early Going Rule Description',
        ]);
    }
}
