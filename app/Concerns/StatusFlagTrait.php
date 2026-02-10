<?php

namespace App\Concerns;

use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Notification;

trait StatusFlagTrait
{
    public function statusFlags(): MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function latestStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')->latestOfMany();
    }

    public function getStatus($name)
    {
        return $this->statusFlags()->where('name', $name)->first();
    }

    public function allowsApprovalActions(array $statuses): bool
    {
        return in_array($this->latestStatus->name, $statuses);
    }

    public function advanceStatus($status_name = 'default')
    {
        $status = new StatusFlag([
            'name' => $status_name,
        ]);
        $this->statusFlags()->save($status);
        Notification::send($this->creator, new StatusChangedNotification($this));
    }
}
