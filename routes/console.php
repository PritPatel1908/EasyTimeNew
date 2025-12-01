<?php

use App\Models\GeneralConfiguration;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Schedule;

Schedule::command('app:process-log-schedule')->withoutOverlapping(1)->everySecond();
Schedule::command('app:process-staging-log-schedule')->dailyAt('00:30');
Schedule::command('app:inactive-emp-visitor-schedule')->everyFourHours();
Schedule::command('app:sync-dms-schedule')->everyFourHours();
if (Schema::hasTable('settings')) {
    $gradeWiseLeaves = Setting::where('key', 'grade_wise_leaves')->first();
    $leaveAccounts = Setting::where('key', 'leave_accounts')->first();
    $transactions = Setting::where('key', 'transactions')->first();

    if (
        $gradeWiseLeaves && $gradeWiseLeaves->value != NULL &&
        $leaveAccounts && $leaveAccounts->value != 0 &&
        $transactions && $transactions->value != 0
    ) {
        Schedule::command('app:create-leave-muster')->dailyAt('00:01');
        Schedule::command('app:carry-forward-leave-balance')->dailyAt('01:01');
        Schedule::command('app:check-leave-balance')->dailyAt('02:01');
    }
}
$att_schedule_time = '00:00';
if (Schema::hasTable('general_configurations')) {
    $config = GeneralConfiguration::where('key', "attendance_schedule_time")->first();
    if ($config) {
        $att_schedule_time = $config->value;
    }
}
Schedule::command('app:daily-attendance')->dailyAt($att_schedule_time);
Schedule::command('app:daily-birthday-check')->dailyAt('00:01');
