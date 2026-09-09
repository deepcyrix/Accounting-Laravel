<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Inflows\Invoice;
use Illuminate\Database\Eloquent\Builder;

class InvoiceTransactions extends ModelTransactions
{
    protected string $modelClass = Invoice::class;
    protected array $with = ['customer', 'project'];
    protected string $pageName = 'invoiceTransactionsPage';
    protected string $amountColumn = 'total';

    protected function statusNames(): array
    {
        return ['Fully collected', 'Tax certificate on-hand'];
    }

    protected function applyStatus(Builder $query): Builder
    {
        return $query->whereHas('statusFlags', function ($status) {
            $status->whereIn('name', $this->statusNames())
                ->where('id', function ($latest) {
                    $latest->selectRaw('MAX(id)')
                        ->from('status_flags')
                        ->whereColumn('flaggable_id', 'invoices.id')
                        ->where('status_flags.flaggable_type', Invoice::class);
                });
        });
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
