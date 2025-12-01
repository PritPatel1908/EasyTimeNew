<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::create([
            'name' => 'Default Company 1',
            'code' => 'Default Company 1',
        ]);

        $company1 = Company::create([
            'name' => 'Default Company 2',
            'code' => 'Default Company 2',
        ]);
    }
}
