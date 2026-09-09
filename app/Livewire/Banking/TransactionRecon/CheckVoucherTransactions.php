<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\CheckVoucher;

class CheckVoucherTransactions extends ModelTransactions
{
    protected string $modelClass = CheckVoucher::class;
    protected array $with = ['payee', 'bankTransactions'];
    protected string $pageName = 'checkVoucherTransactionsPage';
    protected string $amountColumn = 'total_amt';
    protected bool $excludePaymentRequests = true;

    protected function statusNames(): array
    {
        return ['uploaded', 'approved'];
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
