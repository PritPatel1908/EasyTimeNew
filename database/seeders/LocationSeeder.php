<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create([
            'name' => 'Default Location 1',
            'code' => 'Default Location 1',
        ]);

        Location::create([
            'name' => 'Default Location 2',
            'code' => 'Default Location 2',
        ]);
    }
}
