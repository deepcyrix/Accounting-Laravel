<?php

namespace App\Notifications;

use App\Models\Banking\BankAccount;
use App\Models\Funds\FundAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ModuleCreateNotification extends Notification
{
    use Queueable;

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

        if ($this->entity::class == BankAccount::class) {
            return [
                'type' => 'announcement',
                'code' => null, // Encrypted code or ID of the module
                'module' => 'bank-accounts', // Module Name
                'group' => 'Funds', // Nullable
                'namespace' => "App\Models\Funds\FundAccount", // Namespace e.g App\Models\Model
                'side' => userside(), // first part of route e.g core,portal,deep,account
                'method' => "index", // Method will be used
                'parameters' => null,
                'title' => 'New Bank Account Added',
                'message' => 'A new bank account has been added to the system.',
                'organization' => $user->active_organization_id,
                'uuid' => $user->uuid,
            ];
        }

        if ($this->entity::class == FundAccount::class) {
            return [
                'type' => 'announcement',
                'code' => null, // Encrypted code or ID of the module
                'module' => 'fund-accounts', // Module Name
                'group' => 'Funds', // Nullable
                'namespace' => "App\Models\Funds\FundAccount", // Namespace e.g App\Models\Model
                'side' => userside(), // first part of route e.g core,portal,deep,account
                'method' => "index", // Method will be used
                'parameters' => null,
                'title' => 'New Fund Account Added',
                'message' => "A new {$this->entity->category} fund account has been added to the system.",
                'organization' => $user->active_organization_id,
                'uuid' => $user->uuid,
            ];
        }

        else {
            return [];
        }
    }
}
