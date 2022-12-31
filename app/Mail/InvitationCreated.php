<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Lang;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class InvitationCreated extends Mailable
{
    use Queueable, SerializesModels,IsMonitored;
    public $details;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.invitation', ['details' => $this->details])->subject('PrimeCC Account Invitation');
    }
}
