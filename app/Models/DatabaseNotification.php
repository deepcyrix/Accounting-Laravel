<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as IlluminateDatabaseNotification;

class DatabaseNotification extends IlluminateDatabaseNotification
{
    protected $connection = 'mysql';

    public function scopeOrganizationWide()
    {
        return $this->where(function ($query) {
            $query->whereNotNull('data')
                ->whereJsonContains('data', ['organization' => auth()->user()->active_organization_id]);
        })->where('notifiable_id', '=', auser()->id);
    }
}
