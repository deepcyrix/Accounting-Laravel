<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ImportHasFailedNotification extends Notification
{
    use Queueable;

    protected $user;
    protected $skipped_rows;
    protected $success_rows;
    protected $failed_rows;
    protected $failures;
    
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(
        $user,
        $success_rows,
        $skipped_rows,
        $failed_rows,
        $failures
    )
    {
        $this->user = $user;
        $this->success_rows = $success_rows;
        $this->skipped_rows = $skipped_rows;
        $this->failed_rows = $failed_rows;
        $this->failures = $failures;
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

        $message = "Your Import Process has been completed and {$this->success_rows} row imported.";
        if($this->skipped_rows > 0 || $this->failed_rows > 0){
            $message = "Your Import Process has been completed and {$this->success_rows} row imported. {$this->skipped_rows} row skipped to import. {$this->failed_rows} row failed to import";
        }

        return [
            'type' => 'success',
            'title' => "Import Done",
            'message'=> $message,
            'link'=> '#',
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
