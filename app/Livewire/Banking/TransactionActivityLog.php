<?php

namespace App\Livewire\Banking;

use App\Models\Activity;
use App\Models\Banking\BankTransaction;
use Livewire\Component;
use Livewire\Attributes\On;

class TransactionActivityLog extends Component
{

    public $cipher;

    public $bankAcct;

    public $state;

    public $bank_transaction;

    public $activities;

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
        $this->state = 'readonly';
        $this->activities = collect();
    }

    #[On('setCipher')] 
    public function setCipher($cipher)
    {
        $this->cipher = $cipher;
        $this->state = 'readonly';
    }

    public function render()
    {
        if ($this->cipher) {
            $decipher = decrypt($this->cipher);
            $this->bank_transaction = BankTransaction::where('code', $decipher)
                ->first();
            $this->activities = Activity::where('subject_type', 'App\Models\Banking\BankTransaction')
                    ->where('subject_id', $this->bank_transaction->id)
                    ->where('event', '!=', null)
                    ->orderBy('created_at','desc')
                    ->get();
        }

        return view('livewire.banking.transaction-activity-log',[ 
            'activities' => $this->activities,
        ]);
    }
}
