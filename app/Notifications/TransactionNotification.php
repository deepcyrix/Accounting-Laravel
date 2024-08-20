<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TransactionNotification extends Notification
{
    use Queueable;

    protected int $days;

    protected $logoUuid;

    protected $organizationId;

    public function __construct(int $days, $logoUuid, $organizationId)
    {
        $this->days = $days;
        $this->logoUuid = $logoUuid;
        $this->organizationId = $organizationId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $days = $this->getStringDay($this->days);

        return [
            'type' => 'reminder',
            'code' => null, // Encrypted code or ID of the module
            'module' => null, // Module Name
            'group' => null, // Nullable
            'namespace' => null, // Namespace e.g App\Models\Model
            'side' => null, // first part of route e.g core,portal,deep,account
            'method' => null, // Method will be used
            'parameters' => null,
            'title' => "Friendly Reminder: Month Ending {$days} - Review Transactions for Monthly Reports",
            'message' => "Please review all transactions and ensure they are accurately recorded in preparation for the monthly reports. The month is ending in {$days}. Thank you",
            'organization' => $this->organizationId,
            'uuid' => $this->logoUuid,
        ];
    }

    protected function getStringDay($days): string
    {
        if ($days == 0) {
            return 'Today';
        }

        if ($days == 1) {
            return 'Tomorrow';
        }

        return "{$days} days";
    }
}
