<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DetailedReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public function __construct($organization_id, $startDate, $endDate, $period)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
    }

    public function title(): string
    {
        return "Collection Summary Detailed";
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

        $invoice_collections = [];
        $sum_invoice_collections = [];
        $categories = ['sales', 'service', 'progress-billing'];

        // Pre-build the valid ranges condition
        $rangeConditions = function ($query) use ($startDate, $endDate) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            $query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
        };

        $invoices = Invoice::where('organization_id', $this->organization_id)
                ->with([
                    'histories' => $rangeConditions,
                    'customer'
                ]) // Eager-load filtered histories
                ->whereHas('histories', $rangeConditions) // Filter invoices with matching histories
                ->get();

        // Process each invoice and its associated histories
        foreach ($invoices as $invoice) {
            $invoice_collections[$invoice->code] = [];

            foreach ($validRanges as $range) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay()->format('Y-m-d');
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay()->format('Y-m-d');

                // Extract amounts for the given date range
                $amounts = $invoice->histories
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.amount');

                // Store the sum of amounts for this invoice and date range
                $invoice_collections[$invoice->code][$range['end_date']] = $amounts->sum();
            }
        }

        // Extract date ranges for the Blade view
        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return view('exports.reports.collection-summary.detailed', [
            'period' => $period,
            'dateRanges' => $dateRanges,
            'invoice_collections' => $invoice_collections,
            'invoices' => $invoices,
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
