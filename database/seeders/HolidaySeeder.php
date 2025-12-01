<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holiday = Holiday::create([
            'name' => 'Uttarayan',
            'date' => '2025-01-14',
        ]);

        $holiday->locations()->sync([1, 2]);
        $holiday->categories()->sync([1, 2]);
        $holiday->shifts()->sync([1]);
    }
}
