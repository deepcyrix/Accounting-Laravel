<?php

namespace App\Services\Reports\TrialBalance;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;

class RetainedEarningsCalculationService
{
    /**
     * Calculate retained earnings as of a specific report date
     *
     * Formula: RE = Opening RE + Net Worth (YTD)
     * - Opening RE = RE balance from end of prior year (Dec 31 of previous year)
     * - Net Worth = Sales - Expenses (for current year, from Jan 1 to reportDate)
     *
     * Example: If report is Dec 2025:
     *   Opening RE = RE balance at Dec 31, 2024 (calculated recursively)
     *   Net Worth = 2025 Sales (Jan 1 - Dec 2025) - 2025 Expenses (Jan 1 - Dec 2025)
     *   RE = Opening + Net Worth
     *
     * @param int $organization_id
     * @param Carbon $reportDate
     * @param array $allCategoryIds
     * @return object|null
     */
    public function calculateRetainedEarningsForPeriod(
        int $organization_id,
        Carbon $reportDate,
        array $allCategoryIds = []
    ) {
        // Extract the year from reportDate for year-to-date calculations
        $reportDateCarbon = Carbon::parse($reportDate);
        $yearStart = Carbon::create($reportDateCarbon->year, 1, 1)->startOfYear();

        // Find the Retained Earnings account
        $reAccount = $this->findRetainedEarningsAccount($organization_id);

        if (!$reAccount) {
            return null;
        }

        // Get opening balance = RE from end of prior year (Dec 31 of previous year)
        // Calculate RE as of Dec 31 of the prior year
        // Opening RE = All Sales from beginning of time through Dec 31 of prior year - All Expenses
        $priorYearStart = Carbon::create(1900, 1, 1)->startOfYear();
        $priorYearEnd = $yearStart->copy()->subDay()->endOfDay();

        // Calculate opening balance directly without recursion
        $openingBalance = $this->calculateAccountTypeTotal(
            $organization_id,
            ['Sales', 'Revenue'],
            $priorYearStart, // Arbitrary start date (before all transactions)
            $priorYearEnd,
            $allCategoryIds
        ) + abs($this->calculateAccountTypeTotal(
            $organization_id,
            ['Expenses'],
            $priorYearStart,
            $priorYearEnd,
            $allCategoryIds
        ));


        // Calculate Net Worth (Sales - Expenses) for current year YTD
        // Sales (Revenue)
        $salesAmount = $this->calculateAccountTypeTotal(
            $organization_id,
            ['Sales', 'Revenue'],
            $yearStart,
            $reportDateCarbon,
            $allCategoryIds
        );

        // Expenses
        $expensesAmount = $this->calculateAccountTypeTotal(
            $organization_id,
            ['Expenses'],
            $yearStart,
            $reportDateCarbon,
            $allCategoryIds
        );

        // Net Worth = Sales - Expenses
        $netWorth = $salesAmount + abs($expensesAmount);

        // Debit and Credit of RE is not included as they are not transactions affecting RE directly
        // $totalPeriodDebit = $netWorth < 0 ? abs($netWorth) : 0;
        // $totalPeriodCredit = $netWorth > 0 ? $netWorth : 0;
        $totalPeriodDebit =  0;
        $totalPeriodCredit =  0;

        // Calculate ending balance = Opening RE + Net Worth
        /** 
         * It should be noted that ending balance will be based on the ending fiscal period of the organization
         * the netWorth is added if the generated report date is the end of fiscal year
         * otherwise, the retained earnings will only reflect the opening balance
        */
        // $endingBalance = $openingBalance + $netWorth;
        $endingBalance = $openingBalance;

        // Determine display columns based on ending balance
        $displayDebit = 0;
        $displayCredit = 0;
        if ($endingBalance > 0) {
            $displayDebit = $endingBalance;
        } elseif ($endingBalance < 0) {
            $displayCredit = abs($endingBalance);
        }

        // Return synthetic RE account row
        return (object) [
            'id' => $reAccount->id,
            'code' => $reAccount->code,
            'label_name' => $reAccount->label_name,
            'slug_name' => $reAccount->slug_name,
            'ancestors' => $reAccount->ancestors,
            'beginning_balance' => $openingBalance,
            'debit_sum' => $totalPeriodDebit,
            'credit_sum' => $totalPeriodCredit,
            'beginning_debit_sum' => 0,
            'beginning_credit_sum' => 0,
            'display_debit' => $displayDebit,
            'display_credit' => $displayCredit,
            'ending_balance' => $endingBalance,
            'is_retained_earnings' => true,
        ];
    }

    /**
     * Find the Retained Earnings root account
     *
     * @param int $organization_id
     * @return ChartAccount|null
     */
    private function findRetainedEarningsAccount(int $organization_id): ?ChartAccount
    {
        return ChartAccount::where('organization_id', $organization_id)
            ->whereIsLeaf()
            ->where('label_name', 'Retained Earnings')
            // ->orWhere('label_name', 'LIKE', '%Retained%Earnings%')
            ->first();
    }

    /**
     * Calculate total for account types
     * Sums all transactions (debit - credit) for accounts of a specific type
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
        $rootAccounts = ChartAccount::where('organization_id', $organization_id)
            ->whereIsRoot()
            ->whereIn('label_name', $accountTypes)
            ->get();

        if ($rootAccounts->isEmpty()) {
            return 0;
        }

        $total = 0;

        foreach ($rootAccounts as $rootAccount) {
            $accountIds = $rootAccount->descendants()
                ->pluck('id')
                ->prepend($rootAccount->id)
                ->toArray();

            $debitSum = JournalEntryLine::whereIn('chart_of_account_id', $accountIds)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function ($query) use ($periodStart, $periodEnd, $allCategoryIds) {
                    $query->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $query->where('journal_date', '>=', $periodStart);
                    $query->where('journal_date', '<=', $periodEnd);
                    // $query->whereBetween('journal_date', [$periodStart, $periodEnd]);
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
                    // $query->whereBetween('journal_date', [$periodStart, $periodEnd]);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', fn($c) => $c->whereIn('categories.id', $allCategoryIds));
                    });
                })
                ->sum('credit');

            $total += $debitSum - $creditSum;
        }

        return $total;
    }

    /**
     * Get monthly retained earnings data for a specific year
     * Used for monthly breakdown reports
     *
     * @param int $organization_id
     * @param int $year
     * @param array $allCategoryIds
     * @return array
     */
    public function getMonthlyRetainedEarningsData(
        int $organization_id,
        int $year,
        array $allCategoryIds = []
    ): array {
        $monthlyData = [];

        for ($month = 1; $month <= 12; $month++) {
            $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
            $periodEnd = Carbon::create($year, $month, 1)->endOfMonth();

            // Opening balance = RE balance from start of month (cumulative Sales - Expenses through prior month)
            $beforeMonth = $periodStart->copy()->subDay()->endOfDay();
            $openingBalance = $this->calculateAccountTypeTotal(
                $organization_id,
                ['Sales', 'Revenue'],
                Carbon::create(1900, 1, 1),
                $beforeMonth,
                $allCategoryIds
            ) - abs($this->calculateAccountTypeTotal(
                $organization_id,
                ['Expenses'],
                Carbon::create(1900, 1, 1),
                $beforeMonth,
                $allCategoryIds
            ));

            // Get actual transactions during this month
            $reAccount = $this->findRetainedEarningsAccount($organization_id);
            if (!$reAccount) {
                continue;
            }

            $actualDebit = JournalEntryLine::where('chart_of_account_id', $reAccount->id)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function ($query) use ($periodStart, $periodEnd, $allCategoryIds) {
                    $query->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $query->whereBetween('journal_date', [$periodStart, $periodEnd]);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', fn($c) => $c->whereIn('categories.id', $allCategoryIds));
                    });
                })
                ->sum('debit');

            $actualCredit = JournalEntryLine::where('chart_of_account_id', $reAccount->id)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry', function ($query) use ($periodStart, $periodEnd, $allCategoryIds) {
                    $query->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $query->whereBetween('journal_date', [$periodStart, $periodEnd]);
                    $query->when(!empty($allCategoryIds), function ($q) use ($allCategoryIds) {
                        $q->whereHas('categories', fn($c) => $c->whereIn('categories.id', $allCategoryIds));
                    });
                })
                ->sum('credit');

            // Calculate Net Worth (Sales - Expenses) YTD at each month
            $yearStart = Carbon::create($year, 1, 1)->startOfYear();
            $salesAmount = $this->calculateAccountTypeTotal(
                $organization_id,
                ['Sales', 'Revenue'],
                $yearStart,
                $periodEnd,
                $allCategoryIds
            );
            $expensesAmount = $this->calculateAccountTypeTotal(
                $organization_id,
                ['Expenses'],
                $yearStart,
                $periodEnd,
                $allCategoryIds
            );
            $netWorth = $salesAmount - abs($expensesAmount);
            $autoDebit = $netWorth < 0 ? abs($netWorth) : 0;
            $autoCredit = $netWorth > 0 ? $netWorth : 0;

            $totalDebit = $actualDebit + $autoDebit;
            $totalCredit = $actualCredit + $autoCredit;
            $periodNet = $totalDebit - $totalCredit;
            $endingBalance = $openingBalance + $periodNet;

            $monthlyData[] = [
                'month' => $month,
                'opening_balance' => $openingBalance,
                'debit' => $totalDebit,
                'credit' => $totalCredit,
                'ending_balance' => $endingBalance,
            ];
        }

        return $monthlyData;
    }
}
