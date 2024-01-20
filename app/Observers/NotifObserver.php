<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\PaymentReceivedNotification;
use Illuminate\Support\Facades\Notification;

class NotifObserver
{
    /**
     * Handle the model "received" event.
     * This is a custom event set in model.
     *
     * @param $model
     * @return void
     */
    public function received(Model $model)
    {
        $creator = $model->creator;
        $logged_user = auser();

        // Merge the users and make the collection unique
        $recipients = collect([$creator, $logged_user])->unique('id');
        Notification::send($recipients, new PaymentReceivedNotification($model));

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
    }
}
