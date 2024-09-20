<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class SettingLogObserver
{
    public function created(Model $model)
    {
        $attributes = collect($model->getDirty())
            ->except([
                'id',
                'organization_id',
                'instruction',
                'created_at',
                'updated_at',
                // Add Columns not to be recorded
            ]);

        foreach ($attributes as $key => $value) {
            if ($value !== null) {
                activity()
                    ->performedOn($model)
                    ->useLog($model->getTable())
                    ->causedBy(auser())
                    ->event('created')
                    ->withProperties([
                        'organization_id' => $model->organization->id,
                        'column' => $key,
                        'old' => null,
                        'new' => $value
                    ])
                    ->log("added");
            }
        }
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
                'instruction',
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
