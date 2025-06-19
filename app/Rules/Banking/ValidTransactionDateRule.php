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
    protected $bank_account_id;
    protected $transaction_date;


    public function __construct($table,$column,$customMessage, $bank_account_id, $transaction_date)
    {
        $this->table = $table;
        $this->column = $column;
        $this->customMessage = $customMessage;
        $this->bank_account_id = $bank_account_id;
        $this->transaction_date = date('Y-m-d',strtotime($transaction_date));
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
        $bank_account = BankAccount::findOrFail($this->bank_account_id);
        $transaction = BankTransaction::
                accountWide($this->bank_account_id)
                ->where('organization_id', $bank_account->organization->id)
                ->where('date', '<=', $this->transaction_date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();

        if (empty($transaction)) {
            if ($this->transaction_date < $bank_account->opening_date) {
                return false;
            }
            else {
                return true;
            }
        }

        $future_transaction = BankTransaction::
                accountWide($bank_account->id)
                ->where('organization_id', $bank_account->organization->id)
                ->when($transaction, function($query) use($transaction){
                    $query->where('date', '>=', $transaction->date);
                })
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();

        if ($transaction->recon_status == "reconciled" && $transaction->date != $future_transaction->date) {
            return false;
        }

        return true;
    }

    public function message()
    {
        return $this->customMessage ?? 'The selected '.$this->column.' is invalid.';
    }
}
