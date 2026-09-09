<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\BudgetAllocation;

class BudgetAllocationTransactions extends ModelTransactions
{
    protected string $modelClass = BudgetAllocation::class;
    protected array $with = ['payee', 'project', 'bankTransactions'];
    protected string $pageName = 'budgetAllocationTransactionsPage';
    protected string $amountColumn = 'total_amt';
    protected bool $excludePaymentRequests = true;

    protected function statusNames(): array
    {
        return ['Active'];
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
