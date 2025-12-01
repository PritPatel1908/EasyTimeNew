<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => 'Indian@123',
            'location_id' => '1',
            'company_id' => '1',
            'department_id' => '1',
            'sub_department_id' => '1',
            'code' => 'SUPER1',
            'fname' => 'Super',
            'lname' => 'Admin',
            'Card' => 'SUPER ADMIN CARD',
            'user_type' => 'employee',
            'status' => 'active',
            'dob' => '19-08-2004',
            'join_date' => '01-08-2024',
            'data_policy_id' => '1',
            'shift_id' => '1',
            'late_coming_rule_id' => '1',
            'early_going_rule_id' => '1',
            'half_day_rule_id' => '1',
            'absent_rule_id' => '1',
            'overtime_rule_id' => '1',
            'gender' => 'male',
        ]);
    }
}
