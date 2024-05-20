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
            'code' => encrypt($this->entity->code), // Encrypted code or ID of the module
            'module' => class_basename($this->entity->getModel()), // Module Name
            'group' => "Inflows", // Nullable
            'namespace' => get_class($this->entity->getModel()), // Namespace e.g App\Models\Model
            'side' => userSide(), // first part of route e.g core,portal,deep,account
            'method' => 'show', // Method will be used,
            'parameters' => ['other_inflow' => encrypt($this->entity->code)],
            'title' => "Payment Received for {$this->entity->code}",
            'message'=> 'Payment of ' . monefy($amount, getDocSymbol($this->entity)) . ' has been received for ' . $this->entity->code . ' by ' . $user->full_name,
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }
}
