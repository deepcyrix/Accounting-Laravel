<?php

namespace App\Concerns;

use App\Livewire\Notification\Notification;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;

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

    public function advanceStatus($status_name = 'default')
    {
        $status = new StatusFlag([
            'name' => ucfirst($status_name),
        ]);
        $this->statusFlags()->save($status);
        Notification::send($this->creator, new StatusChangedNotification($this));
    }
}
