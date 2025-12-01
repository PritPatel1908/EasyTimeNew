<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designation = Designation::create([
            'name' => 'Default Designation',
            'code' => 'Default Designation',
            'location_id' => '1',
            'company_id' => '1',
            'category_id' => '1',
        ]);
    }
}
