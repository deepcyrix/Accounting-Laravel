<?php

namespace App\Services\Core\ChartAccount;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RetainedEarningsService
{
    /**
     * Get all year-end retained earnings entries for a given date range
     * Uses cumulative calculation: RE = Sales - Expenses from beginning of time to date
     *
     * @param int $organization_id
     * @param ChartAccount $retainedEarningsAccount
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param array $allCategoryIds
     * @return Collection
     */
    public function getRetainedEarningsEntries(
        int $organization_id,
        ChartAccount $retainedEarningsAccount,
        Carbon $startDate,
        Carbon $endDate,
        array $allCategoryIds = []
    ): Collection {
        $entries = collect();

        // Get all years between startDate and endDate
        $years = $this->getYearsInRange($startDate, $endDate);

        foreach ($years as $year) {
            // Calculate net profit/loss for this year
            $entry = $this->createYearEndEntry(
                $organization_id,
                $retainedEarningsAccount,
                $year,
                $allCategoryIds
            );

            if ($entry) {
                $entries->push($entry);
            }
        }

        return $entries;
    }

    /**
     * Get all years that fall within the date range
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    private function getYearsInRange(Carbon $startDate, Carbon $endDate): array
    {
        $years = [];
        $currentYear = $startDate->year;
        $endYear = $endDate->year;

        while ($currentYear <= $endYear) {
            $years[] = $currentYear;
            $currentYear++;
        }

        return $years;
    }

    /**
     * Create a synthetic year-end entry for retained earnings
     * Uses cumulative calculation: RE = cumulative Sales - Expenses through that year
     *
     * @param int $organization_id
     * @param ChartAccount $retainedEarningsAccount
     * @param int $year
     * @param array $allCategoryIds
     * @return mixed
     */
    private function createYearEndEntry(
        int $organization_id,
        ChartAccount $retainedEarningsAccount,
        int $year,
        array $allCategoryIds = []
    ) {
        // Year boundaries
        $yearStart = Carbon::create($year, 1, 1)->startOfYear();
        $yearEnd = Carbon::create($year, 12, 31)->endOfYear();

        // Calculate cumulative RE as of Dec 31 of this year
        // RE = All Sales from 1900 to Dec 31 of this year - All Expenses
        $cumulativeSales = abs($this->calculateAccountTypeTotal(
            $organization_id,
            ['Sales', 'Revenue'],
            $yearStart,
            $yearEnd,
            $allCategoryIds
        ));

        $cumulativeExpenses = abs($this->calculateAccountTypeTotal(
            $organization_id,
            ['Expenses'],
            $yearStart,
            $yearEnd,
            $allCategoryIds
        ));

        $cumulativeRE = $cumulativeSales - $cumulativeExpenses;

        // Calculate previous year's RE (for period movement)
        // $priorYearEnd = Carbon::create($year - 1, 12, 31)->endOfYear();
        // $priorSales = $this->calculateAccountTypeTotal(
        //     $organization_id,
        //     ['Sales', 'Revenue'],
        //     $yearStart,
        //     $priorYearEnd,
        //     $allCategoryIds
        // );

        // $priorExpenses = abs($this->calculateAccountTypeTotal(
        //     $organization_id,
        //     ['Expenses'],
        //     $yearStart,
        //     $priorYearEnd,
        //     $allCategoryIds
        // ));

        // $priorRE = $priorSales - $priorExpenses;

        // Period movement = current RE - prior RE (this year's P&L)
        $periodMovement = $cumulativeRE;

        // Determine if it's profit or loss
        $isProfit = $periodMovement > 0;
        $description = $isProfit ? 'Net Profit' : 'Net Loss';

        // Year-end date is December 31
        $entryDate = Carbon::create($year, 12, 31);

        // If there's no movement for the year, create a blank entry
        if ($periodMovement == 0) {
            return (object) [
                'is_retained_earnings_entry' => true,
                'is_auto_generated' => true,
                'date' => $entryDate->format('M d Y'),
                'full_date' => $entryDate,
                'description' => ($isProfit ? 'Net Profit' : 'Net Loss') . " - {$year}",
                'source' => 'End of Period',
                'reference' => "YE-{$entryDate->year}",
                'currency' => 'IDR',
                'debit' => $isProfit ? 0 : abs($periodMovement),
                'credit' => $isProfit ? $periodMovement : 0,
                'running_balance' => 0, // Will be calculated in QueryService
                'year' => $year,
                'net_amount' => $periodMovement,
            ];
        }


        // Create synthetic journal entry object
        return (object) [
            'is_retained_earnings_entry' => true,
            'is_auto_generated' => true,
            'date' => $entryDate->format('M d Y'),
            'full_date' => $entryDate,
            'description' => ($isProfit ? 'Net Profit' : 'Net Loss') . " - {$year}",
            'source' => 'End of Period',
            'reference' => "YE-{$entryDate->year}",
            'currency' => 'IDR',
            'debit' => $isProfit ? 0 : abs($periodMovement),
            'credit' => $isProfit ? $periodMovement : 0,
            'running_balance' => 0, // Will be calculated in QueryService
            'year' => $year,
            'net_amount' => $periodMovement,
        ];
    }

    /**
     * Calculate total balance for specific account types (Sales, Expenses, etc.)
     *
     * @param int $organization_id
     * @param array $accountTypes
     * @param Carbon $periodStart
     * @param Carbon $periodEnd
     * @param array $allCategoryIds
     * @return float
     */
    private function calculateAccountTypeTotal(
        int $organization_id,
        array $accountTypes,
        Carbon $periodStart,
        Carbon $periodEnd,
        array $allCategoryIds = []
    ): float {
        // Find all root accounts matching the types
        $rootAccounts = ChartAccount::where('organization_id', $organization_id)
            ->whereIsRoot()
            ->whereIn('label_name', $accountTypes)
            ->get();

        if ($rootAccounts->isEmpty()) {
            return 0;
        }

        $total = 0;

        foreach ($rootAccounts as $rootAccount) {
            // Get all descendants (all accounts under this root)
            $accountIds = $rootAccount->descendants()
                ->pluck('id')
                ->prepend($rootAccount->id)
                ->toArray();

            // Sum debits and credits for these accounts during the period
            $debitSum = JournalEntryLine::whereIn('chart_of_account_id', $accountIds)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function ($query) use ($periodStart, $periodEnd, $allCategoryIds) {
                    $query->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $query->where('journal_date', '>=', $periodStart);
                    $query->where('journal_date', '<=', $periodEnd);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', fn($c) => $c->whereIn('categories.id', $allCategoryIds));
                    });
                })
                ->sum('debit');

            $creditSum = JournalEntryLine::whereIn('chart_of_account_id', $accountIds)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function ($query) use ($periodStart, $periodEnd, $allCategoryIds) {
                    $query->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $query->where('journal_date', '>=', $periodStart);
                    $query->where('journal_date', '<=', $periodEnd);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', fn($c) => $c->whereIn('categories.id', $allCategoryIds));
                    });
                })
                ->sum('credit');

            // Net for this account type = Debit - Credit
            $total += $debitSum - $creditSum;
        }

        return $total;
    }

    /**
     * Check if a chart account is a Retained Earnings account
     *
     * @param ChartAccount $account
     * @return bool
     */
    public function isRetainedEarningsAccount(ChartAccount $account): bool
    {
        // Check if this account or any of its ancestors has "Retained Earnings" in the label
        if (stripos($account->label_name, 'retained earnings') !== false) {
            return true;
        }

        // Check ancestors
        $ancestors = $account->ancestors()->get();
        foreach ($ancestors as $ancestor) {
            if (stripos($ancestor->label_name, 'retained earnings') !== false) {
                return true;
            }
        }

        return false;
    }
}
