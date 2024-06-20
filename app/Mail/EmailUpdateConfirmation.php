<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class EmailUpdateConfirmation extends Mailable
{
    use IsMonitored, Queueable,SerializesModels;

    public $oldEmail;

    public $newEmail;

    public $name;

    /**
     * Create a new message instance.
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
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Email Change Requested',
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
            view: 'emails.simple-update-email-confirm',
            with: [
                'oldEmail' => $this->oldEmail,
                'newEmail' => $this->newEmail,
                'name' => $this->name,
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
