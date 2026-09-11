<?php

namespace App\Livewire\Banking\TransactionRecon;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

abstract class ModelTransactions extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $bankTransaction;
    public string $mode = 'multiple';
    public string $search = '';
    public array $selectedCodes = [];
    public float $allocationAmount = 0;

    protected $listeners = [
        'reconciliation-state-updated' => 'updateReconciliationState',
    ];

    protected string $modelClass;
    protected array $with = [];
    protected string $pageName = 'page';
    protected string $amountColumn = 'amount';
    protected bool $excludePaymentRequests = false;

    public function mount(): void
    {
        $this->pageName .= ucfirst($this->mode);
    }

    public function updatedSearch(): void
    {
        $this->resetPage($this->pageName);
    }

    public function select(string $code): void
    {
        if ($this->allocationAmount <= 0) {
            return;
        }

        $transaction = $this->query()->where('code', $code)->first();

        if (! $transaction || in_array($code, $this->selectedCodes, true)) {
            return;
        }

        $bankAmount = (float) $this->allocationAmount;
        $amount = $this->transactionAmount($transaction);

        $allocated_amount = $this->mode === 'partial'
            ? $this->partialOutstandingAmount($transaction)
            : min($amount, $bankAmount);
        $outstanding_balance = max(0, $amount - $allocated_amount);

        $this->dispatch('reconciliation-selected', data: [
            'code' => $transaction->getCode(),
            'amount' => $amount,
            'details' => $transaction->getDetails(),
            'allocated_amount' => $allocated_amount,
            'outstanding_balance' => $outstanding_balance,
            'bank_transactions' => $transaction->relationLoaded('bankTransactions')
                ? $transaction->bankTransactions
                : collect([]),
            'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
            'vouchers' => $transaction->getVouchers(),
        ]);
    }

    public function updateReconciliationState(array $selectedCodes, float $allocationAmount): void
    {
        $this->selectedCodes = $selectedCodes;
        $this->allocationAmount = $allocationAmount;
    }

    public function query(): Builder
    {
        $query = $this->modelClass::organizationWide()
            ->with($this->with)
            ->search($this->search)
            ->whereNotIn('code', $this->selectedCodes);

        if ($this->modelClass == "App\Models\Inflows\OtherInflow") {
            $query->whereHas('otherInflowPeriod');
        }

        if ($this->mode === 'partial') {
            $query->with('bankTransactions');
            $query->whereHas('bankTransactions');
            $query->whereHas('bankTransactions', function ($bankTransactions) {
                $bankTransactions->where('outstanding_amount', '>', 0);
            });
            
        } else {
            $query->whereDoesntHave('bankTransactions');
            if ($this->excludePaymentRequests) {
                $query->whereDoesntHave('paymentRequests');
            }
        }

        return $this->applyStatus($query);
    }

    protected function applyStatus(Builder $query): Builder
    {
        return $query->whereHas('latestStatus', function ($status) {
            $status->whereIn('name', $this->statusNames());
        });
    }

    protected function statusNames(): array
    {
        return ['Active'];
    }

    protected function transactionAmount($transaction): float
    {
        return (float) $transaction->getAmount();
    }

    protected function partialOutstandingAmount($transaction): float
    {
        $allocatedAmount = $transaction->bankTransactions->sum(
            fn ($bankTransaction) => (float) $bankTransaction->pivot->allocated_amount
        );

        return max(0, $this->transactionAmount($transaction) - $allocatedAmount);
    }

    protected function applyModeFilter(Builder $query): Builder
    {
        $bankAmount = (float) ($this->bankTransaction->deposit ?: $this->bankTransaction->withdrawal);

        if ($this->mode === 'exact') {
            return $query->where($this->amountColumn, $bankAmount);
        }

        if ($this->mode === 'multiple') {
            return $query->where($this->amountColumn, '!=', $bankAmount);
        }

        return $query;
    }

    protected function rows(): LengthAwarePaginator
    {
        $query = $this
            ->query()
            ->tap(fn (Builder $query) => $this->applyModeFilter($query))
            ->orderByDesc($this->amountColumn);

        $pageSize = 10; // Number of items per page
        $paginator = $query->paginate($pageSize, ['*'], $this->pageName);

        $transactions = $paginator->getCollection()->map(function ($transaction) {
            $pivot = $transaction->bankTransactions
                ->where('code', $this->bankTransaction->code)
                ->first();
            $outstandingBalance = 0;
            if ($this->mode === 'partial') {
                $pivot = $transaction->bankTransactions->where('code', $this->bankTransaction->code)->first();

                $outstandingBalance = $this->partialOutstandingAmount($transaction);
            }

            $bank_transactions = $transaction->relationLoaded('bankTransactions')
                ? $transaction->bankTransactions
                : collect([]);

            return [
                'code' => $transaction->getCode(),
                'amount' => $this->transactionAmount($transaction),
                'details' => $transaction->getDetails(),
                'outstanding_balance' => $outstandingBalance,
                'bank_transactions' => $bank_transactions,
                'allocated_amount' => $pivot ? $pivot->pivot->allocated_amount : 0,
                'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
                'vouchers' => $transaction->getVouchers(),
            ];
        });

        $paginator->setCollection($transactions->values());

        return $paginator;
    }

    abstract protected function viewName(): string;

    public function render()
    {
        return view($this->viewName(), [
            'transactions' => $this->rows(),
        ]);
    }
}
