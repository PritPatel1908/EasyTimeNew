<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DataPolicy;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DataPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataPolicy::create([
            'code' => 'Default Data Policy',
            'name' => 'Default Data Policy',
        ]);
        // $policy->locations()->sync([1]);
        // $policy->companies()->sync([1]);
        // $policy->departments()->sync([1]);
        // $policy->sub_departments()->sync([1]);
        // $policy->categories()->sync([1]);
        // $policy->sub_categories()->sync([1]);
        // $policy->designations()->sync([1]);
        // $policy->grades()->sync([1]);
        // $policy->units()->sync([1]);
        // $policy->bus_routes()->sync([1]);
    }
}
