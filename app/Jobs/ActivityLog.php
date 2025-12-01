<?php

namespace App\Jobs;

use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Broadcasting\ShouldBeUnique;

class ActivityLog implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $authUser;
    public $user;
    public $old;
    public $new;
    public $eventLog;

    /**
     * Create a new job instance.
     */
    public function __construct($authUser, $user, $old, $new, $eventLog)
    {
        $this->authUser = $authUser;
        $this->user = $user;
        $this->old = $old;
        $this->new = $new;
        $this->eventLog = $eventLog;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        activity()
            ->causedBy($this->authUser)
            ->performedOn($this->user)
            ->withProperties([
                'old' => $this->old,
                'attributes' => $this->new,
            ])
            ->event($this->eventLog)
            ->log($this->eventLog);
    }
}
