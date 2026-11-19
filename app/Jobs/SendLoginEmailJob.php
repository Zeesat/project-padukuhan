<?php

namespace App\Jobs;

use App\Mail\UserLoginMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendLoginEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public string $loginTime,
        public string $ipAddress,
        public string $userAgent,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)->send(
            new UserLoginMail(
                $this->user,
                $this->loginTime,
                $this->ipAddress,
                $this->userAgent,
            )
        );
    }
}
