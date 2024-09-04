<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class CollectionHistoryObserver
{

    /**
     * Handle the CollectionHistory "updated" event.
     */
    public function updated(Model $model): void
    {
        $original = $model->getOriginal(); // For Activity log old property
        // Activity Log
        $changes = collect($model->getChanges())
        ->except([
            'account_number',
            'created_at', 
            'updated_at',
            'transactionable_type',
            'transactionable_id',
            // Add Columns not to be recorded
        ]);
        if ($changes->isNotEmpty()) {
            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(auser())
                ->withProperties([
                    'organization_id' => $model->organization->id ?? auser()->organization->id,
                    'old' => collect($original)->only(array_keys($changes->toArray())), // Capture old values for changed attributes
                    'new' => $changes, // Get only the changed attributes
                ])
                ->event('updated')
                ->log("updated");
        }
    }
}
