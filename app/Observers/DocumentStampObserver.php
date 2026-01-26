<?php

namespace App\Observers;

use App\Models\Approvable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DocumentStampObserver
{


    public function approvedMethod(Model $model, $type = null)
    {
         // Ensure the model has an approvers() relationship
        if (! method_exists($model, 'approvers')) {
            return;
        }
        
        $user = auser();
        $position = $user->userPosition?->select('position')->where('organization_id', $model->organization->id)
            ->where('user_id', $user->id)
            ->first()
            ?->position ?? null;

        $approver = new Approvable([
            'date_approved' => Carbon::now()->format('Y-m-d H:i:s'),
            'position' => $position ?? null,
            'creator_id' => $user->id,
            'organization_id' => $model->organization->id,
            'type' => $type ?? 'preparer',
        ]);

        $model->approvers()->save($approver);

    }


    /**
     * Handle the model "created" event.
     *
     * @return void
     */
    public function created(Model $model)
    {
        $this->approvedMethod($model);
    }
}
