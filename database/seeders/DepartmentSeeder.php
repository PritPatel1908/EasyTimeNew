<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Location;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $department = Department::create([
            'name' => 'Default Department 1',
            'code' => 'Default Department 1',
        ]);

        // Attach to location and company if they exist
        if (Location::find(1)) {
            $department->locations()->attach(1);
        }
        if (Company::find(1)) {
            $department->companies()->attach(1);
        }

        $department1 = Department::create([
            'name' => 'Default Department 2',
            'code' => 'Default Department 2',
        ]);

        // Attach to location and company if they exist
        if (Location::find(2)) {
            $department1->locations()->attach(2);
        }
        if (Company::find(2)) {
            $department1->companies()->attach(2);
        }
    }
}
