<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use App\Models\Inflows\AcknowledgementReceipt;
use Livewire\Component;

class TransactionReconDetails extends Component
{
    public $bankAcct;

    public $cipher;

    public $state;

    public $status;

    public $bank_transaction;

    public $reconcileds;

    public $selectedReconcileds;

    public $amount;

    public string $activeMultipleModel = 'payment-request-transactions';

    public string $activeExactModel = 'payment-request-transactions';

    public string $activePartialModel = 'payment-request-transactions';

    protected $listeners = [
        'setCipher',
        'editMode' => 'editMode',
        'readMode' => 'readMode',
        'confirmReconciliation' => 'confirmReconciliation',
        'reconciliation-selected' => 'selectReconcileFromChild',
    ];

    public function mount($bankAcct): void
    {
        $this->bankAcct = $bankAcct;
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
        $this->reconcileds = collect();
    }

    public function setActiveModel(string $section, string $model): void
    {
        $property = match ($section) {
            'multiple' => 'activeMultipleModel',
            'exact' => 'activeExactModel',
            'partial' => 'activePartialModel',
            default => null,
        };

        if ($property) {
            $this->{$property} = $model;
        }
    }

    protected function setForAllocationAmount(): void
    {
        if (! $this->bank_transaction) {
            return;
        }

        $this->amount = $this->bank_transaction->deposit > 0
            ? $this->bank_transaction->deposit
            : ($this->bank_transaction->withdrawal > 0
                ? $this->bank_transaction->withdrawal
                : 0);
    }

    public function setCipher($cipher): void
    {
        $this->cipher = $cipher;
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
        $this->reconcileds = collect();

        $this->bank_transaction = BankTransaction::where('code', decrypt($cipher))
            ->with([
                'paymentRequests.bankTransactions',
                'paymentRequests.cashVouchers.latestStatus',
                'paymentRequests.checkVouchers.latestStatus',
                'paymentRequests.pettyCashVouchers.latestStatus',
                'paymentRequests.telexVouchers.latestStatus',
                'paymentRequests.disbursementVouchers.latestStatus',
                'budgetAllocations.bankTransactions',
                'sliTransactions.bankTransactions',
                'invoices.bankTransactions',
                'acknowledgementReceipts.histories',
                'acknowledgementReceipts.bankTransactions',
                'otherInflows.bankTransactions',
                'cashVouchers.bankTransactions',
                'checkVouchers.bankTransactions',
                'telexVouchers.bankTransactions',
                'disbursementVouchers.bankTransactions',
            ])
            ->first();

        $this->setForAllocationAmount();

        if (! $this->bank_transaction) {
            return;
        }

        $defaultModel = $this->bank_transaction->deposit > 0
            ? 'invoice-transactions'
            : 'payment-request-transactions';
        $this->activeMultipleModel = $defaultModel;
        $this->activeExactModel = $defaultModel;
        $this->activePartialModel = $defaultModel;

        $transactions = collect([
            ...$this->bank_transaction->paymentRequests,
            ...$this->bank_transaction->budgetAllocations,
            ...$this->bank_transaction->sliTransactions,
            ...$this->bank_transaction->cashVouchers,
            ...$this->bank_transaction->checkVouchers,
            ...$this->bank_transaction->telexVouchers,
            ...$this->bank_transaction->disbursementVouchers,
            ...$this->bank_transaction->invoices,
            ...$this->bank_transaction->acknowledgementReceipts,
            ...$this->bank_transaction->otherInflows,
        ]);

        $this->reconcileds = $transactions
            ->map(fn ($transaction) => $this->normalizeReconciled($transaction))
            ->filter()
            ->values();
        $this->selectedReconcileds = $this->reconcileds;
        $this->amount = max(0, $this->amount - $this->selectedReconcileds->sum('amount'));
    }

    protected function normalizeReconciled($transaction): ?array
    {
        $pivot = $transaction->bankTransactions
            ->where('code', $this->bank_transaction->code)
            ->first();

        if (! $pivot) {
            return null;
        }

        if ($transaction instanceof AcknowledgementReceipt && $transaction->histories->isNotEmpty()) {
            return null;
        }

        if ($transaction->paymentRequests?->isNotEmpty()) {
            return null;
        }

        $amount = $transaction->getAmount();
        $allocated = $transaction->bankTransactions->sum(
            fn ($bankTransaction) => $bankTransaction->pivot->allocated_amount
        );

        return [
            'code' => $transaction->getCode(),
            'amount' => $amount,
            'details' => $transaction->getDetails(),
            'allocated_amount' => $pivot->pivot->allocated_amount,
            'outstanding_balance' => $amount - $allocated,
            'bank_transactions' => $transaction->bankTransactions->toArray(),
            'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
            'vouchers' => $transaction->getVouchers(),
        ];
    }

    public function editMode(): void
    {
        $this->state = 'edit';
        $this->setForAllocationAmount();
        $this->amount = max(0, $this->amount - $this->selectedReconcileds->sum('amount'));
    }

    public function readMode(): void
    {
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
    }

    public function selectReconcileFromChild($data): void
    {
        if (! is_array($data) || $this->selectedReconcileds->contains('code', $data['code'] ?? null)) {
            return;
        }

        $allocated = min((float) ($data['allocated_amount'] ?? 0), (float) $this->amount);
        $data['allocated_amount'] = $allocated;
        // $data['outstanding_balance'] = max(0, (float) $data['amount'] - $allocated);
        $data['outstanding_balance'] = max(0, (float) $data['outstanding_balance']);
        $this->selectedReconcileds->push($data);
        $this->amount = max(0, $this->amount - $allocated);
        $this->dispatchReconciliationState();
    }

    public function removeReconcile($code): void
    {
        $item = $this->selectedReconcileds->firstWhere('code', $code);
        $this->selectedReconcileds = $this->selectedReconcileds
            ->reject(fn ($reconciled) => $reconciled['code'] === $code)
            ->values();

        if ($item) {
            $this->amount += $item['allocated_amount'];
        }

        $this->dispatchReconciliationState();
    }

    protected function dispatchReconciliationState(): void
    {
        $this->dispatch(
            'reconciliation-state-updated',
            selectedCodes: $this->selectedReconcileds->pluck('code')->values()->all(),
            allocationAmount: (float) $this->amount,
        );
    }

    public function confirmUnreconciliation($url, $datas): void
    {
        $this->dispatch('show-unrecon-modal', params: ['url' => $url, 'datas' => $datas]);
    }

    public function confirmReconciliation($url, $datas): void
    {
        $hasZero = collect($datas)->contains(fn ($data) => (float) $data['allocated_amount'] === 0.0);

        if ((float) $this->amount !== 0.0 || $hasZero) {
            $this->dispatch('show-mismatch-modal');

            return;
        }

        $this->dispatch('show-confirm-modal', params: ['url' => $url, 'datas' => $datas]);
    }

    public function render()
    {
        return view('livewire.banking.transaction-recon-details', [
            'reconcileds' => $this->reconcileds,
        ]);
    }
}
