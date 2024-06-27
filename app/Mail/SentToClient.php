<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SentToClient extends Mailable
{
    use Queueable, SerializesModels;
    
    protected $model;

    protected $path;

    protected $module;

    protected $organization;

    protected $customer;

    /**
     * Create a new message instance.
     */
    public function __construct($model, $path, $module, $organization, $customer)
    {
        $this->model = $model;
        $this->path = $path;
        $this->module = $module;
        $this->organization = $organization;
        $this->customer = $customer;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Received an {$this->model}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new-invoice',
            with:[
                'model' => $this->model,
                'path' => $this->path,
                'module' => $this->module,
                'organization' => $this->organization,
                'customer' => $this->customer
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
