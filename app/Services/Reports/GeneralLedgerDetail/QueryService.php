<?php

namespace App\Services\Reports\GeneralLedgerDetail;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;

class QueryService
{
    public function prepareShowData(
        int $organizationId,
        Carbon $startDate,
        Carbon $endDate,
        array $allCategoryIds = [],
        ?array $chartAccountIds = null,
    ): array {
        $applyJournalEntryFilters = function ($query) use ($organizationId, $startDate, $endDate, $allCategoryIds) {
            $query->where('organization_id', $organizationId)
                ->whereBetween('journal_date', [$startDate, $endDate])
                ->whereHas('latestStatus', function ($statusQuery) {
                    $statusQuery->where('name', 'Posted');
                })
                ->when($allCategoryIds !== [], function ($journalQuery) use ($allCategoryIds) {
                    $journalQuery->whereHas('categories', function ($categoryQuery) use ($allCategoryIds) {
                        $categoryQuery->whereIn('categories.id', $allCategoryIds);
                    });
                });
        };

        $lines = JournalEntryLine::query()
            ->where('organization_id', $organizationId)
            ->when($chartAccountIds !== null, function ($query) use ($chartAccountIds) {
                $query->whereIn('chart_of_account_id', $chartAccountIds);
            })
            ->whereHas('chartOfAccount', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })
            ->whereHas('journalEntry', $applyJournalEntryFilters)
            ->with([
                'chartOfAccount',
                'customer',
                'vendor',
                'journalEntry' => function ($query) {
                    $query->with(['project', 'journable']);
                },
            ])
            ->get();

        $accountOrder = ChartAccount::defaultOrder()
            ->where('organization_id', $organizationId)
            ->pluck('id')
            ->flip();

        $lines = $lines->sortBy(function (JournalEntryLine $line) use ($accountOrder) {
            $journalDate = Carbon::parse($line->journalEntry->journal_date)->format('Y-m-d');

            return \sprintf(
                '%010d-%s-%010d',
                $accountOrder->get($line->chart_of_account_id, PHP_INT_MAX),
                $journalDate,
                $line->id,
            );
        })->values();

        $months = collect();
        $monthCursor = $startDate->copy()->startOfMonth();
        $lastMonth = $endDate->copy()->startOfMonth();

        while ($monthCursor->lessThanOrEqualTo($lastMonth)) {
            $months->push($monthCursor->format('M Y'));
            $monthCursor->addMonth();
        }

        $ledgerGroups = [];
        $grandTotals = array_fill_keys($months->all(), 0.0);

        foreach ($lines->groupBy('chart_of_account_id') as $accountLines) {
            $account = $accountLines->first()->chartOfAccount;
            $monthlyTotals = array_fill_keys($months->all(), 0.0);
            $details = [];

            foreach ($accountLines as $line) {
                $journalEntry = $line->journalEntry;
                $month = Carbon::parse($journalEntry->journal_date)->format('M Y');
                // if ($line->ledger_amount > 0) {
                //     dd($line);
                // }
                $amount = round((float) ($line->ledger_amount > 0 ? $line->ledger_amount : ($line->debit - $line->credit)), 2);
                $monthlyTotals[$month] += $amount;
                $grandTotals[$month] += $amount;

                $details[] = [
                    'name' => $line->customer?->entry ?? $line->vendor?->entry ?? '',
                    'project' => $journalEntry->project?->name ?? '',
                    'remarks' => filled($journalEntry->remarks)
                        ? $journalEntry->remarks
                        : ($journalEntry->description ?? ''),
                    'journalEntryCode' => $journalEntry->code,
                    'journalEntryLink' => $journalEntry->route_jeid_link,
                    'documentLink' => $journalEntry->supporting_document,
                    'month' => $month,
                    'amount' => $amount,
                ];
            }

            $ledgerGroups[] = [
                'accountName' => $account->label_name,
                'details' => $details,
                'monthlyTotals' => $monthlyTotals,
                'total' => array_sum($monthlyTotals),
            ];
        }

        return [
            'ledgerGroups' => $ledgerGroups,
            'months' => $months,
            'grandTotals' => $grandTotals,
            'grandTotal' => round(array_sum($grandTotals), 2),
        ];
    }
}
