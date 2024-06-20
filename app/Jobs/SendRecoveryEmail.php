<?php

namespace App\Jobs;

use App\Mail\RecoveryEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendRecoveryEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable,SerializesModels;

    protected $details;

    protected $sendmail;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($sendmail, $details)
    {
        $this->sendmail = $sendmail;
        $this->details = $details;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->sendmail)->send(new RecoveryEmail($this->details));
    }
}
