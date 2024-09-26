<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class MasterlistObserver
{
    public function created(Model $model)
    {
        $attributes = collect($model->getDirty())
            ->except([
                'id',
                'code',
                'organization_id',
                'created_at',
                'updated_at',
                'deleted_at',
                'is_active',
                'address_id',
                'amount', // Project Model
                'modified_by',
                'created_by',
                'category',
                'project_id',
                'availability',
                // Add Columns not to be recorded
            ]);

            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(auser())
                ->event('created')
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'column' => class_basename($model),
                    'old' => null,
                    'new' => $attributes
                ])
                ->log("created");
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
                'id',
                'code',
                'organization_id',
                'created_at',
                'updated_at',
                'deleted_at',
                'is_active',
                'address_id',
                'amount', // Project Model
                'modified_by',
                'created_by',
                'category',
                'project_id',
                'availability',
                // Add Columns not to be recorded
            ]);
        
        $oldValues = collect($original)->except([
            'id',
            'code',
            'organization_id',
            'created_at',
            'updated_at',
            'deleted_at',
            'is_active',
            'address_id',
            'amount', // Project Model
            'modified_by',
            'created_by',
            'category',
            'project_id',
            'availability',
        ]);

        if ($changes->isNotEmpty()) {

            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(auser())
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'column' => class_basename($model),
                    'old' => $oldValues, // Capture old values for changed attributes
                    'new' => $changes, // Get only the changed attributes
                ])
                ->event('updated')
                ->log('updated');
            
        }
    }


    public function deleting (Model $model)
    {
        $attributes = collect($model->getAttributes())
            ->except([
                'id',
                'code',
                'organization_id',
                'created_at',
                'updated_at',
                'deleted_at',
                'is_active',
                'address_id',
                'amount', // Project Model
                'modified_by',
                'created_by',
                'category',
                'project_id',
                'availability',
                // Add Columns not to be recorded
            ]);

            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(auser())
                ->event('deleted')
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'column' => class_basename($model),
                    'old' => $attributes,
                    'new' => null
                ])
                ->log("deleted");
    }

}
