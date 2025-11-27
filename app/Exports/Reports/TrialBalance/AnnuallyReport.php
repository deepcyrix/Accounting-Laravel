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

class AnnuallyReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;
    public $start_year;
    public $has_breakdowns;
    public $maxLevels;

    public function __construct($organization_id, $start_year, $has_breakdowns = false)
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->has_breakdowns = $has_breakdowns;
        $this->maxLevels = 0;
    }

    public function title(): string
    {
        return "Trial Balance - Annually Format";
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================
        $startYear = $this->start_year ?? now()->year;
        $year = Carbon::createFromFormat('Y', $startYear)->year;

        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end   = Carbon::create($year, 12, 31)->endOfDay();

        $has_breakdowns = $this->has_breakdowns ?? false;

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareSummaryData(
            organization_id: $this->organization_id,
            startDate: $start,
            endDate: $end,
            has_breakdowns: $has_breakdowns,
        );

        $this->maxLevels = $totals['maxLevels'];

        return view('exports.reports.trial-balance.annually-report', array_merge([
            'endDate' => $end
        ], $totals));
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
