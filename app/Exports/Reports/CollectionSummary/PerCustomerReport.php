<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerCustomerReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $customer;

    public function __construct($organization_id, $startDate, $endDate, $period, $customer)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->customer = $customer;
    }

    public function title(): string
    {
        $customer = Customer::findOrFail($this->customer);
        return "{$customer->entry} Collection Summary Report";
    }

    public function view(): View
    {
        $period = $this->period ? strtolower($this->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $endOfRanges = [];

        $customer_id = $this->customer ?? '';
        $requestCustomer = Customer::where('organization_id', $this->organization_id)
            ->with(['invoices'])
            ->whereHas('invoices')
            ->when($customer_id, function ($query, $customer_id) {
                $query->whereId($customer_id);
            })
            ->first();

        $invoices = collect();
        $invoice_collections = [];

        foreach ($requestCustomer->invoices as $invoice) {
            $invoice_collections[$invoice->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
                $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();

                $amounts = $invoice->histories
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                if ($amounts->sum() > 0) {
                    $invoice_collections[$invoice->code][$range['end_date']] = $amounts->sum();
                    $invoices->push($invoice);
                }
            }
        }

        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return view('exports.reports.collection-summary.per-customer', [
            'period' => $period,
            'dateRanges' => $dateRanges, 
            'invoice_collections' => $invoice_collections,
            'invoices' => $invoices,
            'requestCustomer' => $requestCustomer,
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
