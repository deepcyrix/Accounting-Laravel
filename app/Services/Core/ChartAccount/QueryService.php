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
    public function prepareShowData(int $organization_id, $account, $startDate, $endDate, $search, $allCategoryIds = [])
    {

        // ==========================================================
        // 1. GET OPENING BALANCE
        // ==========================================================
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
            // ->whereDate('journal_date', '<', $start)
            ->selectRaw("SUM(debit - credit) as balance")
            ->value('balance') ?? 0;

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

        $endingBalance = $opening 
            + ($transactions->sum('debit') - $transactions->sum('credit'));

        // ==========================================================
        // 3. PREPEND OPENING BALANCE AS FAKE TRANSACTION
        // ==========================================================
        $openingRow = collect([
            (object)[
                'is_opening' => true,
                'date' => Carbon::parse($startDate)->format('M d'),
                'description' => 'Opening Balance',
                'debit' => $opening > 0 ? $opening : null,
                'credit' => $opening < 0 ? abs($opening) : null,
            ]
        ]);

        // merge
        $entries = $openingRow->merge($transactions);

        return [
            'entries' => $entries,
            'openingBalance' => $opening,
            'endingBalance' => $endingBalance,
        ];
    }
}