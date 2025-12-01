<?php

namespace Database\Seeders;

use App\Models\BusRoute;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BusRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $busroute = BusRoute::create([
            'code' => 'Default Bus Route',
            'route' => 'Thaltej 1',
            'number' => 'GJ1-hj-7649',
            'driver' => 'Hariom',
            'location_id' => '1',
        ]);
    }
}
