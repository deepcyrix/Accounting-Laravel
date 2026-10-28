<?php

namespace App\Concerns;

use App\Support\BankReconStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait BankReconFilterable
{
    /**
     * Filter documents by their bank reconciliation status.
     *
     * Status is derived from the sum of allocated amounts on reconciled
     * bank transactions compared against the document's own amount.
     */
    public function scopeBankReconStatus(
        Builder $query,
        $status = null,
        ?string $amountColumn = null,
    ): Builder {
        $status = BankReconStatus::normalize($status);

        if ($status === null) {
            return $query;
        }

        $model = $query->getModel();
        $table = $model->getTable();
        $morphType = $model->getMorphClass();

        $sub = DB::table('transactables')
            ->selectRaw('transactable_id, COALESCE(SUM(allocated_amount), 0) as recon_allocated, COALESCE(MIN(outstanding_amount), 0) as recon_outstanding_min')
            ->where('transactable_type', $morphType)
            ->whereIn('bank_transaction_id', function ($q) {
                $q->select('id')
                    ->from('bank_transactions')
                    ->where('recon_status', 'reconciled')
                    ->whereNull('deleted_at');
            })
            ->groupBy('transactable_id');

        $query->leftJoinSub($sub, 'bank_recon_sum', function ($join) use ($table) {
            $join->on($table . '.id', '=', 'bank_recon_sum.transactable_id');
        })->select($table . '.*');

        $allocated = 'COALESCE(bank_recon_sum.recon_allocated, 0)';
        $minOutstanding = 'COALESCE(bank_recon_sum.recon_outstanding_min, 0)';

        if ($status === BankReconStatus::UNRECONCILED) {
            return $query->whereRaw($allocated . ' <= 0.01');
        }

        if ($status === BankReconStatus::PARTIALLY_RECONCILED) {
            return $query
                ->whereRaw($allocated . ' > 0.01')
                ->whereRaw($minOutstanding . ' > 0.01');
        }

        return $query
            ->whereRaw($allocated . ' > 0.01')
            ->whereRaw($minOutstanding . ' <= 0.01');
    }
}
