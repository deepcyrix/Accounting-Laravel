<?php

namespace App\Notifications;

use App\Models\Outflows\BudgetAllocation;
use Illuminate\Bus\Queueable;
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
            'code' => encrypt($this->entity->code), // Encrypted code or ID of the module
            'module' => class_basename($this->entity->getModel()), // Module Name
            'group' => 'Outflows', // Nullable
            'namespace' => get_class($this->entity->getModel()), // Namespace e.g App\Models\Model
            'side' => userSide(), // first part of route e.g core,portal,deep,account
            'method' => 'show', // Method will be used
            'parameters' => ['budget_allocation' => encrypt($this->entity->code)],
            'title' => "{$this->entity->code} has been Processed",
            'message' => "{$this->entity->code} has been processed by {$user->full_name}",
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
