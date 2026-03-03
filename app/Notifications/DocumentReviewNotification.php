<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class DocumentReviewNotification extends Notification
{
    use Queueable;

    protected $entity;      // The document
    protected $reviewType;  // comment | reviewed | needs_revision

    public function __construct($entity, $reviewType = 'comment')
    {
        $this->entity = $entity;
        $this->reviewType = $reviewType;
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

        switch ($this->reviewType) {
            case 'reviewed':
                $title = "#{$this->entity->code} has been reviewed";
                $message = "{$user->full_name} reviewed this document. Ready for approval.";
                break;

            case 'needs_revision':
                $title = "#{$this->entity->code} needs revision";
                $message = "{$user->full_name} marked this document as rejected.";
                break;

            default: // comment
                $title = "New comment on #{$this->entity->code}";
                $message = "{$user->full_name} commented on this document.";
                break;
        }

        return [
            'type' => 'review',
            'review_type' => $this->reviewType,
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
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'organization' => $this->entity->organization_id ?? null,
            'uuid' => $user->uuid,
        ];
    }
}
