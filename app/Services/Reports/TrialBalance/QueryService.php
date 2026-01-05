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
    protected $reCalculationService;

    public function __construct()
    {
        $this->reCalculationService = new RetainedEarningsCalculationService();
    }

    public function prepareSummaryData(
        int $organization_id,
        $reportDate,
        $allCategoryIds = null,
        $has_breakdowns = false,
        $isPaginated = false,
        $selectedCategories = [],
    )
    {
        // Extract the year from reportDate for year-to-date calculations
        $reportDateCarbon = Carbon::parse($reportDate);
        $yearStart = Carbon::create($reportDateCarbon->year, 1, 1)->startOfYear();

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
            // BEGINNING DEBIT (Before current year)
            // ============================
            ->withSum(['journalEntryLines as beginning_debit_sum' => function ($q) use ($yearStart, $allCategoryIds) {
                $q->whereHas('journalEntry', function ($j) use ($yearStart, $allCategoryIds) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $yearStart);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')

            // ============================
            // BEGINNING CREDIT (Before current year)
            // ============================
            ->withSum(['journalEntryLines as beginning_credit_sum' => function ($q) use ($yearStart, $allCategoryIds) {
                $q->whereHas('journalEntry', function ($j) use ($yearStart, $allCategoryIds) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $yearStart);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(credit), 0)'));
            }], 'credit')
            // ============================
            // PERIOD DEBIT (Year-to-date: Jan 1 to reportDate)
            // ============================
            ->withSum(['journalEntryLines as debit_sum' => function ($q) use ($yearStart, $reportDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function($j) use($yearStart, $reportDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->where('journal_date', '>=', $yearStart);
                    $j->where('journal_date', '<=', $reportDate);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')
            // ============================
            // PERIOD CREDIT (Year-to-date: Jan 1 to reportDate)
            // ============================
            ->withSum(['journalEntryLines as credit_sum' => function ($q) use ($yearStart, $reportDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function($j) use($yearStart, $reportDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->where('journal_date', '>=', $yearStart);
                    $j->where('journal_date', '<=', $reportDate);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(credit), 0)'));
            }], 'credit')
            ->get()
            ->map(function ($account) {
                // Get root parent to determine account type
                $rootParent = $account->ancestors()->orderBy('_lft')->first();
                $rootLabel = strtolower($rootParent->label_name ?? '');

                // Check if this is a temporary account (Sales, Revenue, Expenses)
                $isTemporaryAccount = in_array($rootLabel, ['sales', 'revenue', 'expenses']);

                // For temporary accounts, beginning balance is always 0
                if ($isTemporaryAccount) {
                    $account->beginning_balance = 0;
                    // Ending balance = only YTD movements (no beginning balance)
                    $ending = ($account->debit_sum ?? 0) - ($account->credit_sum ?? 0);
                    $account->ending_balance = $ending;
                } else {
                    // For permanent accounts, use normal calculation
                    $beginning = ($account->beginning_debit_sum ?? 0) - ($account->beginning_credit_sum ?? 0);
                    $account->beginning_balance = $beginning;
                    // Compute ending balance
                    $ending = ($account->debit_sum ?? 0) - ($account->credit_sum ?? 0);
                    $account->ending_balance = $beginning + $ending;
                }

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

        // ============================
        // CATEGORY BREAKDOWN MAPPING (Year-to-date)
        // ============================
        $chart_accounts = $chart_accounts->map(function ($acc) use ($yearStart, $reportDate, $selectedCategories) {

            // ensure we have a clean array for breakdown
            $category_breakdown = [];

            foreach ($selectedCategories as $cat) {

                // 1. Compute beginning movements for this category (before current year)
                $beginning_sum = $acc->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use ($cat, $yearStart) {
                        $journal = $line->journalEntry;
                        if (! $journal) return false;

                        // posted AND before year start AND category matches
                        return
                            $journal->journal_date < $yearStart &&
                            $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                    })
                    ->reduce(function ($carry, $line) {
                        return $carry + ($line->debit - $line->credit);
                    }, 0);

                // 2. Compute movements for this category during the current year (YTD)
                $period_sum = $acc->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use ($cat, $yearStart, $reportDate) {
                        $journal = $line->journalEntry;
                        if (! $journal) return false;

                        return
                            $journal->journal_date >= $yearStart &&
                            $journal->journal_date <= $reportDate &&
                            $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                    })
                    ->reduce(function ($carry, $line) {
                        return $carry + ($line->debit - $line->credit);
                    }, 0);

                // 3. Category beginning balance should be the beginning_sum
                //    (not the account's global beginning unless you intend that)
                $category_beginning = $beginning_sum;

                // 4. Category ending = category beginning + period movement
                $category_ending = $category_beginning + $period_sum;

                // store breakdown (you can also keep beginning & period if needed)
                $category_breakdown[$cat->id] = $category_ending;
            }

            $acc->category_breakdown = $category_breakdown;

            return $acc;
        });

        $total_debit = $chart_accounts->sum('debit_sum');
        $total_credit = $chart_accounts->sum('credit_sum');
        // ============================
        // ADD CALCULATED RETAINED EARNINGS
        // ============================
        $calculatedRE = $this->reCalculationService->calculateRetainedEarningsForPeriod(
            organization_id: $organization_id,
            reportDate: Carbon::parse($reportDate),
            allCategoryIds: $allCategoryIds ?? []
        );

        if ($calculatedRE) {
            // Check if RE account already exists in the collection
            $existingREIndex = $chart_accounts->search(function ($acc) {
                return stripos($acc->label_name, 'retained earnings') !== false;
            });

            if ($existingREIndex !== false) {
                // Replace the existing RE account with calculated one
                $chart_accounts[$existingREIndex] = $calculatedRE;
            } else {
                // Add the calculated RE account
                $chart_accounts->push($calculatedRE);
            }
        }

        // Recalculate totals including RE
        $total_debit = $chart_accounts->sum('debit_sum');
        $total_credit = $chart_accounts->sum('credit_sum');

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
        $allCategoryIds = null,
        $selectedCategories = [],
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
            $monthlyAccounts = $monthlyAccounts->map(function ($account) use ($periodStart, $periodEnd, $allCategoryIds) {
                // Get root parent to determine account type
                $rootParent = $account->ancestors()->orderBy('_lft')->first();
                $rootLabel = strtolower($rootParent->label_name ?? '');

                // Check if this is a temporary account (Sales, Revenue, Expenses)
                $isTemporaryAccount = in_array($rootLabel, ['sales', 'revenue', 'expenses']);

                if ($isTemporaryAccount) {
                    // For temporary accounts, beginning balance is always 0
                    $beginningBalance = 0;
                } else {
                    // For permanent accounts, calculate beginning balance (before this month)
                    $beginningDebit = $account->journalEntryLines
                        ->where('journalEntry.latestStatus.name', 'Posted')
                        ->filter(function ($line) use($allCategoryIds) {
                            if ($allCategoryIds == []) {
                                return true;
                            }
                            return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                        })
                        ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                        ->sum('debit');

                    $beginningCredit = $account->journalEntryLines
                        ->where('journalEntry.latestStatus.name', 'Posted')
                        ->filter(function ($line) use($allCategoryIds) {
                            if ($allCategoryIds == []) {
                                return true;
                            }
                            return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                        })
                        ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                        ->sum('credit');

                    $beginningBalance = $beginningDebit - $beginningCredit;
                }

                // This month's debit/credit
                $periodDebit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use($allCategoryIds) {
                        if ($allCategoryIds == []) {
                            return true;
                        }
                        return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                    })
                    ->filter(fn ($l) =>
                        $l->journalEntry->journal_date >= $periodStart &&
                        $l->journalEntry->journal_date <= $periodEnd
                    )
                    ->sum('debit');

                $periodCredit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use($allCategoryIds) {
                        if ($allCategoryIds == []) {
                            return true;
                        }
                        return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                    })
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

            // ===============================
            // ADD CATEGORY BREAKDOWN LOGIC
            // ===============================
            $monthlyAccounts = $monthlyAccounts->map(function ($account) use ($periodStart, $periodEnd, $allCategoryIds, $selectedCategories) {
                // Get root parent to determine account type
                $rootParent = $account->ancestors()->orderBy('_lft')->first();
                $rootLabel = strtolower($rootParent->label_name ?? '');

                // Check if this is a temporary account (Sales, Revenue, Expenses)
                $isTemporaryAccount = in_array($rootLabel, ['sales', 'revenue', 'expenses']);

                // ===============================
                // ⭐ CATEGORY BREAKDOWN
                // ===============================
                $category_breakdown = [];

                foreach ($selectedCategories as $cat) {
                    if ($isTemporaryAccount) {
                        // For temporary accounts, only count movements in this month
                        $category_beginning = 0;
                    } else {
                        // For permanent accounts, count movements before this month
                        $category_beginning = $account->journalEntryLines
                            ->where('journalEntry.latestStatus.name', 'Posted')
                            ->filter(function ($line) use ($cat, $periodStart) {
                                $journal = $line->journalEntry;
                                if (! $journal) return false;

                                return
                                    $journal->journal_date < $periodStart &&
                                    $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                            })
                            ->reduce(fn ($carry, $line) => $carry + ($line->debit - $line->credit), 0);
                    }

                    // Category movement inside the month
                    $category_period = $account->journalEntryLines
                        ->where('journalEntry.latestStatus.name', 'Posted')
                        ->filter(function ($line) use ($cat, $periodStart, $periodEnd) {
                            $journal = $line->journalEntry;
                            if (! $journal) return false;

                            return
                                $journal->journal_date >= $periodStart &&
                                $journal->journal_date <= $periodEnd &&
                                $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                        })
                        ->reduce(fn ($carry, $line) => $carry + ($line->debit - $line->credit), 0);

                    // Category ending balance
                    $category_ending = $category_beginning + $category_period;

                    $category_breakdown[$cat->id] = $category_ending;
                }

                $account->category_breakdown = $category_breakdown;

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

            // ============================
            // ADD CALCULATED RETAINED EARNINGS FOR THIS MONTH
            // ============================
            $monthlyRE = null;
            if ($month == 12) {
                // Only calculate RE at year-end
                $monthlyRE = $this->reCalculationService->calculateRetainedEarningsForPeriod(
                    organization_id: $organization_id,
                    reportDate: $periodEnd,
                    allCategoryIds: $allCategoryIds ?? []
                );

                if ($monthlyRE) {
                    // Check if RE already exists in collection
                    $existingREIndex = $monthlyAccounts->search(function ($acc) {
                        return stripos($acc->label_name, 'retained earnings') !== false;
                    });

                    if ($existingREIndex !== false) {
                        $monthlyAccounts[$existingREIndex] = $monthlyRE;
                    } else {
                        $monthlyAccounts->push($monthlyRE);
                    }
                }
            }

            $results->push([
                'month_label' => $monthLabel,
                'accounts'    => $monthlyAccounts,
                'total_debit' => $monthlyAccounts->sum('display_debit'),
                'total_credit'=> $monthlyAccounts->sum('display_credit'),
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
