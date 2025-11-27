<?php

namespace App\Services\Reports\TrialBalance;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QueryService
{
    public function prepareSummaryData(
        int $organization_id, 
        $startDate, 
        $endDate, 
        $has_breakdowns = false,
        $isPaginated = false
    )
    {
        $leaves = ChartAccount::defaultOrder()
            ->where('organization_id', $organization_id)
            ->whereIsLeaf()
            ->withDepth() // adds a `depth` attribute to each model in the collection
            ->get();

        $maxDepth = $leaves->max('depth');

        $chart_accounts = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors',
                'journalEntryLines',
                'journalEntryLines.journalEntry'
            ])
            ->withDepth()
            ->having('depth', $maxDepth)
            ->where('organization_id', $organization_id)
            // ============================
            // BEGINNING DEBIT
            // ============================
            ->withSum(['journalEntryLines as beginning_debit_sum' => function ($q) use ($startDate) {
                $q->whereHas('journalEntry', function ($j) use ($startDate) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $startDate);
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')

            // ============================
            // BEGINNING CREDIT
            // ============================
            ->withSum(['journalEntryLines as beginning_credit_sum' => function ($q) use ($startDate) {
                $q->whereHas('journalEntry', function ($j) use ($startDate) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $startDate);
                });
                $q->select(DB::raw('COALESCE(SUM(credit), 0)'));
            }], 'credit')
            ->withSum(['journalEntryLines as debit_sum' => function ($q) use ($startDate, $endDate) {
                $q->whereHas('journalEntry', function($j) use($startDate, $endDate) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->whereBetween('journal_date', [$startDate, $endDate]);
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')
            ->withSum(['journalEntryLines as credit_sum' => function ($q) use ($startDate, $endDate) {
                $q->whereHas('journalEntry', function($j) use($startDate, $endDate) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->whereBetween('journal_date', [$startDate, $endDate]);
                });
                $q->select(DB::raw('COALESCE(SUM(credit), 0)'));
            }], 'credit')
            ->get()
            ->map(function ($account) {
                $beginning = ($account->beginning_debit_sum ?? 0) - ($account->beginning_credit_sum ?? 0);
                $account->beginning_balance = $beginning;
                // Compute ending balance
                $ending = ($account->debit_sum ?? 0) - ($account->credit_sum ?? 0);
                $account->ending_balance = $beginning + $ending;

                // Allocate debit/credit columns based on ending balance
                if ($ending > 0) {
                    $account->display_debit  = $ending;
                    $account->display_credit = 0;
                } elseif ($ending < 0) {
                    $account->display_debit  = 0;
                    $account->display_credit = abs($ending);
                } else {
                    $account->display_debit  = 0;
                    $account->display_credit = 0;
                }

                return $account;
            });

        $total_debit = $chart_accounts->sum('display_debit');
        $total_credit = $chart_accounts->sum('display_credit');
        
        if ($isPaginated) {
            $chart_accounts = CollectionHelper::paginate($chart_accounts, 25);
        }

        $maxLevels = 0;
        if ($has_breakdowns) {

            $chart_accounts->transform(function ($acc) use (&$maxLevels) {
                $levels = $acc->ancestors->pluck('label_name')->toArray();
                $levels[] = $acc->label_name; // include self as last level

                $acc->level_columns = $levels;

                $maxLevels = max($maxLevels, count($levels));

                return $acc;
            });
        }
        

        return [
            'chart_accounts' => $chart_accounts,
            'maxLevels' => $maxLevels,
            'total_debit' => $total_debit,
            'total_credit' => $total_credit
        ];
    }
    
    public function prepareMonthlyBreakdownData(
        int $organization_id, 
        $year,
        $has_breakdowns = false,
    )
    {
        $leaves = ChartAccount::defaultOrder()
            ->where('organization_id', $organization_id)
            ->whereIsLeaf()
            ->withDepth() // adds a `depth` attribute to each model in the collection
            ->get();

        $maxDepth = $leaves->max('depth');

        $accounts = ChartAccount::defaultOrder()
            ->with([
                'descendants',
                'ancestors',
                'journalEntryLines.journalEntry',
            ])
            ->withDepth()
            ->having('depth', $maxDepth)
            ->where('organization_id', $organization_id)
            ->get();

        $results = collect([]);

        for ($month = 1; $month <= 12; $month++) {

            $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
            $periodEnd   = Carbon::create($year, $month, 1)->endOfMonth();

            $monthLabel = $periodStart->format('F Y'); // e.g. January 2025

            // ======================================================
            // Clone accounts to avoid overwriting previous months
            // ======================================================
            $monthlyAccounts = $accounts->map(function ($acc) {
                return clone $acc;
            });

            // ======================================================
            // Compute balances per account
            // ======================================================
            $monthlyAccounts = $monthlyAccounts->map(function ($account) use ($periodStart, $periodEnd) {

                // Beginning balance = entries BEFORE this month
                $beginningDebit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                    ->sum('debit');

                $beginningCredit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                    ->sum('credit');

                $beginningBalance = $beginningDebit - $beginningCredit;

                // This month's debit/credit
                $periodDebit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(fn ($l) =>
                        $l->journalEntry->journal_date >= $periodStart &&
                        $l->journalEntry->journal_date <= $periodEnd
                    )
                    ->sum('debit');

                $periodCredit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(fn ($l) =>
                        $l->journalEntry->journal_date >= $periodStart &&
                        $l->journalEntry->journal_date <= $periodEnd
                    )
                    ->sum('credit');

                $endingBalance = ($periodDebit ?? 0) - ($periodCredit ?? 0);
                // $endingBalance = $beginningBalance + ($periodDebit - $periodCredit);

                // Assign values
                $account->beginning_balance = $beginningBalance;
                $account->debit = $periodDebit;
                $account->credit = $periodCredit;
                $account->ending_balance = $beginningBalance + $endingBalance;

                if ($endingBalance > 0) {
                    $account->display_debit  = $endingBalance;
                    $account->display_credit = 0;
                } elseif ($endingBalance < 0) {
                    $account->display_debit  = 0;
                    $account->display_credit = abs($endingBalance);
                } else {
                    $account->display_debit  = 0;
                    $account->display_credit = 0;
                }

                return $account;
            });

            if ($has_breakdowns) {
                $monthlyAccounts->transform(function ($acc) use (&$maxLevels) {
                    $levels = $acc->ancestors->pluck('label_name')->toArray();
                    $levels[] = $acc->label_name; // include self as last level

                    $acc->level_columns = $levels;

                    return $acc;
                });
            }

            $results->push([
                'month_label' => $monthLabel,
                'accounts'    => $monthlyAccounts,
                'total_debit' => $monthlyAccounts->sum('debit'),
                'total_credit'=> $monthlyAccounts->sum('credit'),
            ]);
        }

        $maxLevels = 0;
        if ($has_breakdowns) {

            $accounts->transform(function ($acc) use (&$maxLevels) {
                $levels = $acc->ancestors->pluck('label_name')->toArray();
                $levels[] = $acc->label_name; // include self as last level

                $acc->level_columns = $levels;

                $maxLevels = max($maxLevels, count($levels));

                return $acc;
            });
        }


        return [
            'query_result' => $results,
            'maxLevels' => $maxLevels,
        ];
    }
}