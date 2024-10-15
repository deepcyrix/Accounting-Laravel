<?php

namespace App\Livewire\Banking;

use Livewire\Component;

class TransactionForm extends Component
{

    public $bankAcct;

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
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
