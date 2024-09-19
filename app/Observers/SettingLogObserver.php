<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class SettingLogObserver
{
    public function storeColumns(Model $model)
    {

    }

    /**
     * Handle the model "update" event.
     *
     * @return void
     */
    public function updated(Model $model)
    {
        $original = $model->getOriginal();
        $changes = collect($model->getChanges())
            ->except([
                'created_at',
                'updated_at',
                // Add Columns not to be recorded
            ]);

        if ($changes->isNotEmpty()) {
            foreach ($changes as $key => $value) {
                $description = $value === null ? "cleared" : "updated";
                $oldValue = $original[$key] ?? null;

                activity()
                    ->performedOn($model)
                    ->useLog($model->getTable())
                    ->causedBy(auser())
                    ->withProperties([
                        'organization_id' => $model->organization->id,
                        'column' => $key,
                        'old' => $oldValue,
                        'new' => $value,
                    ])
                    ->event('updated')
                    ->log($description);
            }
        }
    }

}
