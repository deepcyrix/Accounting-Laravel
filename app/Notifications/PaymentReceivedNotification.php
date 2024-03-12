<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceivedNotification extends Notification
{
    use Queueable;

    protected $entity;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($entity)
    {
        $this->entity = $entity;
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
        $amount = $this->entity->histories()->latest()->first();

        return [
            'type' => 'success',
            // 'title'=> 'Payment Received for ' . snakeToWords(singularize(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable())) . '.',
            'title' => "Payment Collected for {$this->entity->code}",
            'message'=> 'Payment of ' . monefy($amount->amount, getDocSymbol($this->entity)) . ' has been received for ' . $this->entity->code . ' by ' . $user->full_name,
            'link'=> route($user_side . '.' . underscoreToDash(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()) . '.show', encrypt($this->entity->code)),
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
