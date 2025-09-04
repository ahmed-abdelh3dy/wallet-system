<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class WatchTheBalance implements ShouldQueue
{
    use Queueable;

   public $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            return;
        }

        Mail::raw('Your balance has dropped below 500 EGP', function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('From Wallet System');
        });
    }
}
