<?php

namespace App\Notifications;

use App\Models\Inflows\OtherInflow;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OtherInflowReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public OtherInflow $entity)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $user = auser();
        $user_side = $this->entity->creator->type == 'deepend' ? 'deep' : 'portal';
        $amount = $this->entity->total_expected_amt;

        return [
            'type' => 'success',
            // 'title'=> 'Payment Received for ' . snakeToWords(singularize(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable())) . '.',
            'title' => "Payment Received for {$this->entity->code}",
            'message'=> 'Payment of ' . monefy($amount, getDocSymbol($this->entity)) . ' has been received for ' . $this->entity->code . ' by ' . $user->full_name,
            'link'=> route($user_side . '.' . underscoreToDash(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()) . '.show', encrypt($this->entity->code)),
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
