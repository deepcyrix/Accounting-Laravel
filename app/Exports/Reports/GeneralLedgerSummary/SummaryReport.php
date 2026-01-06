<?php

namespace App\Exports\Reports\GeneralLedgerSummary;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class SummaryReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;
    public $period_range;
    public $categories;

    public $is_excluded;


    public function __construct($organization_id, $period_range, $categories = [], $is_excluded = false)
    {
        $this->organization_id = $organization_id;
        $this->period_range = $period_range;
        $this->categories = $categories;
        $this->is_excluded = $is_excluded;
    }

    public function title(): string
    {
        return "General Ledger Summary";
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);

            $start = \Carbon\Carbon::parse($start);
            $end   = \Carbon\Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();
        }

        $prepareQuery = new \App\Services\Reports\GeneralLedgerSummary\QueryService();
        $summaryData = $prepareQuery->prepareShowData(
            organization_id: $this->organization_id,
            isPaginated: false,
            startDate: $start,
            endDate: $end,
            allCategoryIds: $this->categories,
            isExcluded: $this->is_excluded
        );

        return view('exports.reports.general-ledger-summary.summary-report', [
            'ledgerEntries' => $summaryData['ledgerEntries'],
            'totalDebit' => $summaryData['totalDebit'],
            'totalCredit' => $summaryData['totalCredit'],
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'C' => '#,##0.00;(#,##0.00)',
            'D' => '#,##0.00;(#,##0.00)',
            'E' => '#,##0.00;(#,##0.00)',
        ];
    }
}
