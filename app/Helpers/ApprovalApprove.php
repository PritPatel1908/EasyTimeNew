<?php

namespace App\Helpers;

use Carbon\Carbon;
use App\Models\User;
use App\Jobs\ApproveOd;
use App\Jobs\ActivityLog;
use App\Jobs\ApproveCoff;
use App\Models\Attendance;
use App\Models\DmsSetting;
use App\Models\ShiftMuster;
use Jenssegers\Agent\Agent;
use App\Models\LeaveAccount;
use App\Models\StatusMaster;
use App\Models\StatusMuster;
use App\Models\AttendanceLog;
use App\Jobs\CreateShiftMuster;
use App\Jobs\CreateWeekOffSwap;
use Filament\Infolists\Infolist;
use App\Jobs\CreateWeekOffMuster;
use Illuminate\Support\Facades\Log;
use App\Jobs\ApproveUserManualPunch;
use App\Jobs\ApproveUserShiftChange;
use App\Jobs\ApproveLeaveApplication;
use App\Jobs\ApproveUserWeekOffChange;
use Filament\Infolists\Components\Group;
use App\Jobs\ApproveUserManualAttendance;
use App\Jobs\ApproveShortLeaveApplication;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\TextEntry;

class ApprovalApprove
{
    public static function infolist(Infolist $infolist)
    {
        $record = $infolist->getRecord();
        if (get_class($record) === "App\Models\ShiftChangeApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            CreateShiftMuster::dispatch($record)->onQueue('processing');

            $users = $record->Users()->pluck('user_id')->toArray();
            foreach ($users as $user_id) {
                $user = User::find($user_id);
                $user->shifts()->delete();
            }

            foreach ($users as $user_id) {
                $user = User::find($user_id);
                $user->shift_type = $record->shift_type;
                $user->save();
                if ($record->shift_type == 'auto') {
                    $user->shifts()->sync($record->shifts()->pluck('shift_id'));
                } elseif ($record->shift_type == 'rotational') {
                    $user->shift_rotation_id = $record->shift_rotation->id;
                    $user->save();
                } else {
                    $user->shifts()->sync($record->shifts()->pluck('shift_id'));
                }
            }
        } elseif (get_class($record) === "App\Models\WeekOffChangeApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            CreateWeekOffMuster::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\WeekOffSwapApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            CreateWeekOffSwap::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\ManualPunchApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveUserManualPunch::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\ManualAttendanceApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveUserManualAttendance::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\LeaveApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveLeaveApplication::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\ShortLeaveApplication") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveShortLeaveApplication::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\Coff") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveCoff::dispatch($record)->onQueue('processing');
        } elseif (get_class($record) === "App\Models\OutDuty") {
            // $old_record = [];
            // $agent = new Agent();
            // $browser = $agent->browser() . ' ' . $agent->version($agent->browser());
            // $os = $agent->platform();
            // $new_record = [
            //     'ip' => request()->ip(),
            //     'browser' => $os . " > " . $browser,
            //     'approval_request_type' => get_class($record),
            //     'status' => "approved",
            //     'approved_by' => auth()->user()->name . "(" . auth()->user()->code . ")",
            // ];
            // ActivityLog::dispatch(auth()->user(), $record, $old_record, $new_record, 'approved')->onQueue('processing');

            ApproveOd::dispatch($record)->onQueue('processing');
        } else {
        }
    }
}
