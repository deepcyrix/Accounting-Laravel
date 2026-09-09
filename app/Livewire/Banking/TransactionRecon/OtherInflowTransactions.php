<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Inflows\OtherInflow;

class OtherInflowTransactions extends ModelTransactions
{
    protected string $modelClass = OtherInflow::class;
    protected array $with = ['customer', 'project'];
    protected string $pageName = 'otherInflowTransactionsPage';
    protected string $amountColumn = 'total_expected_amt';

    protected function statusNames(): array
    {
        return ['Active'];
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
