<?php

namespace App\Observers;

use App\Notifications\PaymentReceivedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class NotifObserver
{
    /**
     * Handle the model "received" event.
     * This is a custom event set in model.
     *
     * @return void
     */
    public function received(Model $model)
    {
        // $attributes = collect($model->getDirty())
        //     ->except([
        //         'id',
        //         'code',
        //         'organization_id',
        //         'created_at',
        //         'updated_at',
        //         'deleted_at',
        //         'is_active',
        //         'created_by',
        //         'project_id',
        //         // Add Columns not to be recorded
        //     ]);
        $creator = $model->creator ?? null;
        $logged_user = auser();

        // Merge the users and make the collection unique
        $recipients = collect([$creator, $logged_user])->filter()->unique('id');
        Notification::send($recipients, new PaymentReceivedNotification($model));

        // activity()
        //     ->performedOn($model)
        //     ->useLog($model->getTable())
        //     ->causedBy(auser())
        //     ->withProperties([
        //         'organization_id' => $model->organization->id,
        //         'column' => class_basename($model),
        //         'old' => null,
        //         'new' => $attributes, // Get only the changed attributes
        //     ])
        //     ->event('payment_received')
        //     ->log("received a payment");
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
    }
}
