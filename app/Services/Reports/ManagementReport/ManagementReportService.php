<?php

namespace App\Services\Reports\ManagementReport;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ManagementReportService
{
    public function generate(
        int $organizationId,
        Carbon $startDate,
        Carbon $endDate,
        array $categoryIds = [],
    ): array {
        $accounts = ChartAccount::query()
            ->where('organization_id', $organizationId)
            ->whereIsLeaf()
            ->with('ancestors')
            ->defaultOrder()
            ->get();

        $periodBalances = $this->accountBalances(
            $organizationId,
            $startDate,
            $endDate,
            $categoryIds,
        );
        $balancesAsOf = $this->accountBalances($organizationId, null, $endDate, $categoryIds);
        $yearToDateBalances = $this->accountBalances(
            $organizationId,
            $endDate->copy()->startOfYear(),
            $endDate,
            $categoryIds,
        );

        $incomeStatement = [
            'revenue' => collect(),
            'expenses' => collect(),
        ];
        $balanceSheet = [
            'assets' => collect(),
            'liabilities' => collect(),
            'equity' => collect(),
        ];
        $unclassifiedAccounts = collect();

        foreach ($accounts as $account) {
            $root = $account->ancestors->first() ?? $account;
            $section = match (strtolower(trim($root->label_name))) {
                'asset', 'assets' => 'assets',
                'liability', 'liabilities' => 'liabilities',
                'equity' => 'equity',
                'sales', 'revenue' => 'revenue',
                'expense', 'expenses' => 'expenses',
                default => null,
            };

            if ($section === null) {
                $unclassifiedAccounts->push($account);

                continue;
            }

            if (\in_array($section, ['revenue', 'expenses'], true)) {
                $amount = $this->normalBalance(
                    $periodBalances->get($account->id),
                    $section === 'revenue' ? 'credit' : 'debit',
                );

                if ($amount != 0.0) {
                    $incomeStatement[$section]->push($this->accountRow($account, $amount));
                }

                continue;
            }

            $amount = $this->normalBalance(
                $balancesAsOf->get($account->id),
                \in_array($section, ['liabilities', 'equity'], true) ? 'credit' : 'debit',
            );

            if ($amount != 0.0) {
                $balanceSheet[$section]->push($this->accountRow($account, $amount));
            }
        }

        $totalRevenue = $incomeStatement['revenue']->sum('amount');
        $totalExpenses = $incomeStatement['expenses']->sum('amount');
        $netIncome = $totalRevenue - $totalExpenses;
        $currentYearIncome = $this->totalByRoot($accounts, $yearToDateBalances, ['sales', 'revenue'])
            - $this->totalByRoot($accounts, $yearToDateBalances, ['expense', 'expenses']);

        $totalAssets = $balanceSheet['assets']->sum('amount');
        $totalLiabilities = $balanceSheet['liabilities']->sum('amount');
        $reportedEquity = $balanceSheet['equity']->sum('amount');
        $totalEquity = $reportedEquity + $currentYearIncome;
        $balanceDifference = round($totalAssets - $totalLiabilities - $totalEquity, 2);

        return [
            'incomeStatement' => $incomeStatement,
            'balanceSheet' => $balanceSheet,
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'netIncome' => $netIncome,
            'totalAssets' => $totalAssets,
            'totalLiabilities' => $totalLiabilities,
            'reportedEquity' => $reportedEquity,
            'currentYearIncome' => $currentYearIncome,
            'totalEquity' => $totalEquity,
            'totalLiabilitiesAndEquity' => $totalLiabilities + $totalEquity,
            'balanceDifference' => $balanceDifference,
            'isBalanced' => abs($balanceDifference) < 0.01,
            'unclassifiedAccounts' => $unclassifiedAccounts,
        ];
    }

    private function accountBalances(
        int $organizationId,
        ?Carbon $startDate,
        Carbon $endDate,
        array $categoryIds = [],
    ): Collection {
        return JournalEntryLine::query()
            ->selectRaw('chart_of_account_id, SUM(debit) as debit_total, SUM(credit) as credit_total')
            ->where('organization_id', $organizationId)
            ->whereHas('journalEntry', function ($query) use ($organizationId, $startDate, $endDate, $categoryIds) {
                $query->where('organization_id', $organizationId)
                    ->whereHas('latestStatus', fn ($statusQuery) => $statusQuery->where('name', 'Posted'))
                    ->whereDate('journal_date', '<=', $endDate->toDateString())
                    ->when($categoryIds, fn ($categoryQuery) => $categoryQuery->whereHas(
                        'categories',
                        fn ($categoriesQuery) => $categoriesQuery->whereIn('categories.id', $categoryIds),
                    ))
                    ->when($startDate, fn ($dateQuery) => $dateQuery->whereDate(
                        'journal_date',
                        '>=',
                        $startDate->toDateString(),
                    ));
            })
            ->groupBy('chart_of_account_id')
            ->get()
            ->keyBy('chart_of_account_id');
    }

    private function normalBalance(?object $totals, string $normalSide): float
    {
        if ($totals === null) {
            return 0.0;
        }

        $debits = (float) $totals->debit_total;
        $credits = (float) $totals->credit_total;

        return $normalSide === 'credit' ? $credits - $debits : $debits - $credits;
    }

    private function accountRow(ChartAccount $account, float $amount): array
    {
        return [
            'code' => $account->code,
            'name' => $account->label_name,
            'amount' => $amount,
        ];
    }

    private function totalByRoot(Collection $accounts, Collection $balances, array $rootNames): float
    {
        return $accounts
            ->filter(function (ChartAccount $account) use ($rootNames) {
                $root = $account->ancestors->first() ?? $account;

                return \in_array(strtolower(trim($root->label_name)), $rootNames, true);
            })
            ->sum(fn (ChartAccount $account) => $this->normalBalance(
                $balances->get($account->id),
                \in_array(strtolower(trim(($account->ancestors->first() ?? $account)->label_name)), ['sales', 'revenue'], true)
                    ? 'credit'
                    : 'debit',
            ));
    }
}
