<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class EmailUpdate extends Mailable
{
    use IsMonitored, Queueable,SerializesModels;

    public $details;

    public $newEmail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details, $newEmail)
    {
        $this->details = $details;
        $this->newEmail = $newEmail;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Email Update',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.simple-update-email',
            with: [
                'details' => $this->details,
                'newEmail' => $this->newEmail,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
