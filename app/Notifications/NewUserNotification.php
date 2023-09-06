<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserNotification extends Notification implements ShouldBroadcast
{
    use Queueable;
    public $user;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user)
    {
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
        return ['broadcast', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    // public function toMail($notifiable)
    // {
    //     return (new MailMessage)
    //                 ->line('The introduction to the notification.')
    //                 ->action('Notification Action', url('/'))
    //                 ->line('Thank you for using our application!');
    // }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'type' => 'user',
            'title'=> 'New User has joined! ',
            'message'=> $this->user->full_name . ' has completed his/her registration for Prime91!',
            'link'=> route('core.users.index'),
            'name' => $this->user->full_name,
            'email' => $this->user->email,
            'uuid' => $this->user->uuid,
            // 'avatar' => auth()->user()->avatar ?  route('account.users.retrieve', auth()->user()->uuid) : null
        ];
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'message' => "$this->user (User $notifiable->id)",
            'title'=> 'New User has joined! ',
            'message_notif'=> $this->user->full_name . ' has completed his/her registration for Prime91!',
            'link'=> route('core.users.index'),
            // 'avatar' => auth()->user()->avatar ?  route('account.users.retrieve', auth()->user()->uuid) : asset('doi/prime-logo.png')
        ]);
    }
}
