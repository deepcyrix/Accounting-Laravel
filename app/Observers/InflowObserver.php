<?php

namespace App\Observers;

use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class InflowObserver
{
    /**
     * Handle the model "created" event.
     *
     * @return void
     */
    public function created(Model $model)
    {
        $log = 'created';
        tracelog($model, $log);
    }

    /**
     * Handle the model "deleted" event.
     *
     * @return void
     */
    public function deleted(Model $model)
    {
        tracelog($model, 'deleted');
    }

    /**
     * Handle the model "restored" event.
     *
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
     * @return void
     */
    public function received(Model $model)
    {
        // tracelog($model, 'received');
        $creator = $model->creator ?? null;

        // Only send the notification if the $creator variable is not null
        if ($creator) {
            Notification::send($creator, new StatusChangedNotification($model));
        }

        if ($model instanceof(\App\Models\Inflows\OtherInflow::class)) {
            $period = $model->otherInflowPeriod;
            $allReceived = $period->otherInflows->every(function ($inflow) {
                return optional($inflow->latestStatus)->name === 'Received';
            });

            if ($allReceived) {
                $latestInflow = $period->otherInflows()->latest('received_date')->first();
                $status = new StatusFlag([
                    'name' => 'Received',
                    'date' => $latestInflow->received_date,
                    'remarks' => "Other Inflow set as received",
                ]);
                $period->statusFlags()->save($status);
                tracelog($period, 'set as received');
            }
        }
    }


    public function revertStatus(Model $model)
    {
        $status = $model->latestStatus;
        $second_status = $model->statusFlags()->latest()->skip(1)->first();
        $status->delete();
        tracelog($model, "reverted to $second_status->name");
        if ($model instanceof(\App\Models\Inflows\OtherInflow::class)) {
            $this->otherInflowPeriodRevert($model);
        }
    }

    private function otherInflowPeriodRevert(Model $model)
    {
        $period = $model->otherInflowPeriod;
        $allReceived = $period->otherInflows->every(function ($inflow) {
            return optional($inflow->latestStatus)->name === 'Received';
        });

        if (!$allReceived) {
            $status = $period->latestStatus;
            $second_status = $period->statusFlags()->latest()->skip(1)->first();
            $status->delete();
            tracelog($period, "reverted to $second_status->name");
        }
    }

    /**
     * Handle the model "submitted" event.
     * This is a custom event set in model.
     *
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
