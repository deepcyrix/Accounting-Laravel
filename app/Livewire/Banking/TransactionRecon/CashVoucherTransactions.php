<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\CashVoucher;

class CashVoucherTransactions extends ModelTransactions
{
    protected string $modelClass = CashVoucher::class;
    protected array $with = ['payee', 'bankTransactions'];
    protected string $pageName = 'cashVoucherTransactionsPage';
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
