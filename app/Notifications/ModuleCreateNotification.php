<?php

namespace App\Notifications;

use App\Models\Banking\BankAccount;
use App\Models\Funds\FundAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ModuleCreateNotification extends Notification
{
    use Queueable;

    private array $toNotify;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(public $entity)
    {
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
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $user = auser();

        if($this->entity::class == BankAccount::class) {
            return [
                'type' => 'announcement',
                'title' => 'New Bank Account Added',
                'message' => 'A new bank account has been added to the system.',
                'link' => route(userside().'.bank-accounts.index'),
                'organization' => $user->active_organization_id,
                'uuid' => $user->uuid
            ];
        }

        if($this->entity::class == FundAccount::class) {
            return [
                'type' => 'announcement',
                'title' => 'New Fund Account Added',
                'message' => "A new {$this->entity->category} fund account has been added to the system.",
                'link' => route(userside().'.fund-accounts.index'),
                'organization' => $user->active_organization_id,
                'uuid' => $user->uuid
            ];
        }
    }
}
