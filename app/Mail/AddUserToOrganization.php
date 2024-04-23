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
    use Queueable, SerializesModels, IsMonitored;
    public $details;
    public $organization;
    public $roles;
    public $token;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details, $organization, $roles, $token)
    {
        $this->details = $details;
        $this->organization = $organization;
        $this->roles = $roles;
        $this->token = $token;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: "You've been Invited to Join {$this->organization->name}",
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
                'detatils' => $this->details,
                'organization' => $this->organization,
                'roles' => $this->roles,
                'token' => $this->token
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
