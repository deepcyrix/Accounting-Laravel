<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Route;

class RequestAssigneeDocumentNotification extends Notification
{
    use Queueable;

    protected $document;
    protected $type;

    public function __construct($document, $type)
    {
        $this->document = $document;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database'];
    }
    
    public function toArray($notifiable)
    {
        $user_side = $notifiable->type == 'deepend' ? 'deep' : 'portal';

        $module = underscoreToDash(
            method_exists($this->document, 'getTableName')
                ? $this->document->getTableName()
                : $this->document->getTable()
        );
        
        $routeName = $user_side . '.' . $module . '.show';
        
        $url = Route::has($routeName)
            ? route($routeName, encrypt($this->document->code))
            : "#";

        return [
            'type' => 'assignment', // or 'assignment' if you prefer
            'code' => encrypt($this->document->code),
            'module' => $module,
            'group' => null,
            'namespace' => get_class($this->document),
            'side' => $user_side,
            'method' => 'show',
            'parameters' => encrypt($this->document->code),
            'title' => "You have been assigned as {$this->type}",
            'message' => "You have been assigned as {$this->type} to document #{$this->document->code}.",
            'link' => $url,
            'organization' => $this->document->organization_id ?? null,
            'uuid' => $notifiable->uuid ?? null,
        ];
    }
}