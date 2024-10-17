<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use Livewire\Component;

class TransactionDetailsForm extends Component
{
    public $cipher;

    public $state;

    public $bankAcct;

    public $bank_transaction;

    public $deposit;

    public $withdrawal;

    public $running_balance;

    public $transaction_date;

    protected $listeners = [
        'setCipher',
        'editMode' => 'editMode',
        'readMode' => 'readMode',
        'updateDeposit' => 'updateDeposit',
        'updateWithdrawal' => 'updateWithdrawal',
    ];

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
        $this->state = 'readonly';
    }

    public function setCipher($cipher)
    {
        $this->cipher = $cipher;
    }

    public function editMode()
    {
        $this->state = 'edit';
    }

    public function readMode()
    {
        $this->state = 'readonly';
    }

    public function updateDeposit($value)
    {
        $this->updateRunningBalance(deposit: $value);
        $this->dispatch('input_event');
    }

    public function updateWithdrawal($value)
    {
        $this->updateRunningBalance(withdrawal: $value);
        $this->dispatch('input_event');
    }

    protected function updateRunningBalance($deposit = null, $withdrawal = null)
    {
        $this->previousBalance($this->cipher);

        // Update running balance based on the current deposit and withdrawal
        $this->running_balance += $this->formatCurrencyToFloat($deposit);
        $this->running_balance -= $this->formatCurrencyToFloat($withdrawal);

    }

    public function previousBalance($code) 
    {
        $decipher = null;
        if ($code) {
            $decipher = decrypt($code);
        }
        $date = $this->transaction_date;
        $transaction = BankTransaction::
            accountWide($this->bankAcct->id)
            ->organizationWide()
            ->where('code', $decipher)
            ->first();

        if (! $transaction) {
            $transaction = BankTransaction::
                accountWide($this->bankAcct->id)
                ->organizationWide()
                ->where('date', '<=', $this->transaction_date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();
        }
        if ($transaction) {
            $this->running_balance = $transaction->previousBalance;
        }
        else if ($this->bankAcct->opening_date <= $this->transaction_date){
            $this->running_balance = $this->bankAcct->opening_balance;
        }
        else {
            $this->running_balance = 0;
        }
    }

    public function formatCurrencyToFloat($value)
    {
        // Remove commas from 'unit_cost' string and convert it to float
        $formatted_value = floatval(str_replace(',', '', $value));
        return $formatted_value;
    }

    public function resetAmounts()
    {
        // $this->transaction_date = Carbon::now()->format('Y-m-d');
        // $this->running_balance = null;
        // $this->deposit = null;
        // $this->withdrawal = null;
    }

    public function render()
    {
        // $bank_transaction = null;
        
        if ($this->cipher) {
            try {
                $decipher = decrypt($this->cipher);
                $this->bank_transaction = BankTransaction::where('code', $decipher)
                    ->first();
                $this->transaction_date = $this->bank_transaction->date;
                if ($this->state == 'readonly'){
                    $this->running_balance = $this->bank_transaction->balance;
                }
            } catch (\Exception $e) {
                // Handle decryption failure or any other errors gracefully
                $this->bank_transaction = null;
            }
        }

        return view(
            'livewire.banking.transaction-details-form', 
            [
                'bank_transaction' => $this->bank_transaction,
            ]
        );
    }
}
