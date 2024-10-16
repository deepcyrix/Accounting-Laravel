<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Livewire\Component;

class TransactionForm extends Component
{

    public $bankAcct;

    public $transaction_date;

    public $deposit;

    public $withdrawal;

    public $running_balance;

    protected $rules = [
        'transaction_date' => 'date',
    ];

    protected $listeners = [
        'reset' => 'resetAmounts',
    ];

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
        $this->transaction_date = Carbon::now()->format('Y-m-d');
        $this->running_balance = 0;
        $this->deposit = 0;
        $this->withdrawal = 0;
    }

    public function updatedTransactionDate()
    {
        $this->validateOnly('transaction_date');
        $this->updateRunningBalance();
        $this->dispatch('input_event');
    }

    public function updatedDeposit()
    {
        $this->validateOnly('deposit');
        $this->updateRunningBalance();
        $this->dispatch('input_event');
    }

    public function updatedWithdrawal()
    {
        $this->validateOnly('withdrawal');
        $this->updateRunningBalance();
        $this->dispatch('input_event');
    }

    protected function updateRunningBalance()
    {
        $this->previousBalance();

        // Update running balance based on the current deposit and withdrawal
        $this->running_balance += $this->formatCurrencyToFloat($this->deposit);
        $this->running_balance -= $this->formatCurrencyToFloat($this->withdrawal);
    }

    public function previousBalance() {
        $decipher = null;
        // if ($code) {
        //     $decipher = decrypt($code);
        // }
        // $transaction = BankTransaction::
        //     accountWide($bank_account_id)
        //     ->organizationWide()
        //     ->where('code', $decipher)
        //     ->where('date', '<=', $date)
        //     ->orderBy('date', 'desc')
        //     ->orderBy('level', 'desc')
        //     ->first();
        // if (! $transaction) {
            $transaction = BankTransaction::
                accountWide($this->bankAcct->id)
                ->organizationWide()
                ->where('date', '<=', $this->transaction_date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();
        // }
        if ($transaction) {
            $this->running_balance = $transaction->balance;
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
        $this->transaction_date = Carbon::now()->format('Y-m-d');
        $this->running_balance = null;
        $this->deposit = null;
        $this->withdrawal = null;
    }


    public function render()
    {
        return view(
            'livewire.banking.transaction-form',
            [
                'bankAcct' => $this->bankAcct,
            ]
        );
    }
}
