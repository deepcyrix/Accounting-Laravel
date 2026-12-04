<?php

namespace App\Services\Reports\GeneralLedgerSummary;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QueryService
{
    /**
     * Prepare summary data for all general ledger accounts
     */
    public function prepareShowData(
        int $organization_id, 
        $isPaginated = false,
        $startDate, 
        $endDate, 
        $allCategoryIds = [],
        $isExcluded = false,
    )
    {
        // ==========================================================
        // 1. GET ALL LEAF ACCOUNTS (accounts with no children)
        // ==========================================================
        $accounts = ChartAccount::defaultOrder()
            ->where('organization_id', $organization_id)
            ->whereIsLeaf()
            ->with([
                'journalEntryLines' => function($query) use ($startDate, $endDate, $allCategoryIds) {
                    $query->whereHas('journalEntry', function($journal_query) use ($startDate, $endDate, $allCategoryIds) {
                        $journal_query->whereHas('latestStatus', function($status_query) {
                            $status_query->where('name', 'Posted');
                        });
                        $journal_query->whereBetween('journal_date', [$startDate, $endDate]);
                        $journal_query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                            $q->whereHas('categories', function ($cat_q) use ($allCategoryIds) {
                                $cat_q->whereIn('categories.id', $allCategoryIds);
                            });
                        });
                    });
                }
            ])
            ->get();

        // ==========================================================
        // 2. BUILD LEDGER ENTRIES WITH RUNNING BALANCE
        // ==========================================================
        $ledgerEntries = collect();
        $runningBalance = 0;

        foreach ($accounts as $account) {
            // Get opening balance (sum before start date)
            $opening = JournalEntryLine::where('chart_of_account_id', $account->id)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry.latestStatus', function($q) use($startDate, $allCategoryIds) {
                    $q->where('name', 'Posted');
                    $q->where('journal_date', '<', $startDate);
                })
                ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('journalEntry', function ($j_query) use ($allCategoryIds) {
                        $j_query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                })
                ->selectRaw("SUM(debit - credit) as balance")
                ->value('balance') ?? 0;

            // Get period transactions
            $transactions = JournalEntryLine::where('chart_of_account_id', $account->id)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function($query) use ($startDate, $endDate, $allCategoryIds) {
                    $query->orderBy('journal_date');
                    $query->whereBetween('journal_date', [$startDate, $endDate]);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', function ($cat_q) use ($allCategoryIds) {
                            $cat_q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                })
                ->whereHas('journalEntry.latestStatus', function($q) {
                    $q->where('name', 'Posted');
                })
                ->get()
                ->sortBy(function($query) {
                    return $query->journalEntry->journal_date;
                });

            // Calculate totals for this account
            $totalDebit = $transactions->sum('debit');
            $totalCredit = $transactions->sum('credit');
            // $runningBalance = $opening + $totalDebit - $totalCredit;

            // Only include accounts with activity or non-zero balance
            if ($isExcluded) {
                if ($totalDebit > 0 || $totalCredit > 0) {
                    $ledgerEntries->push((object) [
                        'code' => $account->code,
                        'display_code' => $account->display_code,
                        'account_name' => $account->label_name,
                        'debit' => $totalDebit,
                        'credit' => $totalCredit,
                        'running_balance' => $runningBalance,
                    ]);
                }
            }
            else {
                $ledgerEntries->push((object) [
                    'code' => $account->code,
                    'display_code' => $account->display_code,
                    'account_name' => $account->label_name,
                    'debit' => $totalDebit,
                    'credit' => $totalCredit,
                    'running_balance' => $runningBalance,
                ]);
            }
        }

        // ==========================================================
        // 3. CALCULATE TOTALS
        // ==========================================================
        $totalDebit = $ledgerEntries->sum('debit');
        $totalCredit = $ledgerEntries->sum('credit');
        $finalBalance = $totalDebit - $totalCredit;

        if ($isPaginated) {
            $ledgerEntries = CollectionHelper::paginate($ledgerEntries, 25);
        }

        return [
            'ledgerEntries' => $ledgerEntries,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'finalBalance' => $finalBalance,
        ];
    }
}
