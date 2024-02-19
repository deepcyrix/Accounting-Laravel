<?php

namespace App\Notifications;

use App\Models\Outflows\BudgetAllocation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BudgetAllocationProcessedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(public BudgetAllocation $entity)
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
        $user_side = $this->entity->creator->type == 'deepend' ? 'deep' : 'portal';
        $amount = $this->entity->total_expected_amt;

        return [
            'type' => 'success',
            'title' => "{$this->entity->code} has been Processed",
            'message'=> "{$this->entity->code} has been processed by {$user->full_name}",
            'link'=> route($user_side . '.' . underscoreToDash(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()) . '.show', encrypt($this->entity->code)),
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
