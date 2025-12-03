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
        $allCategoryIds = null,
        $has_breakdowns = false,
        $isPaginated = false,
        $selectedCategories = [],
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
            ->withSum(['journalEntryLines as beginning_debit_sum' => function ($q) use ($startDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function ($j) use ($startDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $startDate);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')

            // ============================
            // BEGINNING CREDIT
            // ============================
            ->withSum(['journalEntryLines as beginning_credit_sum' => function ($q) use ($startDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function ($j) use ($startDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', fn($s) => $s->where('name', 'Posted'));
                    $j->where('journal_date', '<', $startDate);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(credit), 0)'));
            }], 'credit')
            // ============================
            // PERIOD DEBIT
            // ============================
            ->withSum(['journalEntryLines as debit_sum' => function ($q) use ($startDate, $endDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function($j) use($startDate, $endDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->whereBetween('journal_date', [$startDate, $endDate]);
                    $j->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                });
                $q->select(DB::raw('COALESCE(SUM(debit), 0)'));
            }], 'debit')
            // ============================
            // PERIOD CREDIT
            // ============================
            ->withSum(['journalEntryLines as credit_sum' => function ($q) use ($startDate, $endDate, $allCategoryIds) {
                $q->whereHas('journalEntry', function($j) use($startDate, $endDate, $allCategoryIds) {
                    $j->whereHas('latestStatus', function($status){
                        $status->where('name', 'Posted');
                    });
                    $j->whereBetween('journal_date', [$startDate, $endDate]);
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

        // ============================
        // CATEGORY BREAKDOWN MAPPING
        // ============================
        $chart_accounts = $chart_accounts->map(function ($acc) use ($startDate, $endDate, $selectedCategories) {

            // ensure we have a clean array for breakdown
            $category_breakdown = [];

            foreach ($selectedCategories as $cat) {

                // 1) Compute beginning movements for this category (before startDate)
                $beginning_sum = $acc->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use ($cat, $startDate) {
                        $journal = $line->journalEntry;
                        if (! $journal) return false;

                        // posted AND before period start AND category matches
                        return
                            $journal->journal_date < $startDate &&
                            $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                    })
                    ->reduce(function ($carry, $line) {
                        return $carry + ($line->debit - $line->credit);
                    }, 0);

                // 2) Compute movements for this category during the period
                $period_sum = $acc->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use ($cat, $startDate, $endDate) {
                        $journal = $line->journalEntry;
                        if (! $journal) return false;

                        return
                            $journal->journal_date >= $startDate &&
                            $journal->journal_date <= $endDate &&
                            $journal->categories->pluck('id')->intersect($cat->all_ids)->isNotEmpty();
                    })
                    ->reduce(function ($carry, $line) {
                        return $carry + ($line->debit - $line->credit);
                    }, 0);

                // 3) Category beginning balance should be the beginning_sum
                //    (not the account's global beginning unless you intend that)
                $category_beginning = $beginning_sum;

                // 4) Category ending = category beginning + period movement
                $category_ending = $category_beginning + $period_sum;

                // store breakdown (you can also keep beginning & period if needed)
                $category_breakdown[$cat->id] = $category_ending;
            }

            $acc->category_breakdown = $category_breakdown;

            return $acc;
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
                // Beginning balance = entries BEFORE this month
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

            $monthlyAccounts = $monthlyAccounts->map(function ($account) use ($periodStart, $periodEnd, $allCategoryIds, $selectedCategories) {

                // ===============================
                // EXISTING BEGINNING BALANCE CODE
                // ===============================
                $beginningDebit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use($allCategoryIds) {
                        if (empty($allCategoryIds)) return true;
                        return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                    })
                    ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                    ->sum('debit');

                $beginningCredit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use($allCategoryIds) {
                        if (empty($allCategoryIds)) return true;
                        return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                    })
                    ->filter(fn ($l) => $l->journalEntry->journal_date < $periodStart)
                    ->sum('credit');

                $beginningBalance = $beginningDebit - $beginningCredit;

                // ===============================
                // EXISTING PERIOD MOVEMENT CODE
                // ===============================
                $periodDebit = $account->journalEntryLines
                    ->where('journalEntry.latestStatus.name', 'Posted')
                    ->filter(function ($line) use($allCategoryIds) {
                        if (empty($allCategoryIds)) return true;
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
                        if (empty($allCategoryIds)) return true;
                        return $line->journalEntry->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty();
                    })
                    ->filter(fn ($l) =>
                        $l->journalEntry->journal_date >= $periodStart &&
                        $l->journalEntry->journal_date <= $periodEnd
                    )
                    ->sum('credit');

                $endingBalance = $periodDebit - $periodCredit;

                $account->beginning_balance = $beginningBalance;
                $account->debit = $periodDebit;
                $account->credit = $periodCredit;
                $account->ending_balance = $beginningBalance + $endingBalance;

                // ===============================
                // DISPLAY COLUMNS
                // ===============================
                if ($endingBalance > 0) {
                    $account->display_debit = $endingBalance;
                    $account->display_credit = 0;
                } elseif ($endingBalance < 0) {
                    $account->display_debit = 0;
                    $account->display_credit = abs($endingBalance);
                } else {
                    $account->display_debit = 0;
                    $account->display_credit = 0;
                }

                // ===============================
                // ⭐ CATEGORY BREAKDOWN (NEW)
                // ===============================
                $category_breakdown = [];

                foreach ($selectedCategories as $cat) {

                    // Category beginning balance (before this month)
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