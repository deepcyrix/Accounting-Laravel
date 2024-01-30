<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InvoiceDueNotification extends Notification
{
    use Queueable;

    /** @var \App\Models\Inflows\Invoice $entity */
    protected $entity;

    protected $days;

    public function __construct($entity, $days)
    {
        $this->entity = $entity;
        $this->days = $days;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $category = snakeToWords(singularize(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()));
        $title = sprintf("Reminder : %s due %s", $category, $this->getStringDay());

        $message = sprintf(
            "%s#%s is due in %s. Please ensure timely payment and feel free to follow up with the client for payment confirmation.",
            $this->getCategoryCode(),
            $this->entity->code,
            $this->getStringDay(),
        );

        $route = underscoreToDash(
            method_exists($this->entity, 'getTableName')
            ? $this->entity->getTableName()
            : $this->entity->getTable()
        );

        $user = $this->entity->creator;
        $link = route($this->getUserType() . '.' . $route . '.show', encrypt($this->entity->code));

        return [
            'type' => 'due-date',
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }

    protected function getStringDay(): string
    {
        $days = $this->days;
        if($days == 0) {
            return 'Today';
        }

        if($days == 1) {
            return 'Tommorow';
        }

        return "{$days} days";
    }

    protected function getUserType(): string
    {
        return $this->entity->creator->type == 'deepend' ? 'deep' : 'portal';
    }

    protected function getCategoryCode(): string
    {
        if($this->entity->category === 'sales') {
            return "SI";
        }

        if($this->entity->category === 'service') {
            return "SI";
        }

        if($this->entity->category === 'progress-billing') {
            return "PB";
        }

        return "";
    }
}
