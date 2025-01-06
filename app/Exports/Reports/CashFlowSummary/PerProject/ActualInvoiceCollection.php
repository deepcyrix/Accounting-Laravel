<?php

namespace App\Exports\Reports\CashFlowSummary\PerProject;

use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ActualInvoiceCollection implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $project;

    public function __construct($organization_id, $startDate, $endDate, $period, $project)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->project = $project;
    }

    public function title(): string
    {
        return 'Actual Invoice Collections';
    }

    public function view(): View
    {
        $projects = Project::where('organization_id', $this->organization_id)->get();
        $requestProject = Project::whereId($this->project)->first();
        $project = $requestProject ?? $projects[0];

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

        $validRanges = $rangeValidators[$period];
        $endOfRanges = [];
        $invoices = collect();
        $actual_invoices = collect();

        // Preload invoices with histories
        $preloadInvoices = $project->invoices()
            ->with(['histories', 'customer','bankTransactions'])
            ->whereHas('bankTransactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('histories', function ($query) use ($validRanges) {
                foreach ($validRanges as $range) {
                    $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                }
            })
            ->get();

        $actual_invoice_collections = [];
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

            array_push($endOfRanges, $range['end_date']);

            $invoicesForRange = $preloadInvoices
                ->filter(function ($invoice) use ($range, $timeStampStart, $timeStampEnd) {
                    return $invoice
                        // ->histories
                        ->bankTransactions
                        ->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                            return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                        });
                });

            $filteredInvoices = $invoicesForRange->map(function ($invoice) use ($range, $timeStampStart, $timeStampEnd) {
                $filteredBankTransactions = $invoice
                    ->bankTransactions
                    ->filter(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                    });
                return [
                    'customer' => $invoice->customer?->entry,
                    'category' => $invoice->category,
                    'code' => $invoice->code,
                    'description' => $invoice->invoiceItems()->first()?->description,
                    'transactions' => $filteredBankTransactions->map(function ($history) {
                        return [
                            'date' => $history->date,
                            'amount' => $history->pivot->allocated_amount,
                        ];
                    }),
                ];
            });
            $invoices = $invoices->merge($filteredInvoices);
            $actual_invoices = $invoicesForRange;
            $actual_invoice_collections[$range['end_date']] = $actual_invoices->sum(function ($invoice) use ($range, $timeStampStart, $timeStampEnd) {
                return $invoice
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->sum('pivot.allocated_amount');
            });


        }

        return view('exports.reports.cashflow-summary.per-project.actual-invoice-collections', [
            'project' => $project,
            'period' => $this->period,
            'invoices' => $invoices,
            'actual_invoice_collections' => $actual_invoice_collections,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1
        ];
    }
}
