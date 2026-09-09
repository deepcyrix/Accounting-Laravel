<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Inflows\AcknowledgementReceipt;

class AcknowledgementReceiptTransactions extends ModelTransactions
{
    protected string $modelClass = AcknowledgementReceipt::class;
    protected array $with = ['project'];
    protected string $pageName = 'acknowledgementReceiptTransactionsPage';
    protected string $amountColumn = 'amount';

    protected function statusNames(): array
    {
        return ['Received'];
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
