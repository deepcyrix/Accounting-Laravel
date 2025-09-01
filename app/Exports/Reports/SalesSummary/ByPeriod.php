<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Services\Reports\SalesSummaryReport\PeriodService;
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

    public function __construct($organization_id, $start_year, $range)
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->range = $range;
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

        $invoices = Invoice::where('organization_id', $this->organization_id)
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->get(['subtotal_sales', 'inv_date']);

        $groupedSales = $invoices->groupBy(function ($invoice) {
            return Carbon::parse($invoice->inv_date)->format('Y-F'); // e.g., "2023-January"
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });

        $yearlyTotals = $invoices->groupBy(function ($invoice) {
            return Carbon::parse($invoice->inv_date)->format('Y');
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });


        return view('exports.reports.sales-summary.by-period', [
            'periods' => $periods,
            'groupedSales' => $groupedSales,
            'yearlyTotals' => $yearlyTotals,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            // 'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
