<?php

namespace App\Jobs;

use App\Mail\AddUserToOrganization;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendAddUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels,IsMonitored;
    protected $details;
    protected $sendmail;
    protected $organization;
    protected $roles;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($sendmail, $details, $organization,$roles)
    {
        $this->sendmail = $sendmail;
        $this->details = $details;
        $this->organization = $organization;
        $this->roles = $roles;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->sendmail)->send(new AddUserToOrganization($this->details, $this->organization, $this->roles));
    }
}
