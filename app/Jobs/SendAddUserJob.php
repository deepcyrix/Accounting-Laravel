<?php

namespace App\Jobs;

use App\Mail\AddUserToOrganization;
use App\Models\OrganizationInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Throwable;

class SendAddUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels,IsMonitored;
    protected $details;
    protected $sendmail;
    protected $organization;
    protected $roles;
    protected $token;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($sendmail, $details, $organization, $roles, $token)
    {
        $this->sendmail = $sendmail;
        $this->details = $details;
        $this->organization = $organization;
        $this->roles = $roles;
        $this->token = $token;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->sendmail)->send(new AddUserToOrganization($this->details, $this->organization, $this->roles, $this->token));
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        // $user = $this->userId;
        // Notification::send($user, new FailedImportNotification(null, $this->userId->id));
        OrganizationInvitation::where('token',$this->token)->first()->delete();
    }
}
