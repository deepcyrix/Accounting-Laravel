<?php

namespace App\Observers;

use App\Notifications\StatusChangedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class InflowObserver
{
    /**
     * Handle the model "created" event.
     *
     * @param $model
     * @return void
     */
    public function created(Model $model)
    {
        if ($model->status == 'draft') {
            $log = 'drafted';
        } else {
            $log = 'submitted';
        }
        tracelog($model, $log);
    }

    /**
     * Handle the model "deleted" event.
     *
     * @param $model
     * @return void
     */
    public function deleted(Model $model)
    {
        tracelog($model, 'deleted');
    }

    /**
     * Handle the model "restored" event.
     *
     * @param $model
     * @return void
     */
    public function restored(Model $model)
    {
        tracelog($model, 'restored');
    }

    /**
     * Handle the model "uploaded" event.
     * This is a custom event set in model.
     *
     * @param $model
     * @return void
     */
    public function uploaded(Model $model)
    {
        tracelog($model, 'uploaded');

        $creator = $model->creator ?? null;

        // Only send the notification if the $creator variable is not null
        if ($creator) {
            Notification::send($creator, new StatusChangedNotification($model));
        }
    }

    /**
     * Handle the model "uploaded" event.
     * This is a custom event set in model.
     *
     * @param $model
     * @return void
     */
    public function received(Model $model)
    {
        tracelog($model, 'received');
        $creator = $model->creator ?? null;

        // Only send the notification if the $creator variable is not null
        if ($creator) {
            Notification::send($creator, new StatusChangedNotification($model));
        }
    }

    /**
     * Handle the model "submitted" event.
     * This is a custom event set in model.
     *
     * @param $model
     * @return void
     */
    public function submitted(Model $model)
    {
        tracelog($model, 'submitted');
        $creator = $model->creator ?? null;

        // Only send the notification if the $creator variable is not null
        if ($creator) {
            Notification::send($creator, new StatusChangedNotification($model));
        }
    }
}
