<?php

namespace App\Jobs;

use App\Mail\EmailUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendEmailUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels,IsMonitored;

    protected $newEmail;
    protected $sendmail;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($sendmail, $newEmail)
    {
        $this->sendmail = $sendmail;
        $this->newEmail = $newEmail;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //Mail::to($this->sendmail)->send(new InvitationCreated($this->details));
        Mail::to($this->sendmail)->later(now()->addSeconds(5), new EmailUpdate($this->sendmail,$this->newEmail));
    }
}
