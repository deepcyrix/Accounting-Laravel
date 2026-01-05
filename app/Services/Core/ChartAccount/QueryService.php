<?php

namespace App\Services\Core\ChartAccount;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use Carbon\Carbon;

class QueryService
{
    protected $retainedEarningsService;

    public function __construct()
    {
        $this->retainedEarningsService = new RetainedEarningsService();
    }

    public function prepareShowData(int $organization_id, $account, $startDate, $endDate, $search, $allCategoryIds = [])
    {
        // Check if this is a Retained Earnings account
        $isRetainedEarningsAccount = $this->retainedEarningsService->isRetainedEarningsAccount($account);

        // ==========================================================
        // 1. GET OPENING BALANCE
        // ==========================================================
        if ($isRetainedEarningsAccount) {
            // For RE accounts, opening balance = cumulative Sales - Expenses before startDate
            $beforeStartDate = Carbon::parse($startDate)->copy()->subYear()->endOfYear()->endOfDay();
            $opening = $this->calculateAccountTypeTotal(
                $organization_id,
                ['Sales', 'Revenue'],
                Carbon::create(1900, 1, 1),
                $beforeStartDate,
                $allCategoryIds
            ) + abs($this->calculateAccountTypeTotal(
                $organization_id,
                ['Expenses'],
                Carbon::create(1900, 1, 1),
                $beforeStartDate,
                $allCategoryIds
            ));
        } else {
            // For regular accounts, sum actual transactions before startDate
            $opening = JournalEntryLine::where('chart_of_account_id', $account->id)
                ->where('organization_id', $organization_id)
                ->whereHas('journalEntry.latestStatus', function($q) use($startDate, $allCategoryIds) {
                    $q->where('name', 'Posted');
                    $q->where('journal_date', '<', $startDate);
                })
                ->whereHas('journalEntry', function($q) use($allCategoryIds) {
                    $q->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                })
                ->selectRaw("SUM(debit - credit) as balance")
                ->value('balance') ?? 0;
        }

        // ==========================================================
        // 2. GET PERIOD JOURNAL ENTRIES (sorted by date)
        // ==========================================================
        $transactions = JournalEntryLine::where('chart_of_account_id', $account->id)
            ->where('organization_id', $organization_id)
            ->with([
                'journalEntry',
                'journalEntry.journable'
            ])
            ->search($search)
            ->whereHas('journalEntry', function($query) use ($startDate, $endDate,$allCategoryIds){
                $query->orderBy('journal_date');
                $query->whereBetween('journal_date', [$startDate, $endDate]);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            })
            ->whereHas('journalEntry.latestStatus', function($q) {
                $q->where('name', 'Posted');
            })
            // ->orderBy('journalEntry.journal_date', 'asc')
            ->get()
            ->sortBy(function($query){
                return $query->journalEntry->journal_date;
            });

        // ==========================================================
        // 2B. IF RETAINED EARNINGS ACCOUNT - GET AUTO ENTRIES
        // ==========================================================
        $autoRetainedEarningsEntries = collect();
        if ($isRetainedEarningsAccount) {
            $autoRetainedEarningsEntries = $this->retainedEarningsService->getRetainedEarningsEntries(
                $organization_id,
                $account,
                Carbon::parse($startDate),
                Carbon::parse($endDate),
                $allCategoryIds
            );

            // Filter to only those within the reporting period
            $autoRetainedEarningsEntries = $autoRetainedEarningsEntries->filter(function ($entry) use ($startDate, $endDate) {
                return $entry->full_date >= Carbon::parse($startDate) &&
                       $entry->full_date <= Carbon::parse($endDate);
            });
        }


        // Merge actual transactions with auto-generated RE entries
        // Use concat instead of merge to avoid stdClass->getKey() error
        $allTransactions = $transactions->concat($autoRetainedEarningsEntries)->values();

        // Re-sort by date
        $allTransactions = $allTransactions->sortBy(function($item) {
            if (isset($item->full_date)) {
                return $item->full_date;
            }
            return $item->journalEntry->journal_date;
        }, SORT_REGULAR, false);

        // Calculate running balance
        $runningBalance = $opening;
        $allTransactions = $allTransactions->map(function ($item) use (&$runningBalance) {
            $itemDebit = $item->debit ?? 0;
            $itemCredit = $item->credit ?? 0;
            $runningBalance += $itemDebit - $itemCredit;
            $item->running_balance = $runningBalance;
            return $item;
        });

        $endingBalance = $runningBalance;

        // ==========================================================
        // 3. PREPEND OPENING BALANCE AS FAKE TRANSACTION
        // ==========================================================
        $openingRow = collect([
            (object)[
                'is_opening' => true,
                'date' => Carbon::parse($startDate)->format('M d Y'),
                'description' => 'Opening Balance',
                'debit' => $opening > 0 ? $opening : null,
                'credit' => $opening < 0 ? abs($opening) : null,
            ]
        ]);

        // merge
        $entries = $openingRow->merge($allTransactions);

        return [
            'entries' => $entries,
            'openingBalance' => $opening,
            'endingBalance' => $endingBalance,
            'isRetainedEarningsAccount' => $isRetainedEarningsAccount,
        ];
    }

    /**
     * Calculate total for account types (Sales, Expenses, etc.)
     * Used for Retained Earnings opening balance calculation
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

            $total += $debitSum - $creditSum;
        }

        return $total;
    }
}
