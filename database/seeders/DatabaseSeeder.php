<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Company;
use App\Models\Category;
use App\Models\Location;
use App\Models\DataPolicy;
use App\Models\Department;
use App\Models\SubCategory;
use App\Models\SubDepartment;
use App\Models\PasswordPolicy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();d
        $this->call([
            LocationSeeder::class,
            CompanySeeder::class,
            DepartmentSeeder::class,
            //SubDepartmentSeeder::class,
            //CategorySeeder::class,
            //SubCategorySeeder::class,
            //DataPolicySeeder::class,
            //PasswordPolicySeeder::class,
        ]);
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => 'indian@super',
            'code' => 'superadmin',
            // 'password_policy_id' => PasswordPolicy::first()->id,
            'fname' => 'Super',
            'lname' => 'Admin',
            'name' => 'Super Admin',
            // 'data_policy_id' => DataPolicy::first()->id,
            'password_changed_at' => Carbon::now(),
            'location_id' => Location::first()->id,
            'company_id' => Company::first()->id,
            // 'department_id' => Department::first()->id,
            // 'sub_department_id' => SubDepartment::first()->id,
            // 'category_id' => Category::first()->id,
            // 'sub_category_id' => SubCategory::first()->id
        ]);
        // $this->call([
        //     DesignationSeeder::class,
        //     GradeSeeder::class,
        //     UnitSeeder::class,
        //     BusRouteSeeder::class,
        //     SettingSeeder::class,
        //     LeaveTypeSeeder::class,
        //     ShiftSeeder::class,
        //     AbsentRuleSeeder::class,
        //     OverTimeRuleSeeder::class,
        //     LateComingRuleSeeder::class,
        //     HalfDayRuleSeeder::class,
        //     EarlyGoingRuleSeeder::class,
        //     LeaveGroupSeeder::class,
        //     PasswordHistorySeeder::class,
        //     LeaveReasonSeeder::class,
        //     AreaSeeder::class,
        //     HolidaySeeder::class,
        //     ApprovalFlowSeeder::class,
        //     DocumentTypeMasterSeeder::class,
        //     FinancialYearSeeder::class,
        //     GradeWiseLeaveSeeder::class
        // ]);

        // try {
        //     // Use this approach with added verbosity for debugging
        //     Artisan::call('db:seed', [
        //         '--class' => 'Database\\Seeders\\ShieldSeeder',
        //         '--verbose' => true,
        //     ]);
        //     $output = Artisan::output();
        //     Log::info('Shield seeder output: ' . $output);
        // } catch (\Exception $e) {
        //     Log::error('Shield seeder error: ' . $e->getMessage());
        // }
        // Artisan::call('shield:install --fresh -n');
        //Artisan::call('shield:install -n');
    }
}
