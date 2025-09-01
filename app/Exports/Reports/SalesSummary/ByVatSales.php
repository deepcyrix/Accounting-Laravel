<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Inflows\Invoice;
use App\Services\Reports\SalesSummaryReport\PeriodService;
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

        $invoices = Invoice::where('organization_id', $this->organization_id)
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->get([
                'subtotal_sales', 
                'vatable', // VAT Sales
                'vatz', // Zero Rated VAT
                'vatx', // VAT Exempt
                'total_non_vat', // Non VAT
                'vat', // VAT
                'total', // Total VAT Inc
                'inv_date'
            ]);

        $totalsByYear = $invoices->groupBy(function ($invoice) {
            return $invoice->inv_date->format('Y'); // group by year
        })->map(function ($group) {
            return [
                'vat_sales'     => $group->sum('vatable'),
                'zero_rated'    => $group->sum('vatz'),
                'vat_exempt'    => $group->sum('vatx'),
                'non_vat'       => $group->sum('total_non_vat'),
                'subtotal_sales'=> $group->sum('subtotal_sales'),
                'vat_amount'    => $group->sum('vat'),
                'total_vat_inc' => $group->sum('total'),
            ];
        });



        return view('exports.reports.sales-summary.by-vat-sales',[
            'periods' => $periods,
            'totalsByYear' => $totalsByYear
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }

}
