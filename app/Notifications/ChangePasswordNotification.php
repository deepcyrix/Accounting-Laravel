<?php

namespace App\Notifications;

use App\Mail\PasswordUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ChangePasswordNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(public $timestamp)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new PasswordUpdate($this->timestamp))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'type' => 'reminder',
            'code' => null, // Encrypted code or ID of the module
            'module' => 'devices', // Module Name
            'group' => null, // Nullable
            'namespace' => null, // Namespace e.g App\Models\Model
            'side' => 'account', // first part of route e.g core,portal,deep,account
            'method' => 'index', // Method will be used
            'parameters' => null,
            'title' => 'Password Changed',
            'message' => 'Password associated with your account has been successfully changed.',
            'organization' => auser()->active_organization_id,
            'uuid' => auser()->uuid,
        ];
    }
}
