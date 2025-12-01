<?php

namespace Database\Seeders;

use App\Models\LeaveGroup;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LeaveGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveGroup::create(
            [
                'code' => 'Default Leave Group',
                'description' => 'Default Leave Group Description',
                'location_id' => '1',
                'user_id' => '1',
                'leave_type_id' => '1',
            ]
        );
    }
}
