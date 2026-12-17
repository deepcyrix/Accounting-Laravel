<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\SliTransaction;
use Illuminate\Database\Eloquent\Builder;

class SliTransactionTransactions extends ModelTransactions
{
    protected string $modelClass = SliTransaction::class;

    protected array $with = ['bankTransactions'];

    protected string $pageName = 'sliTransactionTransactionsPage';

    protected string $amountColumn = 'amount_vat';

    public function query(): Builder
    {
        $query = parent::query();

        if (! $this->bankTransaction || $this->bankTransaction->withdrawal <= 0) {
            return $query->whereRaw('1 = 0');
        }

        return $query;
    }

    protected function applyStatus(Builder $query): Builder
    {
        return $query;
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
