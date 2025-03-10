<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;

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

    #[On('reset_date')]
    public function resetDate()
    {
        $this->transaction_date = Carbon::now()->format('Y-m-d');
        $this->previousBalance();
    }

    protected function updateRunningBalance()
    {
        $this->previousBalance();

        // Update running balance based on the current deposit and withdrawal
        $newBalance = $this->running_balance 
            + $this->formatCurrencyToFloat($this->deposit) 
            - $this->formatCurrencyToFloat($this->withdrawal);

        // Format the number before updating
        $this->running_balance = number_format($newBalance, 2, '.', ',');
    }

    public function previousBalance() {
        $decipher = null;
        $transaction = BankTransaction::
            accountWide($this->bankAcct->id)
            ->organizationWide()
            ->where('date', '<=', $this->transaction_date)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->first();
        if ($transaction) {
            $future_transaction = BankTransaction::
                accountWide($this->bankAcct->id)
                ->organizationWide()
                ->where('date', '>=', $transaction->date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();
            
            if($transaction->recon_status == "reconciled" && $transaction->date != $future_transaction->date) {
                $this->running_balance = 0;
                $this->dispatch('invalid_date_reconciled');
            }
            $this->running_balance = $transaction->balance;
        }
        else if ($this->bankAcct->opening_date <= $this->transaction_date){
            $this->running_balance = $this->bankAcct->opening_balance;
        }
        else if ($this->transaction_date < $this->bankAcct->opening_date) {
            $this->running_balance = 0;
            $this->dispatch('invalid_date');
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
