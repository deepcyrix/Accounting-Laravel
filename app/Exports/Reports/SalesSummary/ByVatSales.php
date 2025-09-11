<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Inflows\Invoice;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use App\Services\Reports\SalesSummaryReport\PrepareDataService;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class ByVatSales implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{
    public $organization_id;
    public $start_year;

    public $range;

    public function __construct($organization_id, $start_year, $range)
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->range = $range;
    }

    public function title(): string
    {
        return "Sales Summary Report (By VAT Sales Type)";
    }

    public function view(): View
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
        $totals = $perVatService->calculatePerVatType($this->organization_id, $startDate, $endDate);


        return view('exports.reports.sales-summary.by-vat-sales',array_merge([
            'periods' => $periods,
        ],$totals));
    }

    public function columnFormats(): array
    {
        return [];
    }

}
