<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use App\Services\Reports\SalesSummaryReport\PrepareDataService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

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
        return "Sales Summary Report (By Period)";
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

        $perPeriodService = new PrepareDataService();
        $totals = $perPeriodService->calculatePerPeriod($this->organization_id, $startDate, $endDate);

        $periods['months'] = $perPeriodService->sortMonths($periods['months'], $totals['groupedSales'], $this->sort, $this->direction);

        return view('exports.reports.sales-summary.by-period', array_merge([
            'periods' => $periods,
        ],$totals));
    }

    public function columnFormats(): array
    {
        return [
            // 'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
