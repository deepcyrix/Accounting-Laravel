<?php

namespace App\Observers;

use App\Models\Approvable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class MorphObserver
{
    
    /**
     * Handle the model "approved" event.
     * This is a custom event set in model.
     *
     * @return void
     */
    public function approved(Model $model)
    {
        $approver = new Approvable([
            'date_approved' => Carbon::now()->format('Y-m-d H:i:s'),
            'creator_id' => auser()->id,
            'organization_id' => $model->organization->id
        ]);

        $model->approvers()->save($approver);

        $creator = $approver->creator ?? 1; // 1 is the ID of admin

        activity()
        ->performedOn($model)
        ->useLog($model->getTable())
        ->causedBy($creator->id)
        ->withProperties([
            'organization_id' => $model->organization->id,
            'approval_id' => $approver->code,
        ])
        ->log("marked approved");

    }

}
