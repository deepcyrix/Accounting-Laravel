<?php

namespace App\Jobs;

use App\Mail\SentToClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendToClient implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use IsMonitored;

    protected $sendmail;

    protected $path;

    protected $module;

    protected $model;

    protected $organization;

    protected $customer;

    /**
     * Create a new job instance.
     * 
     * @param string $sendmail
     * @param string $module
     * @param \Illuminate\Database\Eloquent\Model $model
     * 
     */
    public function __construct($sendmail, $path, $module, $model, $organization, $customer)
    {
        $this->sendmail = $sendmail;
        $this->path = $path;
        $this->module = $module;
        $this->model = $model;
        $this->organization = $organization;
        $this->customer = $customer;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->sendmail)
            ->send(new SentToClient(
                $this->module, 
                $this->path, 
                $this->model,
                $this->organization,
                $this->customer
            ));
    }
}
