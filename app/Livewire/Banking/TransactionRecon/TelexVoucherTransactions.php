<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\TelexVoucher;

class TelexVoucherTransactions extends ModelTransactions
{
    protected string $modelClass = TelexVoucher::class;
    protected array $with = ['payee', 'bankTransactions'];
    protected string $pageName = 'telexVoucherTransactionsPage';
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
