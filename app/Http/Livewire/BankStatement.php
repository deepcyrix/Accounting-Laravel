<?php

namespace App\Http\Livewire;

use App\Models\Banking\BankStatement as BankingBankStatement;
use Livewire\Component;

class BankStatement extends Component
{
    public int $amount = 10;

    public $bankAccountId;

    public function mount($bankAccountId)
    {
        $this->bankAccountId = $bankAccountId;
    }

    public function render()
    {
        $bankStatements = BankingBankStatement::
            accountWide($this->bankAccountId)
            ->has('attachments')
            ->with('attachments')
            ->latest()
            ->paginate($this->amount);
            dd($bankStatements);

        return view('livewire.bank-statement', compact('bankStatements'));
    }

    public function load()
    {
        $this->amount = $this->amount + 10;
    }
}
