<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use Livewire\Component;

class TransactionDetailsForm extends Component
{
    public $cipher;

    protected $listeners = ['setCipher'];

    public function setCipher($cipher)
    {
        $this->cipher = $cipher;
    }


    public function render()
    {
        $bank_transaction = null;
        
        if ($this->cipher) {
            try {
                $decipher = decrypt($this->cipher);
                $bank_transaction = BankTransaction::where('code', $decipher)
                    ->first();
            } catch (\Exception $e) {
                // Handle decryption failure or any other errors gracefully
                // You can log the error if needed or return a message
                $bank_transaction = null;
            }
        }

        return view(
            'livewire.banking.transaction-details-form', 
            [
                'bank_transaction' => $bank_transaction,
            ]
        );
    }
}
