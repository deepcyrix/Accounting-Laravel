<?php

namespace App\Jobs;

use App\Mail\InvoiceEmail;
use App\Models\Inflows\Invoice;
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
    use Batchable;
    use Queueable;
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
        $invoice = Invoice::with('invoiceItems.itemBreakdowns')
            ->whereCode($this->invoice->code)
            ->with('histories')
            ->withSum('histories as total_paid', 'collection_history_invoice.amount')
            ->withSum(['debitNotes as total_decrease' => function($query){
                $query->where('amount_type', 'decrease');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query){
                $query->where('amount_type', 'increase');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->first();
        if ($this->batch()->cancelled()) {
            return;
        }

        if (isset($this->organization->invoiceEmailSetting->sender_email)) {
            $sender = [$this->organization->invoiceEmailSetting->sender_email];
            $this->cc_receiver = array_merge($sender, $this->cc_receiver);
        }

        Mail::to($this->receiver)
            ->cc($this->cc_receiver)
            ->bcc($this->bcc_receiver)
            ->send((new InvoiceEmail(
                $invoice,
                $this->organization,
                $this->template,
                $this->subject
            )));
    }
}
