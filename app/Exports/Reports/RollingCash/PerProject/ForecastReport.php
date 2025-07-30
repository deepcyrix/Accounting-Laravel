<?php

namespace App\Exports\Reports\RollingCash\PerProject;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class ForecastReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    use Exportable;

    public $organization_id;

    public $reportDate;

    public $period;

    public $projectCode;

    public $categories;

    public function __construct($organization_id, $reportDate, $period, $projectCode, $categories)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->projectCode = $projectCode;
        $this->categories = $categories;
    }

    public function title(): string
    {
        return "Forecast Report";
    }

    public function view() : View
    {

        $project = Project::whereCode($this->projectCode)->first();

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
        foreach ($bankAccounts as $account) {
            $balanceSum += $account->getPreviousBalanceAttribute(reset($rangeBefore));
        }

        $lastBankBalanceTotal = $balanceSum;
        $invoicesQuery = $project->invoices()
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date');

        $invoicesByDueDate = $invoicesQuery;
        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesByDueDate, $rangeFromNow);

        $otherInflowsQuery = $project->otherInflows()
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

        $eloPaymentRequests = $project->paymentRequests()
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('req_payment_date', '<=', end($rangeFromNow))
            // ->whereHas('statusFlags', function ($query) {
            //     $query->whereIn('name', ['Approved','Uploaded PDF']);
            // })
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
        $paymentRequestTotals = $this->calculateTotalsByDueDate($paymentRequestsByDueDate, $rangeFromNow, 'req_payment_date', 'total_amt');

        $budgetQuery = $project->budgetAllocations()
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
                $query_status->where('name', 'Processed');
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
            $otherInflowsTotal = $otherInflowTotals[$date] ?? 0;
            $paymentRequestsTotal = $paymentRequestTotals[$date] ?? 0;
            $budgetAllocationsTotal = $budgetAllocationTotals[$date] ?? 0;
            $vatReservesTotal = $vatReserveTotals[$date] ?? 0;

            $expectedAvailableCash = $previousBalance + $invoicesTotal + $otherInflowsTotal;
            $expectedDisbursements = $paymentRequestsTotal + $budgetAllocationsTotal;
            $netCashAfterDisbursements = $expectedAvailableCash - $expectedDisbursements;
            $workingCapital = $netCashAfterDisbursements - $vatReservesTotal;

            $rollingCashData->push([
                'date' => $date,
                'previous_balance' => $previousBalance,
                'invoices' => $invoicesTotal,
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
        return view('exports.reports.rolling-cash.per-project.forecast-report', [
            'titleRange' => $titleRange,
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'bankAccounts' => $bankAccounts,
            'invoiceTotals' => $invoiceTotals,
            'otherInflowTotals' => $otherInflowTotals,
            'paymentRequestTotals' => $paymentRequestTotals,
            'budgetAllocationTotals' => $budgetAllocationTotals,
            'rollingCashData' => $rollingCashData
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
