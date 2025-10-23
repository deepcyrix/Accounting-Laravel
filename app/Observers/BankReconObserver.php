<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class BankReconObserver
{
    /**
     * Handle the model "deleting" event.
     * Mainly prevent deletion if this model has reconciled value to Bank.
     *
     * @return void
     */
    public function deleting (Model $model)
    {
        // Check if the model has a 'bankTransactions' relationship method
        if (method_exists($model, 'bankTransactions')) {
            // Lazy-load if not already loaded
            $bankTransactions = $model->bankTransactions()->exists();

            if ($bankTransactions) {
                throw ValidationException::withMessages([
                    'bank_reconciliation' => 'This record cannot be deleted because it is already reconciled with a bank transaction.',
                ]);
            }
        }
    }
}
