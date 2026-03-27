<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class BankingObserver
{
    /**
     * Handle the model "updated" event.
     *
     * @return void
     */
    public function updated(Model $model)
    {
        // tracelog($model, 'updated');
        $original = $model->getOriginal(); // For Activity log old property
        // Activity Log
        $changes = collect($model->getChanges())
        ->except([
            'account_number',
            'created_at', 
            'updated_at',
            'transactionable_type',
            'transactionable_id',
            'level',
            // Add Columns not to be recorded
        ]);
        if ($changes->isNotEmpty()) {
            activity()
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(auser())
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'old' => collect($original)->only(array_keys($changes->toArray())), // Capture old values for changed attributes
                    'new' => $changes, // Get only the changed attributes
                ])
                ->event('updated')
                ->log("updated");
        }
    }

    /**
     * Handle the model "created" event.
     *
     * @return void
     */
    public function created(Model $model)
    {
        // $log = 'created';
        // tracelog($model, $log);
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser())
            ->event('created')
            ->log("created");
    }

    /**
     * Handle the model "created" event.
     * @param Model $model
     * @return void
     */
    public function deleting(Model $model)
    {
        if ($model instanceof(\App\Models\Banking\BankTransaction::class)) {

            $hasReconciled = $model->paymentRequests()->exists() ||
                        $model->cashVouchers()->exists() ||
                        $model->checkVouchers()->exists() ||
                        $model->telexVouchers()->exists() ||
                        $model->disbursementVouchers()->exists() ||
                        $model->budgetAllocations()->exists() ||
                        $model->invoices()->exists() ||
                        $model->acknowledgementReceipts()->exists() ||
                        $model->otherInflows()->exists();
            if ($hasReconciled) {
                throw ValidationException::withMessages([
                    'banking_delete' => 'This record cannot be deleted because it is currently reconciled from a transaction.',
                ]);
            }
        }

        if ($model instanceof(\App\Models\Banking\BankAccount::class)){
            $hasReconciledTransaction = $model->transactions()
                    ->where(function ($query) {
                        $query->whereHas('paymentRequests')
                            ->orWhereHas('cashVouchers')
                            ->orWhereHas('checkVouchers')
                            ->orWhereHas('telexVouchers')
                            ->orWhereHas('disbursementVouchers')
                            ->orWhereHas('budgetAllocations')
                            ->orWhereHas('invoices')
                            ->orWhereHas('acknowledgementReceipts')
                            ->orWhereHas('otherInflows');
                    })
                    ->exists();

            if ($hasReconciledTransaction) {
                throw ValidationException::withMessages([
                    'banking_delete' => 'This record cannot be deleted because some of its transactions is reconciled.',
                ]);
            }
        }
    }

    /**
     * Handle the model "deleted" event.
     *
     * @return void
     */
    public function deleted(Model $model)
    {
        // tracelog($model, 'deleted');
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser())
            ->event('deleted')
            ->log("deleted");
    }

    /**
     * Handle the model "restored" event.
     *
     * @return void
     */
    public function restored(Model $model)
    {
        // tracelog($model, 'restored');
        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser())
            ->event('restored')
            ->log("restored");
    }

    /**
     * Handle the model "uploaded" event.
     * This is a custom event set in model.
     *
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
     * @return void
     */
    public function submitted(Model $model)
    {
        tracelog($model, 'submitted');
    }
}
