<?php

namespace App\Jobs;

use App\Mail\EmailVerify;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendEmailVerify implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable,SerializesModels;

    protected $newEmail;

    protected $name;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($newEmail, $name)
    {
        $this->newEmail = $newEmail;
        $this->name = $name;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->newEmail)
            ->later(now()->addSeconds(5), new EmailVerify($this->newEmail, $this->name));
    }
}
