<?php

namespace Database\Seeders;

use App\Models\LeaveReason;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveReason::create([
            'leave_reason' => 'Personal',
            'status' => true,
        ]);

        LeaveReason::create([
            'leave_reason' => 'Family Function	',
            'status' => true,
        ]);
    }
}
