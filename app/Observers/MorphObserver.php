<?php

namespace App\Observers;

use App\Models\Approvable;
use App\Models\Reports\ScenarioReport;
use App\Models\StatusFlag;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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
        $this->approvedMethod($model, 'approver');
        handleReviewNotification($model, 'approved', 'approved');
    }

    public function approvedReview(Model $model)
    {
        $this->approvedMethod($model, 'reviewer');
    }

    public function approvedMethod(Model $model, $type = null)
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
            'organization_id' => $model->organization->id,
            'type' => $type ?? 'approver',
        ]);

        $model->approvers()->save($approver);

        $creator = $approver->creator ?? 1; // 1 is the ID of admin

        if ($type == 'reviewer') {
            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy($creator->id)
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'review_id' => $approver->code,
                ])
                ->log("marked reviewed");

        } else{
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
    public function addToScenario(Model $model)
    {
        $scenarios = ScenarioReport::organizationWide()
            ->withTrashed()
            ->orderBy('created_at')
            ->get();

        foreach ($scenarios as $scenario) {
            $model->scenarios()->attach($scenario->id, ['included' => true]);
        }
    }

    public function approvedChild(Model $model)
    {
        if ($model instanceof(\App\Models\Outflows\BudgetAllocation::class)) {
            $period = $model->budgetAllocationPeriod;
            $allReceived = $period->budgetAllocations->every(function ($inflow) {
                $status = optional($inflow->latestStatus)->name;
                return in_array($status, ['Processed', 'Payment Request Initiated']);
            });

            if ($allReceived) {
                $latestInflow = $period->budgetAllocations()->latest('processed_date')->first();
                $status = new StatusFlag([
                    'name' => 'Processed',
                    'date' => $latestInflow->processed_date,
                    'remarks' => "Budget Allocation set as completed",
                ]);
                $period->statusFlags()->save($status);
                tracelog($period, 'set as completed');
            }
        }

        if ($model instanceof(\App\Models\Inflows\OtherInflow::class)) {
            $period = $model->otherInflowPeriod;
            $allReceived = $period->otherInflows->every(function ($inflow){
                $status = optional($inflow->latestStatus)->name;
                return in_array($status, ['Received']);
            });

            if ($allReceived) {
                $latestInflow = $period->otherInflows()->latest('received_date')->first();
                $status = new StatusFlag([
                    'name' => 'Received',
                    'date' => $latestInflow->received_date,
                    'remarks' => "Other Inflow set as completed",
                ]);
                $period->statusFlags()->save($status);
                tracelog($period, "set as completed");
            }
        }
    }

    public function revertStatus(Model $model)
    {
        $status = $model->latestStatus;
        $second_status = $model->statusFlags()->latest()->skip(1)->first();
        if (! $second_status) {
            $status->delete();
            tracelog($model, "reverted to Draft");
        } else {
            $status->delete();
            tracelog($model, "reverted to $second_status->name");
        }
        // if ($model instanceof(\App\Models\Outflows\BudgetAllocation::class)) {
        //     $this->budgetAllocationPeriodRevert($model);
        // }
    }

    public function revertAdvanceStatus(Model $model)
    {
        $modelName = singularize(class_basename($model));
        while ($model->latestStatus && $model->latestStatus->name !== 'uploaded') {
            $model->latestStatus->delete();
            $model->refresh(); // Refresh the model to get updated latestStatus
        }
        tracelog($model, "reverted to Pending Liquidation");
        $model->actual_amt = 0;
        $model->variance = null;
        $model->variance_value = null;
        $model->saveQuietly();
        foreach ($model->liquidations as $entry) {
            $entry->delete();
        }
        $model->cashReturn()->delete();
        $model->reimbursement()->delete();
    }

    public function setCompleted(Model $model)
    {
        if ($model->bankTransactions->sum('pivot.allocated_amount') < floatval($model->getAmount())) {

        }
        else {
            $statusName = '';
            $date = date('Y-m-d');
            if ($model instanceof(\App\Models\Outflows\BudgetAllocation::class)) {
                $statusName = 'Processed';
                $date = $model->processed_date;
            }
            else if ($model instanceof(\App\Models\Inflows\OtherInflow::class)) {
                $statusName = 'Received';
                $date = $model->received_date;
            }
            $status = new StatusFlag([
                'name' => "{$statusName}",
                'date' => $date,
                'remarks' => "set as completed",
            ]);
            $model->statusFlags()->save($status);
            tracelog($model, 'set as completed');
            $model->approvedChild();
        }

    }

}
