<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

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

        // Captures any Bank Reconcilled
        if (isset($model->reconcilableRelations)) {
            foreach ($model->reconcilableRelations as $relation) {
                // Check if relation is loaded, if not load
                $model->loadMissing($relation);

                foreach ($model->$relation as $child) {
                    if (method_exists($child, 'bankTransactions') && $child->bankTransactions()->exists()) {
                        // Stop deletion with clear error
                        // throw new \Exception("Cannot delete project because {$relation} has reconciled records.");
                        throw ValidationException::withMessages(["Cannot delete project because {$relation} has reconciled records."]);
                    }
                }
            }
        }
        

        // If safe → cascade delete children
        if (isset($model->softDeletableRelations)) {
            foreach ($model->softDeletableRelations as $relation) {
                foreach ($model->$relation as $child) {
                    $child->delete();
                }
            }
        }
    }

    public function forceDeleting (Model $model)
    {
        // Captures any Bank Reconcilled
        if (isset($model->reconcilableRelations)) {
            foreach ($model->reconcilableRelations as $relation) {
                // Check if relation is loaded, if not load
                $model->loadMissing($relation);

                foreach ($model->$relation as $child) {
                    if (method_exists($child, 'bankTransactions') && $child->bankTransactions()->exists()) {
                        // Stop deletion with clear error
                        // throw new \Exception("Cannot delete project because {$relation} has reconciled records.");
                        throw ValidationException::withMessages(["Cannot delete project because {$relation} has reconciled records."]);
                    }
                }
            }
        }

        // If safe → cascade force delete children that has been softdeleted
        if (isset($model->softDeletableRelations)) {
            foreach ($model->softDeletableRelations as $relation) {
                foreach ($model->$relation as $child) {
                    $child->forceDelete();
                }
            }
        }

        // If safe → cascade delete children
        if (isset($model->deletableRelations)) {
            foreach ($model->deletableRelations as $relation) {
                foreach ($model->$relation as $child) {
                    $child->delete();
                }
            }
        }

    }

    public function restoring(Model $model)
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
                ->event('restored')
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'column' => class_basename($model),
                    'old' => $attributes,
                    'new' => null
                ])
                ->log("restored");
    }

}
