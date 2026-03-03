<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class DocumentApprovedNotification extends Notification
{
    use Queueable;

    protected $entity; // The document

    public function __construct($entity)
    {
        $this->entity = $entity;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $user = auser();
        $creator = $this->entity->creator;
        $user_side = ($creator && $creator->type === 'deepend') ? 'deep' : 'portal';

        $routeName = $user_side . '.' . underscoreToDash(
            method_exists($this->entity, 'getTableName')
                ? $this->entity->getTableName()
                : $this->entity->getTable()
        ) . '.show';

        $link = Route::has($routeName)
            ? route($routeName, encrypt($this->entity->code))
            : "#";

        return [
            'type' => 'approval',
            'code' => encrypt($this->entity->code),
            'module' => underscoreToDash(
                method_exists($this->entity, 'getTableName')
                    ? $this->entity->getTableName()
                    : $this->entity->getTable()
            ),
            'namespace' => get_class($this->entity),
            'side' => $user_side,
            'method' => 'show',
            'parameters' => encrypt($this->entity->code),
            'title' => "#{$this->entity->code} has been approved",
            'message' => "{$user->full_name} approved this document.",
            'link' => $link,
            'organization' => $this->entity->organization_id ?? null,
            'uuid' => $user->uuid,
        ];
    }
}
