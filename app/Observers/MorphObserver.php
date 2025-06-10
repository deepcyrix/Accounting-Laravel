<?php

namespace App\Observers;

use App\Models\Approvable;
use App\Models\StatusFlag;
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
        $user = auser();
        $position = $user->userPosition?->select('position')->where('organization_id', $model->organization->id)
            ->where('user_id', $user->id)
            ->first()
            ?->position ?? null;
        $approver = new Approvable([
            'date_approved' => Carbon::now()->format('Y-m-d H:i:s'),
            'position' => $position ?? null,
            'creator_id' => $user->id,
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

    public function approvedChild(Model $model)
    {
        if ($model instanceof(\App\Models\Outflows\BudgetAllocation::class)) {
            $period = $model->budgetAllocationPeriod;
            $allReceived = $period->budgetAllocations->every(function ($inflow) {
                return optional($inflow->latestStatus)->name === 'Processed';
            });

            if ($allReceived) {
                $latestInflow = $period->budgetAllocations()->latest('processed_date')->first();
                $status = new StatusFlag([
                    'name' => 'Processed',
                    'date' => $latestInflow->received_date,
                    'remarks' => "Budget Allocation set as completed",
                ]);
                $period->statusFlags()->save($status);
                tracelog($period, 'set as completed');
            }
        }
    }

    public function revertStatus(Model $model)
    {
        $status = $model->latestStatus;
        $second_status = $model->statusFlags()->latest()->skip(1)->first();
        $status->delete();
        tracelog($model, "reverted to $second_status->name");
        if ($model instanceof(\App\Models\Outflows\BudgetAllocation::class)) {
            $this->budgetAllocationPeriodRevert($model);
        }
    }


    private function budgetAllocationPeriodRevert(Model $model)
    {
        $period = $model->budgetAllocationPeriod;
        $allReceived = $period->budgetAllocations->every(function ($allocation) {
            return optional($allocation->latestStatus)->name === 'Processed';
        });

        if (!$allReceived) {
            $status = $period->latestStatus;
            $second_status = $period->statusFlags()->latest()->skip(1)->first();
            $status->delete();
            tracelog($period, "reverted to $second_status->name");
        }
    }

}
