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

class CashflowSummary implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return 'Cashflow Summary Report';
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
        $otherInflows = collect();
        $vatReserves = collect();
        $paymentRequests = collect();

        $preloadPaymentRequests = $project->paymentRequests()
                ->with([
                    'checkVouchers',
                    'cashVouchers',
                    'pettyCashVouchers',
                    'telexVouchers',
                    'disbursementVouchers',
                    'bankTransactions',
                ])
                ->whereHas('bankTransactions', function($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Closed'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                })
                ->get();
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
        // Preload other inflows
        $preloadOtherInflows = $project->otherInflows()
            ->whereNotNull('received_date')
            ->with('bankTransactions')
            ->whereHas('bankTransactions', function($query) {
                $query->where('recon_status','reconciled');
            })
            ->get();


        $actual_invoice_collections = [];
        $actual_other_inflows = [];
        $actual_cash_inflows = [];
        $actual_disbursements = [];
        $net_cash_flow = [];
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


            $otherInflowsForRange = $preloadOtherInflows
                ->filter(function ($inflow) use ($range, $timeStampStart, $timeStampEnd) {
                    // return Carbon::parse($inflow->received_date)
                    //     ->between($range['start_date'], $range['end_date']);
                    return $inflow->bankTransactions->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)
                            ->between($timeStampStart, $timeStampEnd);
                    });
                });
            $otherInflows = $otherInflowsForRange;
            $actual_other_inflows[$range['end_date']] = $otherInflows->flatMap(function ($inflow) use ($range, $timeStampStart, $timeStampEnd){
                return $inflow
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
            ->sum();
            // $actual_other_inflows[$range['end_date']] = $otherInflows->sum('total_expected_amt');

            $sumActualInflows[$range['end_date']] = $actual_invoice_collections[$range['end_date']] + $actual_other_inflows[$range['end_date']];

            $paymentRequestsForRange = $preloadPaymentRequests
                ->filter(function ($paymentRequest) use ($range, $timeStampStart, $timeStampEnd) {
                    return $paymentRequest
                        ->bankTransactions
                        ->contains(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                            return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                        });
                });

            $filteredPaymentRequests = $paymentRequestsForRange->map(function ($paymentRequest) use ($range, $timeStampStart, $timeStampEnd) {
                $filteredBankTransactions = $paymentRequest
                    ->bankTransactions
                    ->filter(function ($transaction) use ($range, $timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                    });
                return [
                    'payee' => $paymentRequest->payee?->entry,
                    'code' => $paymentRequest->code,
                    'description' => $paymentRequest->purpose,
                    'transactions' => $filteredBankTransactions->map(function ($history) {
                        return [
                            'date' => $history->date,
                            'amount' => $history->pivot->allocated_amount,
                        ];
                    }),
                ];
            });

            $paymentRequests = $paymentRequests->merge($filteredPaymentRequests);
            $actualPaymentRequests = $paymentRequestsForRange;
            $disbursements[$range['end_date']] = $actualPaymentRequests->sum(function ($paymentRequest) use ($range, $timeStampStart, $timeStampEnd) {
                return $paymentRequest
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->sum('pivot.allocated_amount');
            });

            $net_cash_flow[$range['end_date']] =
                    ($sumActualInflows[$range['end_date']] - $disbursements[$range['end_date']]);
                    // - ($vat_collections[$range['end_date']] ?? 0);
        }

        $dateRanges = $endOfRanges;

        return view('exports.reports.cashflow-summary.per-project.cashflow-summary', [
            'project' => $project,
            'period' => $this->period,
            'dateRanges' => $dateRanges,
            // 'invoices' => $invoices,
            // 'preloadOtherInflows' => $preloadOtherInflows,
            // 'paymentRequests' => $paymentRequests,
            'actual_invoice_collections' => $actual_invoice_collections,
            'actual_other_inflows' => $actual_other_inflows,
            'disbursements' => $disbursements,
            'sumActualInflows' => $sumActualInflows,
            'net_cash_flow' => $net_cash_flow,
        ]);
    }

    public function columnFormats(): array
    {
        return [];
    }
}
