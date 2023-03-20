<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class InflowObserver
{
    /**
     * Handle the model "updated" event.
     *
     * @param $model
     * @return void
     */
    // public function updated(Model $model)
    // {
    //     //dd($model);
    //     activity()
    //         ->performedOn($model)
    //         ->useLog($model->getTable())
    //         ->causedBy(auser()->id)
    //         ->log('updated');
    // }

    /**
     * Handle the model "updated" event.
     *
     * @param $model
     * @return void
     */
    public function created(Model $model)
    {
        //dd($model);
        if ($model->status == 'draft') {
            $log = 'drafted';
        } else {
            $log = 'submitted';
        }
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser()->id)
            ->log($log);
    }

    /**
     * Handle the model "deleted" event.
     *
     * @param $model
     * @return void
     */
    public function deleted(Model $model)
    {
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser()->id)
            ->log('deleted');
    }

    /**
     * Handle the model "restored" event.
     *
     * @param $model
     * @return void
     */
    public function restored(Model $model)
    {
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser()->id)
            ->log('restored');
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
        //dd($model);
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser()->id)
            ->log('uploaded');
    }

    // public function drafted(Model $model)
    // {
    //     //dd($model);
    //     activity()
    //         ->performedOn($model)
    //         ->useLog($model->getTable())
    //         ->causedBy(auser()->id)
    //         ->log('drafted');
    // }

    // public function sent(Model $model)
    // {
    //     //dd($model);
    //     activity()
    //         ->performedOn($model)
    //         ->useLog($model->getTable())
    //         ->causedBy(auser()->id)
    //         ->log('sent to client');
    // }
}
