<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Enums\BasedOnEnumn;
use Illuminate\Support\Str;
use App\Models\LeaveAccount;
use App\Models\StatusMaster;
use App\Models\StatusMuster;
use App\Helpers\GeneralHelper;
use Illuminate\Console\Command;
use App\Jobs\CreditDebitBalance;
use App\Models\LeaveCheckMuster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\CarryForwardLeaveBalance as JobsCarryForwardLeaveBalance;

class CarryForwardLeaveBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:carry-forward-leave-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Carry Forward Leave Balance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::where('id', '!=', 1)->where('left_date', null)->where('is_inactive', false)->get();
        if ($users->count() > 0) {
            foreach ($users as $user) {
                JobsCarryForwardLeaveBalance::dispatch($user)->onQueue('processing');
            }
        } else {
            Log::channel('attprocess')->debug("No users found");
        }
    }
}
