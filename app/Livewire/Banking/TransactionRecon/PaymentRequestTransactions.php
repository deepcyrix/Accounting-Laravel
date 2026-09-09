<?php

namespace App\Livewire\Banking\TransactionRecon;

use App\Models\Outflows\PaymentRequest;
use Illuminate\Database\Eloquent\Builder;

class PaymentRequestTransactions extends ModelTransactions
{
    protected string $modelClass = PaymentRequest::class;
    protected array $with = [
        'payee',
        'project',
        'bankTransactions',
        'checkVouchers.payee',
        'cashVouchers.payee',
        'pettyCashVouchers.payee',
        'telexVouchers.payee',
        'disbursementVouchers.payee',
        'checkVouchers.latestStatus',
        'cashVouchers.latestStatus',
        'pettyCashVouchers.latestStatus',
        'telexVouchers.latestStatus',
        'disbursementVouchers.latestStatus',
    ];
    protected string $pageName = 'paymentRequestTransactionsPage';
    protected string $amountColumn = 'total_amt';

    protected function statusNames(): array
    {
        return ['Approved', 'Closed'];
    }

    protected function applyStatus(Builder $query): Builder
    {
        $voucherRelations = [
            'checkVouchers',
            'cashVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers',
        ];

        return $query->where(function (Builder $query) use ($voucherRelations) {
            foreach ($voucherRelations as $relation) {
                $query->orWhereHas($relation, function (Builder $voucher) {
                    $voucher->whereHas('latestStatus', function (Builder $status) {
                        $status->whereIn('name', ['approved', 'closed', 'Approved', 'Closed']);
                    });
                });
            }
        });
    }

    protected function transactionAmount($transaction): float
    {
        return (float) $transaction->getAmount();
    }

    protected function applyModeFilter(Builder $query): Builder
    {
        if (! in_array($this->mode, ['exact', 'multiple'], true)) {
            return $query;
        }

        $bankAmount = (float) ($this->bankTransaction->deposit ?: $this->bankTransaction->withdrawal);
        $relations = [
            'checkVouchers',
            'cashVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers',
        ];

        $hasMatchingVoucher = function (Builder $query) use ($relations, $bankAmount) {
            foreach ($relations as $relation) {
                $query->orWhereHas($relation, function (Builder $voucher) use ($bankAmount) {
                    $voucher
                        ->whereRaw('ROUND(total_amt - COALESCE(ewt, 0), 2) = ?', [round($bankAmount, 2)])
                        ->whereHas('latestStatus', function (Builder $status) {
                            $status->whereIn('name', ['uploaded', 'approved', 'Uploaded', 'Approved']);
                        });
                });
            }
        };

        if ($this->mode === 'exact') {
            return $query->where($hasMatchingVoucher);
        }

        foreach ($relations as $relation) {
            $query->whereDoesntHave($relation, function (Builder $voucher) use ($bankAmount) {
                $voucher
                    ->whereRaw('ROUND(total_amt - COALESCE(ewt, 0), 2) = ?', [round($bankAmount, 2)])
                    ->whereHas('latestStatus', function (Builder $status) {
                        $status->whereIn('name', ['uploaded', 'approved', 'Uploaded', 'Approved']);
                    });
            });
        }

        return $query;
    }

    protected function viewName(): string
    {
        return 'livewire.banking.transaction-recon.model-transactions';
    }
}
