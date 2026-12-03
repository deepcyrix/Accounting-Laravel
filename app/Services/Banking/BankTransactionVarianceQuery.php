<?php

namespace App\Services\Banking;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class BankTransactionVarianceQuery
{
    public function forAccount(int $organizationId, int $bankAccountId, mixed $openingBalance): Builder
    {
        $transactionsWithPreviousBalance = DB::table('bank_transactions')
            ->select('bank_transactions.*')
            ->selectRaw(
                'COALESCE(LAG(balance) OVER (PARTITION BY bank_account_id ORDER BY date, level, id), ?) AS previous_balance',
                [$openingBalance ?? 0]
            )
            ->where('organization_id', $organizationId)
            ->where('bank_account_id', $bankAccountId)
            ->whereNull('deleted_at');

        return DB::query()
            ->fromSub($transactionsWithPreviousBalance, 'transactions_with_previous_balance')
            ->select('transactions_with_previous_balance.*')
            ->selectRaw(
                'ROUND(COALESCE(balance, 0) - (previous_balance - COALESCE(withdrawal, 0) + COALESCE(deposit, 0)), 2) AS balance_variance'
            );
    }
}
