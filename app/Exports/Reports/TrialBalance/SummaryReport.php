<?php

namespace App\Exports\Reports\TrialBalance;

use App\Services\Reports\TrialBalance\QueryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class SummaryReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;
    public $period_range;
    public $has_breakdowns;
    public $maxLevels;

    public function __construct($organization_id, $period_range, $has_breakdowns = false)
    {
        $this->organization_id = $organization_id;
        $this->period_range = $period_range;
        $this->has_breakdowns = $has_breakdowns;
        $this->maxLevels = 0;
    }

    public function title(): string
    {
        return "Trial Balance Summary";
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);

            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();
        }
        $has_breakdowns = $this->has_breakdowns ?? false;

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareSummaryData(
            organization_id: $this->organization_id,
            startDate: $start,
            endDate: $end,
            has_breakdowns: $has_breakdowns,
        );

        $this->maxLevels = $totals['maxLevels'];

        return view('exports.reports.trial-balance.summary-report', array_merge([
            'startDate' => $start,
            'endDate' => $end,
        ],$totals));
    }


    private function columnLetter($index)
    {
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index);
    }

    public function columnFormats(): array
    {
        $maxLevels = $this->maxLevels; // Passed from totals array

        // Compute column indexes
        $beginCol = 4 + $maxLevels;
        $debitCol = 5 + $maxLevels;
        $creditCol = 6 + $maxLevels;
        $endingCol = 7 + $maxLevels;

        return [
            $this->columnLetter($beginCol)  => '#,##0.00;(#,##0.00)',
            $this->columnLetter($debitCol)  => '#,##0.00;(#,##0.00)',
            $this->columnLetter($creditCol) => '#,##0.00;(#,##0.00)',
            $this->columnLetter($endingCol) => '#,##0.00;(#,##0.00)',
        ];

    }
}
