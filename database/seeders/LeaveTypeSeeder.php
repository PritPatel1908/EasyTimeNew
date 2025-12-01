<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveType::create([
            'code' => 'SL',
            'description' => 'Leave Type Is SL',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'CL',
            'description' => 'Leave Type Is CL',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'PL',
            'description' => 'Leave Type Is PL',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'CO',
            'description' => 'Leave Type Is CO',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'OL',
            'description' => 'Leave Type Is OL',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'LWP',
            'description' => 'Leave Type Is LWP',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'L1',
            'description' => 'Leave Type Is L1',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'L2',
            'description' => 'Leave Type Is L2',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'L3',
            'description' => 'Leave Type Is L3',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'L4',
            'description' => 'Leave Type Is L4',
            'location_id' => '1'
        ]);

        LeaveType::create([
            'code' => 'L5',
            'description' => 'Leave Type Is L5',
            'location_id' => '1'
        ]);
    }
}
