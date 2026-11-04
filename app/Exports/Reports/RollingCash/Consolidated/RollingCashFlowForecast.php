<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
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

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $period, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Rolling Cash Flow Forecast";
    }

    public function view() : View
    {

        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            // ->whereHas('transactions', function($query) {
            //     // $query->where('recon_status', 'reconciled');
            // })
            ->get();
        $balanceSum = 0;
        if(request()->perspective !== 'inflows_and_outflows_perspective'){
            foreach ($bankAccounts as $account) {
                $balanceSum += $account->getPreviousBalanceAttribute(reset($rangeBefore));
            }
        }

        $lastBankBalanceTotal = $balanceSum;

        $invoicesQuery = Invoice::where('organization_id', $this->organization_id)
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('due_date', '<=', end($rangeFromNow))
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        })
                            ->whereHas('statusFlags', function ($q) {
                                $q->where('name', 'Partially collected');
                            })
                            ->whereDoesntHave('statusFlags', function ($q) {
                                $q->where('name', 'Fully collected');
                            });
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

        $receiptsQuery = AcknowledgementReceipt::where('organization_id', $this->organization_id)
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereDoesntHave('project')
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Pending');
            })
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('received_date', '<=', end($rangeFromNow));
            })
            ->orderBy('received_date');

        $receiptsByDueDate = $receiptsQuery;
        $receiptTotals = $this->calculateTotalsByDueDate($receiptsByDueDate, $rangeFromNow, 'received_date', 'amount');


        $otherInflowsQuery = OtherInflow::where('organization_id', $this->organization_id)
            ->with([
                'customer',
                'project'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('expected_date', '<=', end($rangeFromNow));
            })
            ->orderBy('expected_date');

        $otherInflowsByDueDate = $otherInflowsQuery;
        $otherInflowTotals = $this->calculateTotalsByDueDate($otherInflowsByDueDate, $rangeFromNow, 'expected_date', 'total_expected_amt');

        $eloPaymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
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
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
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

        $rollingCashData = collect();
        foreach ($rangeFromNow as $index => $date) {
            $previousBalance = $index === 0 ? $lastBankBalanceTotal : $rollingCashData[$index - 1]['working_capital'];

            $invoicesTotal = $invoiceTotals[$date] ?? 0;
            $receiptsTotal = $receiptTotals[$date] ?? 0;
            $otherInflowsTotal = $otherInflowTotals[$date] ?? 0;
            $paymentRequestsTotal = $paymentRequestTotals[$date] ?? 0;
            $budgetAllocationsTotal = $budgetAllocationTotals[$date] ?? 0;
            $vatReservesTotal = $vatReserveTotals[$date] ?? 0;

            $expectedAvailableCash = $previousBalance + $invoicesTotal + $receiptsTotal + $otherInflowsTotal;
            $expectedDisbursements = $paymentRequestsTotal + $budgetAllocationsTotal;
            $netCashAfterDisbursements = $expectedAvailableCash - $expectedDisbursements;
            $workingCapital = $netCashAfterDisbursements - $vatReservesTotal;

            $rollingCashData->push([
                'date' => $date,
                'previous_balance' => $previousBalance,
                'invoices' => $invoicesTotal,
                'receipts' => $receiptsTotal,
                'other_inflows' => $otherInflowsTotal,
                'expected_available_cash' => $expectedAvailableCash,
                'payment_requests' => $paymentRequestsTotal,
                'budget_allocations' => $budgetAllocationsTotal,
                'expected_disbursements' => $expectedDisbursements,
                'net_cash_after_disbursements' => $netCashAfterDisbursements,
                'vat_reserves' => $vatReservesTotal,
                'working_capital' => $workingCapital,
            ]);
        }


        $rollingForecastRowValues = [
            'invoices' => $invoiceTotals,
            'receipts' => $receiptTotals,
            'other_inflows' => $otherInflowTotals,
            'payment_requests' => $paymentRequestTotals,
            'budget_allocations' => $budgetAllocationTotals,
        ];
        $rowOrderAddition = $this->sort === null || ! isset($rollingForecastRowValues['invoices'][$this->sort])
            ? ['invoices', 'receipts', 'other_inflows']
            : collect(['invoices', 'receipts', 'other_inflows'])
                ->sortBy(fn($key) => (float) ($rollingForecastRowValues[$key][$this->sort] ?? 0), SORT_REGULAR, $this->direction === 'desc')
                ->values()
                ->all();
        $rowOrderSubtraction = $this->sort === null || ! isset($rollingForecastRowValues['payment_requests'][$this->sort])
            ? ['payment_requests', 'budget_allocations']
            : collect(['payment_requests', 'budget_allocations'])
                ->sortBy(fn($key) => (float) ($rollingForecastRowValues[$key][$this->sort] ?? 0), SORT_REGULAR, $this->direction === 'desc')
                ->values()
                ->all();

        return view('exports.reports.rolling-cash.consolidated.rolling-cash-flow-forecast',[
            'titleRange' => $titleRange,
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'bankAccounts' => $bankAccounts,
            'invoiceTotals' => $invoiceTotals,
            'receiptTotals' => $receiptTotals,
            'otherInflowTotals' => $otherInflowTotals,
            'paymentRequestTotals' => $paymentRequestTotals,
            'budgetAllocationTotals' => $budgetAllocationTotals,
            'rowOrderAddition' => $rowOrderAddition,
            'rowOrderSubtraction' => $rowOrderSubtraction,
            'rollingCashData' => $rollingCashData,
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
