<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Exception;

class JobExceptionNotification extends Notification
{
    protected $exception;
    public $user;

    public function __construct(Exception $exception, User $user)
    {
        $this->exception = $exception;
        $this->user = $user;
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
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'type' => 'exception',
            'title'=> 'Exception Thrown! ',
            'message' => $this->exception->getMessage(),
            'exception_file' => $this->exception->getFile(),
            'exception_line' => $this->exception->getLine(),
            'link'=> route('core.users.index'),
            'name' => $this->user->full_name,
            'email' => $this->user->email,
            'uuid' => $this->user->uuid,
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->line('An exception occurred in a job:')
            ->line($this->exception->getMessage())
            ->line($this->exception->getFile() . ' at line ' . $this->exception->getLine())
            ->line('Please review and resolve this issue.');
    }


    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Exception Thrown',
            'message' => $this->exception->getMessage(),
            'exception_file' => $this->exception->getFile(),
            'exception_line' => $this->exception->getLine(),
        ];
    }
}
