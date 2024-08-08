<?php

namespace App\Jobs;

use App\Mail\InvoiceEmail;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendToClient implements ShouldQueue
{
    use Queueable;
    use Batchable;
    use Dispatchable;
    use InteractsWithQueue;
    use IsMonitored;
    use SerializesModels;

    protected $invoice;
    protected $organization;
    protected $template;
    public $subject;
    
    protected $receiver;
    protected $cc_receiver;
    protected $bcc_receiver;

    /**
     * Create a new job instance.
     */
    public function __construct($invoice, $organization, $template, $subject, $receiver, $cc_receiver, $bcc_receiver)
    {
        $this->invoice = $invoice;
        $this->organization = $organization;
        $this->template = $template;
        $this->subject = $subject;
        $this->receiver = $receiver;
        $this->cc_receiver = $cc_receiver;
        $this->bcc_receiver = $bcc_receiver;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->batch()->cancelled()) {
            return;
        }

        Mail::to($this->receiver)
            ->cc($this->cc_receiver)
            ->bcc($this->bcc_receiver)
            ->send((new InvoiceEmail(
                $this->invoice,
                $this->organization,
                $this->template,
                $this->subject
            )));
    }
}
