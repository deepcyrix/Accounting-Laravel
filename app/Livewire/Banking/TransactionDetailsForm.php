<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use Livewire\Component;

class TransactionDetailsForm extends Component
{
    public $cipher;

    public $state; //Edit or Read mode

    public $file_state = 'retain'; //Replace or Retain mode

    public $bankAcct;

    public $bank_transaction;

    public $description;
    
    public $reference;

    public $remarks;

    public $vat_input;

    public $vat_output;

    public $conversion_rate;

    public $statement_date;

    public $statement_reference;

    public $statement_description;

    public $statement_remarks;

    public $deposit;

    public $withdrawal;

    public $running_balance;

    public $transaction_date;

    protected $listeners = [
        'setCipher',
        'replaceFile' => 'replaceFile',
        'editModeForm' => 'editModeForm',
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
        $this->state = 'readonly';
    }

    public function replaceFile()
    {
        $this->file_state = 'replace';
    }

    public function editModeForm()
    {
        $this->state = 'edit';
    }

    public function readMode()
    {
        $this->state = 'readonly';
    }

    public function updateDeposit($value)
    {
        $this->deposit = $value;
        $this->updateRunningBalance(deposit: $value);
        $this->dispatch('input_event');
    }

    public function updateWithdrawal($value)
    {
        $this->withdrawal = $value;
        $this->updateRunningBalance(withdrawal: $value);
        $this->dispatch('input_event');
    }

    protected function updateRunningBalance($deposit = null, $withdrawal = null)
    {
        $this->previousBalance($this->cipher);

        // Update running balance based on the current deposit and withdrawal
        $newBalance = $this->running_balance 
            + $this->formatCurrencyToFloat($this->deposit) 
            - $this->formatCurrencyToFloat($this->withdrawal);

        // Format the number before updating
        $this->running_balance = number_format($newBalance, 2, '.', ',');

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
                    $this->running_balance = format2Dec($this->bank_transaction->balance);
                    $this->deposit = format2Dec($this->bank_transaction->deposit);
                    $this->withdrawal = format2Dec($this->bank_transaction->withdrawal);

                    //Other inputs
                    $this->description = $this->bank_transaction->desc;
                    $this->reference = $this->bank_transaction->reference;
                    $this->remarks = $this->bank_transaction->remarks;
                    $this->vat_input = $this->bank_transaction->vat_input !== null ? format2Dec($this->bank_transaction->vat_input) : null;
                    $this->vat_output = $this->bank_transaction->vat_output !== null ? format2Dec($this->bank_transaction->vat_output) : null;
                    $this->conversion_rate = $this->bank_transaction->conversion_rate !== null ? format2Dec($this->bank_transaction->conversion_rate) : null;

                    //Statements
                    if ($this->bank_transaction->bankStatements->count() > 0) {
                        $statement = $this->bank_transaction->bankStatements->first();
                        $this->statement_date = $statement->date;
                        $this->statement_reference = $statement->ref;
                        $this->statement_description = $statement->description;
                        $this->statement_remarks = $statement->remarks;
                    }
                    
                }
            } catch (\Exception $e) {
                // Handle decryption failure or any other errors gracefully
                $this->bank_transaction = null;
            }
        }

        $this->dispatch('input_event');
        return view(
            'livewire.banking.transaction-details-form', 
            [
                'bank_transaction' => $this->bank_transaction,
            ]
        );
    }
}
