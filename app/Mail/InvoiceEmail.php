<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class InvoiceEmail extends Mailable
{
    use Queueable, SerializesModels;
    // use IsMonitored;

    protected $invoice;
    protected $organization;
    protected $template;
    public $subject;

    /**
     * Create a new message instance.
     */
    public function __construct($invoice, $organization, $template, $subject)
    {
        $this->invoice = $invoice;
        $this->organization = $organization;
        $this->template = $template;
        $this->subject = $subject;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $sender_email = $this->organization->invoiceEmailSetting->sender_email ?? env('MAIL_FROM_ADDRESS');
        $sender_name = $this->organization->invoiceEmailSetting->sender_name ?? env('MAIL_FROM_NAME');
        if ($sender_name != env('MAIL_FROM_NAME')) {
            $sender_name_via = "{$sender_name} via ". env('APP_NAME');
        }
        else {
            $sender_name_via = $sender_name;
        }
        
        switch ($this->template) {
            case 'initial':
                $default_subject = "New Invoice from {$this->organization->name}";
                break;
            case 'payment':
                $default_subject = "Payment Reminder: Invoice from {$this->organization->name}";
                break;
            default:
                $default_subject = "Tax Certificate for Invoice from {$this->organization->name}";

        }
        $subject = $this->subject ?? $default_subject;
        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), $sender_name_via),
            replyTo: [
                new Address($sender_email, $sender_name)
            ],
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        switch ($this->template) {
            case 'taxcert':
                $view_blade = "emails.invoices.invoice-taxcert";
                break;
            case 'payment':
                $view_blade = "emails.invoices.invoice-reminder";
                break;
            default:
                $view_blade = "emails.invoices.invoice-initial";

        }
        return new Content(
            view: $view_blade,
            with: [
                'invoice' => $this->invoice,
                'organization' => $this->organization,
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
