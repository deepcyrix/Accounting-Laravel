<?php

namespace App\Http\Livewire;

use App\Models\Banking\BankBalance as BankingBankBalance;
use Livewire\Component;

class BankBalance extends Component
{
    public int $amount = 20;

    public $bankAccountId;

    public function mount($bankAccountId)
    {
        $this->bankAccountId = $bankAccountId;
    }

    public function render()
    {
        $balanceCount = BankingBankBalance::accountWide($this->bankAccountId)->count();
        $bankBalances = BankingBankBalance::query()
            ->with(['bankAccount', 'bankAccount.currency'])
            ->accountWide($this->bankAccountId)
            ->limit($this->amount)
            ->latest()
            ->get()
            ->groupBy(fn ($balance) => $balance->date);

        return view('livewire.bank-balance', array_merge(
            compact('bankBalances', 'balanceCount'),
            ['amount' => $this->amount]
        ));
    }

    public function load()
    {
        $this->amount = $this->amount + 20;
    }
}
