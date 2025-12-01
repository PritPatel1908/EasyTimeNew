<?php

namespace Database\Seeders;

use App\Models\FinancialYear;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FinancialYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentMonth = Carbon::today()->month;
        $currentYear = Carbon::today()->year;

        if ($currentMonth >= 4) { // April onward is a new financial year
            // Current FY: Apr current year to Mar next year
            $startDate = Carbon::createFromDate($currentYear, 4, 1);
            $endDate = Carbon::createFromDate($currentYear + 1, 3, 31);
        } else {
            // Current FY: Apr previous year to Mar current year
            $startDate = Carbon::createFromDate($currentYear - 1, 4, 1);
            $endDate = Carbon::createFromDate($currentYear, 3, 31);
        }

        FinancialYear::create([
            'code' => 'FY' . $startDate->format('y') . '-' .  $endDate->format('y'),
            'name' => 'Financial Year ' . $startDate->format('y') . '-' . $endDate->format('y'),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
        ]);
    }
}
