<?php

namespace App\Jobs;

use App\Mail\EmailUpdateConfirmation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendEmailUpdateConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable,SerializesModels;

    protected $newEmail;

    protected $oldEmail;

    protected $name;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($oldEmail, $newEmail, $name)
    {
        $this->oldEmail = $oldEmail;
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
        Mail::to($this->oldEmail)
            ->later(now()->addSeconds(5), new EmailUpdateConfirmation($this->oldEmail, $this->newEmail, $this->name));
    }
}
