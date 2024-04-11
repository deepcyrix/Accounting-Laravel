<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FailedImportNotification extends Notification
{
    use Queueable;

    protected $user;
    
    protected $module;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($module = null,$user)
    {
        $this->module = $module;
        $this->user = $user;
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
        $user = User::findOrFail($this->user);
        $module = $this->module;
        if($module != null){
            $module = 'in '.$this->module;
        }
        return [
            'type' => 'danger',
            'title' => "Import Failed",
            'message'=> "There was a problem importing your data {$module}. Please try again.",
            'link'=> '#',
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
