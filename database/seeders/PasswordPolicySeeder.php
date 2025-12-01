<?php

namespace Database\Seeders;

use App\Models\PasswordPolicy;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PasswordPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PasswordPolicy::create([
            'policy_name' => 'Default Password Policy',
            'password_expiry_days' => 10,
            'notify_expiry_days' => 5
        ]);
    }
}
