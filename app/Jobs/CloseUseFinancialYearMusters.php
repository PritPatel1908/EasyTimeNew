<?php

namespace App\Jobs;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Attendance;
use App\Models\InOutMuster;
use App\Models\ShiftMuster;
use App\Models\LeaveAccount;
use App\Models\StatusMuster;
use App\Models\AttendanceLog;
use App\Models\FinancialYear;
use App\Models\WeekOffMuster;
use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class CloseUseFinancialYearMusters implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $record;
    protected $authUser;

    /**
     * Create a new job instance.
     */
    public function __construct($record, $authuser)
    {
        $this->record = $record;
        $this->authUser = $authuser;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $userIds = User::where('id', '!=', 1)
            ->where('left_date', null)
            ->where('is_inactive', false)
            ->pluck('id')
            ->toArray();

        $startDate = $this->record->start_date;
        $endDate = $this->record->end_date;

        AttendanceLog::whereIn('user_id', $userIds)
            ->whereBetween('datetime', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('Attendance logs locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);

        Attendance::whereIn('user_id', $userIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('Attendance locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);

        InOutMuster::whereIn('user_id', $userIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('IOut muster locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);

        ShiftMuster::whereIn('user_id', $userIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('Shift muster locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);

        StatusMuster::whereIn('user_id', $userIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('Status muster locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);

        WeekOffMuster::whereIn('user_id', $userIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->update(['is_locked' => true]);

        Log::info('Week off muster locked for financial year', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'user_count' => count($userIds)
        ]);
    }
}
