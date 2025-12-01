<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'key' => 'top_naviagation',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'change_passwords',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'max_gap_btwn_prv_in_and_curtt_out',
            'value' => '18:00'
        ]);

        Setting::create([
            'key' => 'locations',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'companies',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'departments',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'sub_departments',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'categories',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'sub_categories',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'designations',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'grades',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'units',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'bus_routes',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'areas',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'machines',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'document_type_masters',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'approvals',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'approval_status_details',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'roles',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'data_policies',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'password_policies',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'users',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'announcements',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'shifts',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'shift_rotations',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'shift_changes',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'shift_change_applications',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'week_off_changes',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'week_off_swaps',
            'value' => '1'
        ]);


        Setting::create([
            'key' => 'week_off_swap_applications',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'week_off_change_applications',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'half_day_rules',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'absent_rules',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'early_going_rules',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'late_coming_rules',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'over_time_rules',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'manual_punches',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'manual_punch_applications',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'manual_attendances',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'manual_attendance_applications',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'holidays',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'financial_years',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'leave_types',
            'value' => 1,
        ]);

        Setting::create([
            'key' => 'leave_reasons',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'leave_applications',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'short_leave_applications',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'grade_wise_leaves',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'coffs',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'out_duties',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'leave_accounts',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'leave_account_details',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'manual_leave_balances',
            'value' => 1
        ]);

        Setting::create([
            'key' => 'transactions',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'daily_reports',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'monthly_reports',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'yearly_reports',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'audits',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'attendance_logs',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'attendances',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'timecards',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'dms_settings',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'settings',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'general_configurations',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'email_configurations',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'status_masters',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'week_off_change_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'week_off_swap_application_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'shift_change_application_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'manual_punch_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'manual_attendance_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'leave_application_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'short_leave_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'coff_requires_approval',
            'value' => '1'
        ]);

        Setting::create([
            'key' => 'od_requires_approval',
            'value' => '1'
        ]);
    }
}
