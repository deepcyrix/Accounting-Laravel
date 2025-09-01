<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Customer;
use App\Services\Reports\SalesSummaryReport\PeriodService;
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

    public function __construct($organization_id, $start_year, $range)
    {
        $this->organization_id = $organization_id;
        $this->start_year = $start_year;
        $this->range = $range;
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

        // Eager load invoices for each customer, limited by date range
        $customers = Customer::where('organization_id', $this->organization_id)
            ->with(['invoices' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('inv_date', [$startDate, $endDate])
                    ->select('id', 'customer_id', 'subtotal_sales', 'inv_date');
            }])
            ->get(['id', 'code', 'first_name', 'last_name', 'company_name'])
            ->sortBy(function ($customer) {
                return strtolower($customer->entry); // sort by custom accessor
            })
            ->values();

        $totalsByCustomerYear = [];

        foreach ($customers as $customer) {
            $totalsByCustomerYear[$customer->id] = $customer->invoices
                ->groupBy(function ($invoice) {
                    return $invoice->inv_date->format('Y');
                })
                ->map(function ($group) {
                    return $group->sum('subtotal_sales');
                })
                ->toArray();
        }
        $paginate_customers = $customers;

        return view('exports.reports.sales-summary.by-customer',[
            'periods' => $periods,
            'customers' => $customers,
            'totalsByCustomerYear' => $totalsByCustomerYear,
            'paginate_customers' => $paginate_customers
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
