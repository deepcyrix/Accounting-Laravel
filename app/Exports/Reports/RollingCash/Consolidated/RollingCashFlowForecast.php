<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RollingCashFlowForecast implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    use Exportable;

    public $organization_id;

    public $reportDate;

    public $period;

    public function __construct($organization_id, $reportDate, $period)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
    }

    public function title(): string
    {
        return "Rolling Cash Flow Forecast";
    }

    public function view() : View
    {

        $titleRange = $this->getTitleRange($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            ->whereHas('transactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();
        $balanceSum = 0;
        if(request()->perspective !== 'inflows_and_outflows_perspective'){
            foreach ($bankAccounts as $account) {
                $balanceSum += $account->getPreviousBalanceAttribute($this->reportDate);
            }
        }

        $lastBankBalanceTotal = $balanceSum;

        $invoicesQuery = Invoice::where('organization_id', $this->organization_id)
            ->where('due_date', '<=', end($rangeFromNow))
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->orderBy('due_date');

        $invoicesByDueDate = $invoicesQuery;
        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesByDueDate, $rangeFromNow);

        $otherInflowsQuery = OtherInflow::where('organization_id', $this->organization_id)
            ->with([
                'customer',
                'project'
            ])
            ->where('status', 'active')
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('expected_date', '<=', end($rangeFromNow));
            })
            ->orderBy('expected_date');

        $otherInflowsByDueDate = $otherInflowsQuery;
        $otherInflowTotals = $this->calculateTotalsByDueDate($otherInflowsByDueDate, $rangeFromNow, 'expected_date', 'total_expected_amt');

        $eloPaymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Uploaded PDF'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('req_payment_date');

        $paymentRequestsByDueDate = $eloPaymentRequests;
        $paymentRequestTotals = $this->calculateTotalsByDueDate($eloPaymentRequests, $rangeFromNow, 'req_payment_date', 'total_amt');

        $budgetQuery = BudgetAllocation::where('organization_id', $this->organization_id)
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
            ->whereIn('status', ['active'])
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('approx_date', '<=', end($rangeFromNow));
            })
            ->orderBy('approx_date');

        $budgetAllocationsByDueDate = $budgetQuery;
        $budgetAllocationTotals = $this->calculateTotalsByDueDate($budgetAllocationsByDueDate, $rangeFromNow, 'approx_date', 'total_amt');

        $vatReserves = BankTransaction::where('organization_id', $this->organization_id)
            ->where('vat_output', '>', 0)
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('date', '<=', end($rangeFromNow));
            })
            ->orderBy('date');
        $vatReservesByDueDate = $vatReserves;
        $vatReserveTotals = $this->calculateTotalsByDueDate($vatReservesByDueDate, $rangeFromNow, 'date', 'vat_output');

        $b2 = $lastBankBalanceTotal;
        $b3 = $invoiceTotals[$rangeFromNow[0]];
        $b4 = $otherInflowTotals[$rangeFromNow[0]];
        $b5 = $b2 + $b3 + $b4;
        $b6 = $paymentRequestTotals[$rangeFromNow[0]];
        $b7 = $budgetAllocationTotals[$rangeFromNow[0]];
        $b67 = $b6 + $b7;
        $b8 = $b5 - $b67;
        $b9 = $vatReserveTotals[$rangeFromNow[0]];
        $b10 = $b8 - $b9;

        $rollingCash1 = [$b2, $b5, $b8, $b67, $b9, $b10];

        $c2 = $b10;
        $c3 = $invoiceTotals[$rangeFromNow[1]];
        $c4 = $otherInflowTotals[$rangeFromNow[1]];
        $c5 = $c2 + $c3 + $c4;
        $c6 = $paymentRequestTotals[$rangeFromNow[1]];
        $c7 = $budgetAllocationTotals[$rangeFromNow[1]];
        $c67 = $c6 + $c7;
        $c8 = $c5 - $c67;
        $c9 = $vatReserveTotals[$rangeFromNow[1]];
        $c10 = $c8 - $c9;

        $rollingCash2 = [$c2, $c5, $c8, $c67, $c9, $c10];

        $d2 = $c10;
        $d3 = $invoiceTotals[$rangeFromNow[2]];
        $d4 = $otherInflowTotals[$rangeFromNow[2]];
        $d5 = $d2 + $d3 + $d4;
        $d6 = $paymentRequestTotals[$rangeFromNow[2]];
        $d7 = $budgetAllocationTotals[$rangeFromNow[2]];
        $d67 = $d6 + $d7;
        $d8 = $d5 - $d67;
        $d9 = $vatReserveTotals[$rangeFromNow[2]];
        $d10 = $d8 - $d9;

        $rollingCash3 = [$d2, $d5, $d8, $d67, $d9, $d10];

        $e2 = $d10;
        $e3 = $invoiceTotals[$rangeFromNow[3]];
        $e4 = $otherInflowTotals[$rangeFromNow[3]];
        $e5 = $e2 + $e3 + $e4;
        $e6 = $paymentRequestTotals[$rangeFromNow[3]];
        $e7 = $budgetAllocationTotals[$rangeFromNow[3]];
        $e67 = $e6 + $e7;
        $e8 = $e5 - $e67;
        $e9 = $vatReserveTotals[$rangeFromNow[3]];
        $e10 = $e8 - $e9;

        $rollingCash4 = [$e2, $e5, $e8, $e67, $e9, $e10];

        $f2 = $e10;
        $f3 = $invoiceTotals[$rangeFromNow[4]];
        $f4 = $otherInflowTotals[$rangeFromNow[4]];
        $f5 = $f2 + $f3 + $f4;
        $f6 = $paymentRequestTotals[$rangeFromNow[4]];
        $f7 = $budgetAllocationTotals[$rangeFromNow[4]];
        $f67 = $f6 + $f7;
        $f8 = $f5 - $f67;
        $f9 = $vatReserveTotals[$rangeFromNow[4]];
        $f10 = $f8 - $f9;

        $rollingCash5 = [$f2, $f5, $f8, $f67, $f9, $f10];


        return view('exports.reports.rolling-cash.consolidated.rolling-cash-flow-forecast',[
            'titleRange' => $titleRange,
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'bankAccounts' => $bankAccounts,
            'invoiceTotals' => $invoiceTotals,
            'otherInflowTotals' => $otherInflowTotals,
            'paymentRequestTotals' => $paymentRequestTotals,
            'budgetAllocationTotals' => $budgetAllocationTotals,
            'rollingCash1' => $rollingCash1,
            'rollingCash2' => $rollingCash2,
            'rollingCash3' => $rollingCash3,
            'rollingCash4' => $rollingCash4,
            'rollingCash5' => $rollingCash5,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }

    public function getTitleRange($date, $type)
    {
        switch ($type) {
            case 'weekly':
                $rangeBefore = weeksBefore(5, $date);
                $rangeFromNow = weeksFromNow(5, $date);
                $title = 'Weekly Rolling Cash Flow Forecast';
                break;
            case 'monthly':
                $rangeBefore = monthsBefore(5, $date);
                $rangeFromNow = monthsFromNow(5, $date);
                $title = 'Monthly Rolling Cash Flow Forecast';
                break;
            case 'quarterly':
                $rangeBefore = quartersBefore(4, $date);
                $rangeFromNow = quartersFromNow(5, $date);
                $title = 'Quarterly Rolling Cash Flow Forecast';
                break;
            case 'annually':
                $rangeBefore = yearsBefore(4, $date);
                $rangeFromNow = yearsFromNow(5, $date);
                $title = 'Yearly Rolling Cash Flow Forecast';
                break;
            default:
                $rangeBefore = daysBefore(5, $date);
                $rangeFromNow = daysFromNow(5, $date);
                $title = 'Daily Rolling Cash Flow Forecast';
                break;
        }

        return $titleRange = [
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'title' => $title,
        ];
    }

    public function calculateTotalsByDueDateInvoice($items, array $rangeFromNow): array
    {
        $totals = [];
        $date = $rangeFromNow[0];

        foreach ($rangeFromNow as $index => $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay()->toDateString();
            }
             // Clone the query builder to create a new query instance
            $filteredQuery = clone $items;

            // Adjust the query for the date range
            if ($index == 0) {
                $filteredQuery = $filteredQuery->where('due_date', '<=', $dueDate);
            } else {
                $filteredQuery = $filteredQuery
                    ->whereBetween('due_date', [Carbon::parse($date)->toDateString(), $dueDate]);
            }

            // $totals[$dueDate] = $filteredQuery->sum('total') - $filteredQuery->sum('ptd');
            $actual_collected = $filteredQuery->get()->flatMap(function ($invoice){
                return $invoice->histories->pluck('pivot.amount');
            })->sum();
            $ewt = $filteredQuery->sum('ewt');
            $totals[$dueDate] = $filteredQuery->sum('total') - ($actual_collected + $ewt);
            $date = $dueDate;
        }

        return $totals;
    }

    public function calculateTotalsByDueDate($items, array $rangeFromNow, string $dateField, string $totalField): array
    {
        $totals = [];
        $date = $rangeFromNow[0];

        foreach ($rangeFromNow as $index => $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay()->toDateString();
            }
             // Clone the query builder to create a new query instance
            $filteredQuery = clone $items;

            // Adjust the query for the date range
            if ($index == 0) {
                $filteredQuery = $filteredQuery->where($dateField, '<=', $dueDate);
            } else {
                $filteredQuery = $filteredQuery->whereBetween($dateField, [Carbon::parse($date)->toDateString(), $dueDate]);
            }

            $totals[$dueDate] = $filteredQuery->sum($totalField);
            $date = $dueDate;
        }

        return $totals;
    }
}
