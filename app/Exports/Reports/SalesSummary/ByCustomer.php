<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Customer;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use App\Services\Reports\SalesSummaryReport\PrepareDataService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class ByCustomer implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{
    public $organization_id;
    public $start_year;

    public $range;

    public $sort;

    public $direction;

    public function __construct($organization_id, $start_year, $range, $sort = 'customer', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->range = $range;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Sales Summary Report (By Customer)";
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

        $perVatService = new PrepareDataService();
        $totals = $perVatService->calculatePerCustomer(
            $this->organization_id,
            $startDate,
            $endDate,
            false,
            $this->sort,
            $this->direction,
        );

        return view('exports.reports.sales-summary.by-customer',array_merge([
            'periods' => $periods,
        ], $totals));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
