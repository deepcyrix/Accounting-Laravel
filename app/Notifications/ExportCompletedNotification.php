<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\ExportRequest;

class ExportCompletedNotification extends Notification
{
    /**
     * The export request instance.
     *
     * @var ExportRequest
     */
    public $exportRequest;

    /**
     * Create a new notification instance.
     *
     * @param ExportRequest $exportRequest
     */
    public function __construct(ExportRequest $exportRequest)
    {
        $this->exportRequest = $exportRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database']; // You can customize this to use other notification channels like SMS, database, etc.
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->line('Your export has been completed.')
            ->action('Download Export', route('portal.data-management.download', ['id' => $this->exportRequest->id]))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            // Define additional data to be sent in the notification
            'export_request_id' => $this->exportRequest->id,
            'message' => 'Your export has been completed.',
        ];
    }

    public function toDatabase($notifiable)
    {
        return [
            'export_request_id' => $this->exportRequest->id,
            'message' => 'Your export has been completed.',
        ];
    }
}
