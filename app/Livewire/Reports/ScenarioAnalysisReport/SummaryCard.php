<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport;

use App\Models\Banking\BankAccount;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Outflows\PaymentRequest;
use App\Models\Reports\ScenarioReport;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;

class SummaryCard extends Component
{

    public $scenario_id;
    public $date;
    public $period;
    public $pdfView;

    public $categories;

    public function mount($scenario_id, $date, $period, $pdfView = false, $categories = [])
    {
        $this->scenario_id = $scenario_id;
        $this->date = $date;
        $this->period = $period;
        $this->pdfView = $pdfView;
        $this->categories = $categories;
    }

    #[On('render-summary')]
    public function ReRender()
    {
        $this->render();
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

    public function acknowledgementReceiptTotal()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $receiptsQuery = AcknowledgementReceipt::organizationWide()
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

        return $receiptTotals;
    }

    public function invoicesTotal()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $invoicesQuery = Invoice::organizationWide()
            ->with([
                'customer',
                'histories',
                'project',
                'invoiceItems',
                'statusFlags' => function ($query) use ($date) {
                    $query->where('created_at', '<=', $date);
                }
            ])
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
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('due_date');

        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesQuery, $rangeFromNow);
        return $invoiceTotals;
    }

    public function paymentRequestsTotal()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $eloPaymentRequests = PaymentRequest::organizationWide()
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['Approved','Uploaded PDF']);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('req_payment_date');
        $paymentRequestTotals = $this->calculateTotalsByDueDate($eloPaymentRequests, $rangeFromNow, 'req_payment_date', 'total_amt');

        return $paymentRequestTotals;
    }

    public function lastBankBalanceTotal()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'transactions',
                'currency'
            ])
            // ->whereHas('transactions', function($query) {
            // //     $query->where('recon_status', 'reconciled');
            // })
            ->get();
        $balanceSum = 0;
        foreach ($bankAccounts as $account) {
            $balanceSum += $account->getPreviousBalanceAttribute(reset($rangeBefore));
        }

        return $balanceSum;
    }

    public function render()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $scenario = ScenarioReport::with([
                'allocations' => function ($query) use ($rangeFromNow, $allCategoryIds) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where(function ($query) use ($rangeFromNow) {
                        $query->where('approx_date', '<=', end($rangeFromNow));
                    });
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
                'inflows' => function ($query) use ($rangeFromNow, $allCategoryIds) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where(function ($query) use ($rangeFromNow) {
                        $query->where('expected_date', '<=', end($rangeFromNow));
                    });
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->find($this->scenario_id);
        $inflows = $scenario
            ->inflows
            ->filter(fn ($inflow) => $inflow->pivot->included);
        $allocations = $scenario
            ->allocations
            ->filter(fn ($alloc) => $alloc->pivot->included);

        $otherInflowTotals = $this->calculateTotalsByDueDate($inflows, $rangeFromNow, 'expected_date', 'total_expected_amt');
        $budgetAllocationTotals = $this->calculateTotalsByDueDate($allocations, $rangeFromNow, 'approx_date', 'total_amt');
        $invoiceTotals = $this->invoicesTotal();
        $receiptTotals = $this->acknowledgementReceiptTotal();
        $paymentRequestTotals = $this->paymentRequestsTotal();
        $lastBankBalanceTotal = $this->lastBankBalanceTotal();

        $rollingCashData = collect();
        foreach ($rangeFromNow as $index => $date) {
            $previousBalance = $index === 0 ? $lastBankBalanceTotal : $rollingCashData[$index - 1]['working_capital'];
            
            $invoicesTotal = $invoiceTotals[$date] ?? 0;
            $receiptsTotal = $receiptTotals[$date] ?? 0;
            $otherInflowsTotal = $otherInflowTotals[$date] ?? 0;
            $paymentRequestsTotal = $paymentRequestTotals[$date] ?? 0;
            $budgetAllocationsTotal = $budgetAllocationTotals[$date] ?? 0;

            $expectedAvailableCash = $previousBalance + $invoicesTotal + $receiptsTotal + $otherInflowsTotal;
            $expectedDisbursements = $paymentRequestsTotal + $budgetAllocationsTotal;
            $netCashAfterDisbursements = $expectedAvailableCash - $expectedDisbursements;
            $workingCapital = $netCashAfterDisbursements - 0; // minus VAT reserves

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
                'vat_reserves' => 0,
                'working_capital' => $workingCapital,
            ]);
        }

        return view(
            'livewire.reports.scenario-analysis-report.summary-card',
            [
                'rangeFromNow' => $rangeFromNow,
                'rollingCashData' => $rollingCashData,
            ]
        );
    }
}
