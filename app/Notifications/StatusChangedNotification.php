<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class StatusChangedNotification extends Notification
{
    use Queueable;

    protected $entity;
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($entity, $url = null)
    {
        $this->entity = $entity;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        if ($this->entity->creator == null) {
            return [];
        }
        $shouldSendNotification = $this->entity->creator?->id !== auth()->user()->id;

        return $shouldSendNotification ? ['database'] : [];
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
        $user = auser();
        $user_side = $this->entity->creator->type == 'deepend' ? 'deep' : 'portal';
        
        if ($this->url) {
            $url_build = $this->url;
        } else {
            $routeName = $user_side . '.' . underscoreToDash(
                method_exists($this->entity, 'getTableName')
                    ? $this->entity->getTableName()
                    : $this->entity->getTable()
            ) . '.show';

            if (Route::has($routeName)) {
                $url_build = route($routeName, encrypt($this->entity->code));
            } else{
                $url_build = "#";
            }
        }

        return [
            'type' => 'announcement',
            'code' => encrypt($this->entity->code), // Encrypted code or ID of the module
            'module' => underscoreToDash(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()), // Module Name
            'group' => null, // Nullable
            'namespace' => get_class($this->entity->getModel()), // Namespace e.g App\Models\Model
            'side' => $user_side, // first part of route e.g core,portal,deep,account
            'method' => 'show', // Method will be used
            'parameters' => encrypt($this->entity->code),
            'title' => "Your {$this->entity->code} entry has changed status.",
            'message' => 'The entry #'.$this->entity->code.' status has been changed into '.$this->entity->currentStatus()->name.' by '.$user->full_name,
            'link' => $url_build,
            'organization' => $this->entity->organization_id ?? null,
            'uuid' => $user->uuid,
        ];
    }
}
