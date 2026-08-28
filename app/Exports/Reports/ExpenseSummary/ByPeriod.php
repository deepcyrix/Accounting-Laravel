<?php

namespace App\Exports\Reports\ExpenseSummary;

use App\Services\Reports\ExpenseSummaryReport\PeriodService;
use App\Services\Reports\ExpenseSummaryReport\PrepareDataService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class ByPeriod implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{
    public $organization_id;
    public $start_year;

    public $range;

    public $sort;

    public $direction;

    public function __construct($organization_id, $start_year, $range, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Expense Summary Report (By Period)";
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        $service = new PeriodService(
            startYear: $this->start_year,
            range: $this->range,
            startMonth: 1,
            endMonth: 12,
        );

        $periods = $service->getPeriodData();

        [$startDate, $endDate] = $service->getDateRange();

        $perPeriodService = new PrepareDataService();
        $totals = $perPeriodService->calculatePerPeriod($this->organization_id);

        $periods['months'] = $perPeriodService->sortMonths($periods['months'], $totals['groupedValues'], $this->sort, $this->direction);

        return view('exports.reports.expense-summary.by-period', array_merge([
            'periods' => $periods
        ], $totals));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
