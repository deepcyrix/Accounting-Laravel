<?php

namespace App\Notifications;

use App\Mail\Enabled2FA;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnabledTwoFactorAuthNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct()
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
        return (new Enabled2FA())->to($notifiable->email);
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
            'title'=> 'Enabled Two-Factor Authentication',
            'message'=> "Please remember to securely store your 2FA code. It's essential for accessing your account safely and should be kept confidential. Consider using a password manager or secure document.",
            'link'=> route('account.devices.index'),
            'organization' => auser()->active_organization_id,
            'uuid' => auser()->uuid,
        ];
    }
}
