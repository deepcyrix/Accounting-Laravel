<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class AddUserToOrganization extends Mailable
{
    use IsMonitored, Queueable, SerializesModels;

    public $object;

    public $roles;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($object, $roles)
    {
        $this->object = $object;
        $this->roles = $roles;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: "You've been invited to Join {$this->object->organization->name}",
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
            view: 'emails.add-invitation',
            with: [
                'details' => $this->object->user,
                'organization' => $this->object->organization,
                'roles' => $this->roles,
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
