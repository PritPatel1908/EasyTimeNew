<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PasswordHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //copy all userpasswords to password_histories
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            if ($user->password != null) {
                $passwordHistory = new \App\Models\PasswordHistory();
                $passwordHistory->user_id = $user->id;
                $passwordHistory->password = $user->password;
                $passwordHistory->save();
            }
        }
    }
}
