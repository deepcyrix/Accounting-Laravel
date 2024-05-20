<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExportDoneNotification extends Notification
{
    use Queueable;

    public object $user;
    public object $excelClass;
    public array $actions = [];

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user, $excelClass, $actions)
    {
        $this->user = $user;
        $this->excelClass = $excelClass;
        $this->actions = $actions;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        // $user = User::findOrFail($this->user);
        $message = 'Your Export Process has been completed ';

        return [
            'type' => 'success',
            'code' => null, // Encrypted code or ID of the module
            'module' => null, // Module Name
            'group' => null, // Nullable
            'namespace' => null, // Namespace e.g App\Models\Model
            'side' => null, // first part of route e.g core,portal,deep,account
            'method' => null, // Method will be used
            'parameters' => null,
            'title' => 'Export Completed',
            'message'=> $message,
            'action' => $this->actions,
            'organization' => $this->user->active_organization_id,
            'uuid' => $this->user->uuid,
        ];
    }
}
