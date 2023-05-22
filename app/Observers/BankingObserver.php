<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class BankingObserver
{
        /**
     * Handle the model "updated" event.
     *
     * @param $model
     * @return void
     */
    public function updated(Model $model)
    {
        tracelog($model, 'updated');
    }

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
            $log = 'created';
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
