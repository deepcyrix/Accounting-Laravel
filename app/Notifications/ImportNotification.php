<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ImportNotification extends Notification
{
    use Queueable;

    protected $user;

    protected $skipped_rows;

    protected $success_rows;

    protected $failed_rows;

    protected $failures;

    protected $action;

    protected $sequence_warning_count;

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
        $failures,
        $action = null,
        $sequence_warning_count = 0
    ) {
        $this->user = $user;
        $this->success_rows = $success_rows;
        $this->skipped_rows = $skipped_rows;
        $this->failed_rows = $failed_rows;
        $this->failures = $failures;
        $this->action = $action;
        $this->sequence_warning_count = $sequence_warning_count;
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
     * @return MailMessage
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
        if ($this->skipped_rows > 0) {
            $message .= " {$this->skipped_rows} row skipped to import.";
        }
        if ($this->failed_rows > 0) {
            $message .= " {$this->failed_rows} row failed to import.";
        }
        if ($this->sequence_warning_count > 0) {
            $message .= " {$this->sequence_warning_count} row(s) could not be sequenced because the balance progression was ambiguous.";
        }

        return [
            'type' => $this->sequence_warning_count > 0 ? 'warning' : 'success',
            'code' => null, // Encrypted code or ID of the module
            'module' => null, // Module Name
            'group' => null, // Nullable
            'namespace' => null, // Namespace e.g App\Models\Model
            'side' => null, // first part of route e.g core,portal,deep,account
            'method' => null, // Method will be used
            'parameters' => null,
            'title' => 'Import Completed',
            'message' => $message,
            'action' => $this->action,
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
