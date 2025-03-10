<?php

namespace App\Rules\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class ValidTransactionDateRule implements Rule
{

    protected $table;
    protected $column;
    protected $customMessage;

    public function __construct($table,$column,$customMessage)
    {
        $this->table = $table;
        $this->column = $column;
        $this->customMessage = $customMessage;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $bank_account = BankAccount::findOrFail(request()->bank_account_id);
        $transaction = BankTransaction::
                accountWide(request()->bank_account_id)
                ->organizationWide()
                ->where('date', '<=', request()->transaction_date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();

        $future_transaction = BankTransaction::
                accountWide($bank_account->id)
                ->organizationWide()
                ->where('date', '>=', $transaction->date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();

        if (request()->transaction_date < $bank_account->opening_date || empty($transaction)) {
            return false;
        }
        else if ($transaction->recon_status == "reconciled" && $transaction->date != $future_transaction->date) {
            return false;
        }

        return true;
    }

    public function message()
    {
        return $this->customMessage ?? 'The selected '.$this->column.' is invalid.';
    }
}
