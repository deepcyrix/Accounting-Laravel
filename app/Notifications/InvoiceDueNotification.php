<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class InvoiceDueNotification extends Notification
{
    use Queueable;

    /** @var \App\Models\Inflows\Invoice */
    protected $entity;

    protected $days;

    protected $message;

    public function __construct($entity, $days, $message)
    {
        $this->entity = $entity;
        $this->days = $days;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $category = snakeToWords(singularize(method_exists($this->entity, 'getTableName') ? $this->entity->getTableName() : $this->entity->getTable()));
        $title = sprintf('Reminder : %s due %s', $category, $this->getStringDay());

        $message = sprintf(
            "%s is due in %s. {$this->message}",
            $this->entity->code,
            $this->getStringDay(),
        );

        $route = underscoreToDash(
            method_exists($this->entity, 'getTableName')
            ? $this->entity->getTableName()
            : $this->entity->getTable()
        );

        $module_parameter = str_replace('-', '_', Str::singular($route));
        if ($module_parameter === 'service_invoice') {
            $module_parameter = 'invoice';
        }

        $user = $this->entity->creator;
        $link = route($this->getUserType().'.'.$route.'.show', encrypt($this->entity->code));

        return [
            'type' => 'due',
            'code' => encrypt($this->entity->code), // Encrypted code or ID of the module
            'module' => $route, // Module Name
            'group' => 'Inflows', // Nullable
            'namespace' => get_class($this->entity->getModel()), // Namespace e.g App\Models\Model
            'side' => $this->getUserType(), // first part of route e.g core,portal,deep,account
            'method' => 'show', // Method will be used
            'parameters' => [$module_parameter => encrypt($this->entity->code)],
            'title' => $title,
            'message' => $message,
            'organization' => $user->active_organization_id,
            'uuid' => $user->uuid,
        ];
    }

    protected function getStringDay(): string
    {
        $days = $this->days;
        if ($days == 0) {
            return 'Today';
        }

        if ($days == 1) {
            return 'Tomorrow';
        }

        return "{$days} days";
    }

    protected function getUserType(): string
    {
        return $this->entity->creator->type == 'deepend' ? 'deep' : 'portal';
    }
}
