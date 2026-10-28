<?php

namespace App\Concerns;

use App\Support\BankReconStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait BankReconPeriodFilterable
{
    /**
     * Filter periods by the aggregated reconciliation status of their child
     * documents, comparing the allocated total against the period total.
     */
    public function scopeBankReconStatus(Builder $query, $status = null): Builder
    {
        $status = BankReconStatus::normalize($status);

        if ($status === null) {
            return $query;
        }

        $table = $this->getTable();
        $childTable = $this->bankReconChildTable();
        $foreignKey = $this->bankReconChildForeignKey();

        $allocations = DB::table($childTable)
            ->join('transactables', 'transactables.transactable_id', '=', $childTable . '.id')
            ->join('bank_transactions', 'bank_transactions.id', '=', 'transactables.bank_transaction_id')
            ->where('transactables.transactable_type', $this->bankReconChildMorphClass())
            ->where('bank_transactions.recon_status', 'reconciled')
            ->whereNull('bank_transactions.deleted_at')
            ->groupBy($childTable . '.' . $foreignKey)
            ->selectRaw(
                $childTable . '.' . $foreignKey . ' as period_id, '
                . 'COALESCE(SUM(transactables.allocated_amount), 0) as allocated, '
                . 'COALESCE(SUM(transactables.outstanding_amount), 0) as outstanding'
            );

        $query->leftJoinSub($allocations, 'bank_recon_period_sum', function ($join) use ($table) {
            $join->on($table . '.id', '=', 'bank_recon_period_sum.period_id');
        })->select($table . '.*');

        $allocated = 'COALESCE(bank_recon_period_sum.allocated, 0)';
        $outstanding = 'COALESCE(bank_recon_period_sum.outstanding, 0)';

        if ($status === BankReconStatus::UNRECONCILED) {
            return $query->whereRaw($allocated . ' = 0');
        }

        if ($status === BankReconStatus::PARTIALLY_RECONCILED) {
            return $query
                ->whereRaw($allocated . ' > 0')
                ->whereRaw($outstanding . ' > 0');
        }

        return $query
            ->whereRaw($allocated . ' > 0')
            ->whereRaw($outstanding . ' = 0');
    }

    /**
     * Ids of the periods matching a reconciliation status, or null when no
     * status filter should be applied.
     */
    public static function bankReconPeriodIds($status = null): ?array
    {
        $status = BankReconStatus::normalize($status);

        if ($status === null) {
            return null;
        }

        return static::query()
            ->bankReconStatus($status)
            ->pluck((new static)->getKeyName())
            ->all();
    }

    abstract protected function bankReconChildTable(): string;

    abstract protected function bankReconChildForeignKey(): string;

    abstract protected function bankReconChildMorphClass(): string;
}
