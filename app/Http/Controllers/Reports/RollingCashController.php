<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\RollingCash\AllProjects\ProjectsReport;
use App\Exports\Reports\RollingCash\ByCategory\CategorySheets;
use App\Exports\Reports\RollingCash\Consolidated\ConsolidatedReport;
use App\Exports\Reports\RollingCash\PerProject\PerProjectReport;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\RollingCashflowForecastRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessPDFExport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use App\Models\Reports\CustomReport;
use App\Policies\RollingCashPolicy;
use App\Services\Reports\RollingForecast\AllProjectsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RollingCashController extends Controller
{
    public function prepareConsolidatedData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        // report parameters
        $type = 'conso'; // default rolling cash report tab
        $period = strtolower($request->period ?? 'daily');
        $reportDate = request()->report_date ?
            date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        $request->merge([
            'type' => $type,
            'reportDate' => $reportDate,
            // 'period' => $period
        ]);

        $titleRange = getTitleRangeRolling($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $bankAccounts = BankAccount::organizationWide()
            ->with('transactions')
            // ->whereHas('transactions', function($query) {
            // //     $query->where('recon_status', 'reconciled');
            // })
            ->get();
        $balanceSum = 0;
        if (request()->perspective !== 'inflows_and_outflows_perspective') {
            foreach ($bankAccounts as $account) {
                $balanceSum += $account->getPreviousBalanceAttribute(reset($rangeBefore));
            }
        }

        $lastBankBalanceTotal = $balanceSum;

        $invoicesQuery = Invoice::organizationWide()
            ->with([
                'customer',
                'histories',
                'project',
                'invoiceItems',
                'statusFlags' => function ($query) use ($reportDate) {
                    $query->where('created_at', '<=', $reportDate);
                },
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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

        $receiptsQuery = AcknowledgementReceipt::organizationWide()
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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

        $otherInflowsQuery = OtherInflow::organizationWide()
            ->with([
                'customer',
                'project',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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

        $eloPaymentRequests = PaymentRequest::organizationWide()
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved', 'Uploaded PDF'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('req_payment_date');

        $paymentRequestsByDueDate = $eloPaymentRequests;
        $paymentRequestTotals = $this->calculateTotalsByDueDate($eloPaymentRequests, $rangeFromNow, 'req_payment_date', 'total_amt');

        $budgetQuery = BudgetAllocation::organizationWide()
            ->with([
                'project',
                'payee',
                'allocationItems',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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

        // $vatReserves = BankTransaction::organizationWide()
        //     ->where('vat_output', '>', 0)
        //     ->where(function ($query) use ($rangeFromNow) {
        //         $query->where('date', '<=', end($rangeFromNow));
        //     })
        //     ->orderBy('date');
        // $vatReservesByDueDate = $vatReserves;
        // $vatReserveTotals = $this->calculateTotalsByDueDate($vatReservesByDueDate, $rangeFromNow, 'date', 'vat_output');

        $rollingCashData = collect();
        foreach ($rangeFromNow as $index => $date) {
            $previousBalance = $index === 0 ? $lastBankBalanceTotal : $rollingCashData[$index - 1]['working_capital'];

            $invoicesTotal = $invoiceTotals[$date] ?? 0;
            $receiptsTotal = $receiptTotals[$date] ?? 0;
            $otherInflowsTotal = $otherInflowTotals[$date] ?? 0;
            $paymentRequestsTotal = $paymentRequestTotals[$date] ?? 0;
            $budgetAllocationsTotal = $budgetAllocationTotals[$date] ?? 0;
            // $vatReservesTotal = $vatReserveTotals[$date] ?? 0;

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

        $bankAccounts = $this->sortRollingBankAccounts(
            $bankAccounts,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );

        $rollingForecastRowValues = [
            'invoices' => $invoiceTotals,
            'receipts' => $receiptTotals,
            'other_inflows' => $otherInflowTotals,
            'payment_requests' => $paymentRequestTotals,
            'budget_allocations' => $budgetAllocationTotals,
        ];
        $rowOrderAddition = $this->sortRollingForecastRows(
            ['invoices', 'receipts', 'other_inflows'],
            $rollingForecastRowValues,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );
        $rowOrderSubtraction = $this->sortRollingForecastRows(
            ['payment_requests', 'budget_allocations'],
            $rollingForecastRowValues,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );

        return compact(
            'breadcrumbs',
            'type',
            'period',
            'reportDate',
            'rangeBefore',
            'rangeFromNow',
            'title',
            'organization',
            // 'bankBalances',
            'invoiceTotals',
            'receiptTotals',
            'otherInflowTotals',
            'paymentRequestTotals',
            'budgetAllocationTotals',
            'rollingCashData',
            'bankAccounts',
            'rowOrderAddition',
            'rowOrderSubtraction'
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareConsolidatedData($request);

        return view('reports.rolling-cash.index', $data);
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

    public function sortRollingBankAccounts($bankAccounts, $sort, $direction)
    {
        $descending = $direction === 'desc';

        if ($sort === 'purpose') {
            return $bankAccounts
                ->sort(function ($a, $b) use ($descending) {
                    $comparison = CollectionHelper::compareValues(
                        strtolower($a->description ?? ''),
                        strtolower($b->description ?? '')
                    );

                    return $descending ? -$comparison : $comparison;
                })
                ->values();
        }

        if ($sort === 'bank_account') {
            return $bankAccounts
                ->sort(function ($a, $b) use ($descending) {
                    $comparison = CollectionHelper::compareValues(
                        strtolower($a->bank_filter ?? ''),
                        strtolower($b->bank_filter ?? '')
                    );

                    return $descending ? -$comparison : $comparison;
                })
                ->values();
        }

        if ($sort && strtotime($sort) !== false) {
            return $bankAccounts
                ->sort(function ($a, $b) use ($sort, $descending) {
                    $comparison = CollectionHelper::compareValues(
                        (float) $a->getPreviousBalanceAttribute($sort),
                        (float) $b->getPreviousBalanceAttribute($sort)
                    );

                    return $descending ? -$comparison : $comparison;
                })
                ->values();
        }

        return $bankAccounts;
    }

    public function sortRollingForecastRows(array $keys, array $rowValues, $sort, $direction)
    {
        if (! $sort || ! isset($rowValues[$keys[0]][$sort])) {
            return $keys;
        }

        $descending = $direction === 'desc';

        return collect($keys)
            ->sort(function ($keyA, $keyB) use ($rowValues, $sort, $descending) {
                $valueA = $rowValues[$keyA][$sort] ?? 0;
                $valueB = $rowValues[$keyB][$sort] ?? 0;
                $comparison = CollectionHelper::compareValues($valueA, $valueB);

                return $descending ? -$comparison : $comparison;
            })
            ->values()
            ->all();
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
            $actual_collected = $filteredQuery->get()->flatMap(function ($invoice) {
                return $invoice->histories->pluck('pivot.amount');
            })->sum();
            $ewt = $filteredQuery->sum('ewt');
            $totals[$dueDate] = $filteredQuery->sum('total') - ($actual_collected + $ewt);
            $date = $dueDate;
        }

        return $totals;
    }

    public function prepareProjectsData(Request $request, $isPaginated = true)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        $type = 'projects';
        $request->merge(['type' => $type]);
        $dateView = $request->date_view ?? '1';
        if ($request->date_view == '2' && $request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }
        if ($request->report_date) {
            $request->merge([
                'end_date' => $request->report_date,
            ]);
        }

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $search = request()->get('search', '');

        $projects = Project::organizationWide()
            ->with([
                'invoices',
                'acknowledgementReceipts',
                'otherInflows',
                'paymentRequests',
                'budgetAllocations',
                'invoices.bankTransactions',
                'invoices.histories',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ])
            ->search($search)
            // ACTUAL SUM
            ->withSum(['invoices as total_invoice_actuals' => function ($query) use ($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('invoices.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', Invoice::class);
                });
                $query->whereHas('bankTransactions', function ($query) use ($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            ->withSum(['otherInflows as total_other_inflow_actuals' => function ($query) use ($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('other_inflows.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', OtherInflow::class);
                });
                $query->whereHas('bankTransactions', function ($query) use ($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            ->withSum(['paymentRequests as total_payment_request_actuals' => function ($query) use ($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('payment_requests.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', PaymentRequest::class);
                });
                $query->whereHas('bankTransactions', function ($query) use ($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Closed'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                });
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
                // $query->whereBetween('request_date', [$startDate, $endDate]);
            }], 'transactables.allocated_amount')
            ->withSum(['budgetAllocations as total_budget_allocation_actuals' => function ($query) use ($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('budget_allocations.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', BudgetAllocation::class);
                });
                $query->whereHas('bankTransactions', function ($query) use ($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            // FORECAST SUM
            // Invoice Start
            ->withSum(['invoices as total_amount_invoice_forecast' => fn ($q) => $this->invoiceForecastQuery($q, 'total', $dateRanges, $allCategoryIds)], 'invoices.total')
            ->withSum(['invoices as total_ewt_invoice_forecast' => fn ($q) => $this->invoiceForecastQuery($q, 'ewt', $dateRanges, $allCategoryIds)], 'invoices.ewt')
            ->withSum(['invoices as total_paid_invoice_forecast' => fn ($q) => $this->invoiceForecastQuery($q, 'amount', $dateRanges, $allCategoryIds)], 'collection_history_invoice.amount')
            // Invoice End
            ->withSum(['otherInflows as total_other_inflow_forecast' => function ($query) use ($endDate, $allCategoryIds) {
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                });
                $query->where('expected_date', '<=', $endDate);
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'other_inflows.total_expected_amt')
            ->withSum(['paymentRequests as total_payment_request_forecast' => function ($query) use ($startDate, $endDate, $allCategoryIds) {
                $query->doesntHave('bankTransactions');
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Uploaded PDF', 'Approved']) // include Closed status for Scenario 1
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                });
                $query->whereBetween('request_date', [$startDate, $endDate]);
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'payment_requests.total_amt')
            ->withSum(['budgetAllocations as total_budget_allocation_forecast' => function ($query) use ($endDate, $allCategoryIds) {
                $query->doesntHave('bankTransactions');
                $query->where('approx_date', '<=', $endDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                });
                $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'budget_allocations.total_amt')
            ->get()
            // Invoice Mapping Outstanding Balance
            ->map(function ($project) {
                $outstanding_balance = $project->total_amount_invoice_forecast - ($project->total_paid_invoice_forecast + $project->total_ewt_invoice_forecast);
                $project->total_invoice_forecast = $outstanding_balance;
                $project->actual_cash_inflows = $project->total_invoice_actuals + $project->total_other_inflow_actuals;
                $project->actual_disbursements = $project->total_budget_allocation_actuals + $project->total_payment_request_actuals;
                $project->net_flow = $project->actual_cash_inflows - $project->actual_disbursements;
                $project->expected_inflows = $project->total_invoice_forecast + $project->total_other_inflow_forecast;
                $project->expected_outflows = $project->total_budget_allocation_forecast + $project->total_payment_request_forecast;
                $project->cash_flow_forecast = ($project->net_flow + $project->expected_inflows) - $project->expected_outflows;

                return $project;
            });

        $allProjectsService = new AllProjectsService;
        $sort = $request->get('sort');
        $direction = $request->get('direction', 'desc');
        $allProjects = $allProjectsService->sortAndPaginate($projects, false, $sort, $direction);
        $projects = $allProjectsService->sortAndPaginate($projects, $isPaginated, $sort, $direction);

        // Footer Totals Here
        $grand_total_invoice_actuals = $allProjects->sum('total_invoice_actuals');
        $grand_total_other_inflow_actuals = $allProjects->sum('total_other_inflow_actuals');
        $grand_actual_cash_inflows = $allProjects->sum('actual_cash_inflows');
        $grand_total_payment_request_actuals = $allProjects->sum('actual_disbursements');
        $grand_net_flow = $allProjects->sum('net_flow');
        $grand_expected_inflows = $allProjects->sum('expected_inflows');
        $grand_expected_outflows = $allProjects->sum('expected_outflows');
        $grand_cash_flow_forecast = $allProjects->sum('cash_flow_forecast');

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'endDate',
            'projects',
            'grand_total_invoice_actuals',
            'grand_total_other_inflow_actuals',
            'grand_actual_cash_inflows',
            'grand_total_payment_request_actuals',
            'grand_net_flow',
            'grand_expected_inflows',
            'grand_expected_outflows',
            'grand_cash_flow_forecast',
        );
    }

    /**
     * Reusable query for invoice forecast calculations.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $column
     * @return void
     */
    protected function invoiceForecastQuery($query, $column, $dateRanges, $allCategoryIds)
    {
        // $dateRanges = $this->dateRanges; // Assuming you have $dateRanges available

        $query->doesntHave('bankTransactions')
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
                $query->where(function ($query) {
                    $query->whereHas('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected');
                    })
                        ->whereNotNull('invoices.tax_code_id');
                })
                    ->orWhereDoesntHave('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected');
                    });
            })
            ->where('due_date', '<=', end($dateRanges));

        $query->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
            $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                $q->whereIn('categories.id', $allCategoryIds);
            });
        });

        // If summing the `amount`, join the collection history
        if ($column === 'amount') {
            $query->join('collection_history_invoice', 'invoices.id', '=', 'collection_history_invoice.invoice_id');
        }
    }

    public function projects(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareProjectsData($request, true);

        return view('reports.rolling-cash.index', $data);
    }

    /**
     *  CATEGORY METHODS START
     */
    public function prepareByCategoryData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $type = 'by-category';
        $request->merge(['type' => $type]);

        $reportDate = request()->report_date ? Carbon::parse(request()->report_date)->format('Y-m-d') : date('Y-m-d');

        $categories = Category::organizationWide()
            ->get();

        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'rolling-cashflow-forecast')
            ->orderBy('created_at')
            ->get();

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'reportDate',
            'categories',
            'custom_reports'
        );
    }

    public function byCategory(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareByCategoryData($request);

        return view('reports.rolling-cash.index', $data);
    }

    public function store(RollingCashflowForecastRequest $request)
    {
        DB::beginTransaction();

        $organization = auser()->organization;
        $reports = CustomReport::organizationWide()
            ->where('slug', 'rolling-cashflow-forecast')
            ->get();

        // Temporary max scenario can create
        if ($reports->count() == 5) {
            return redirect()
                ->route('portal.rolling-cashflow.by-category')
                ->withWarning('Maximum Reports has been reached.');
        }

        try {

            $custom_report = new CustomReport;
            $custom_report->organization_id = $organization->id;
            $custom_report->name = 'Rolling Cashflow Forecast';
            $custom_report->slug = 'rolling-cashflow-forecast';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
                ['key' => 'categories'],
                [
                    'organization_id' => $organization->id,
                    'value' => json_encode($request->categories),
                    'value_type' => 'json',
                ]
            );

            DB::commit();

            return redirect()
                ->route('portal.rolling-cashflow.by-category')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Creating Rolling Cashflow Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.rolling-cashflow.by-category')
                ->withDanger(
                    'Report could not be saved. No changes were made.
                Please contact your system administrator if the issue continues.'
                );
        }
    }

    public function edit($cipher)
    {
        $id = decrypt($cipher);
        $report = CustomReport::organizationWide()
            ->where('id', $id)
            ->with('configurations')
            ->firstOrFail();

        return response()->json([
            'report' => $report,
        ]);
    }

    public function update(RollingCashflowForecastRequest $request, $cipher)
    {
        DB::beginTransaction();

        $organization = auser()->organization;

        try {

            $id = decrypt($cipher);
            $custom_report = CustomReport::findOrFail($id);
            $custom_report->organization_id = $organization->id;
            $custom_report->name = 'Rolling Cashflow Forecast';
            $custom_report->slug = 'rolling-cashflow-forecast';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
                ['key' => 'categories'],
                [
                    'organization_id' => $organization->id,
                    'value' => json_encode($request->categories),
                    'value_type' => 'json',
                ]
            );

            DB::commit();

            return redirect()
                ->route('portal.rolling-cashflow.by-category')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Updating Rolling Cashflow Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.rolling-cashflow.by-category')
                ->withDanger(
                    'Report could not be updated. No changes were made.
                Please contact your system administrator if the issue continues.'
                );
        }
    }

    public function destroy($cipher)
    {
        $id = decrypt($cipher);
        $report = CustomReport::organizationWide()
            ->where('id', $id)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $report->delete();
        // tracelog($allocation, 'deleted');

        return redirect()
            ->route('portal.rolling-cashflow.by-category')
            ->withSuccess('Scenario entry deleted!');
    }

    /**
     *  CATEGORY METHODS END
     */
    public function prepareDetailedData(Request $request, $isPaginated = true)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        session()->forget('projectCode');
        session()->forget('period');
        session()->forget('reportDate');

        $projects = Project::organizationWide()->get();
        $project_code = $request->project !== null ? $request->project : '';
        $requestProject = Project::when($project_code, function ($query, $project_code) {
            $query->whereCode($project_code);
        })
            ->first();
        $project = $requestProject ?? ($projects->isNotEmpty() ? $projects->first() : null);
        if (! $project) {
            // Handle the case where there are no projects and no request project
            return redirect()->route('portal.projects.index')
                ->withDanger('No projects found.');
        }
        session()->put('projectCode', $project->code);

        $type = 'detailed';
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'daily';
        session()->put('period', $period);
        $reportDate = request()->report_date ? date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $bankStatus = $request->bank_options ? ($request->bank_options == 'onlyConfirmed' ? 'confirmed' : 'unconfirmed') : 'unconfirmed';

        $titleRange = getTitleRangeRolling($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $bankAccounts = BankAccount::organizationWide()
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
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->orderBy('due_date');

        $invoicesByDueDate = $invoicesQuery;
        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesByDueDate, $rangeFromNow);

        $otherInflowsQuery = $project->otherInflows()
            ->with([
                'customer',
                'project',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('req_payment_date', '<=', end($rangeFromNow))
            // ->whereHas('statusFlags', function ($query) {
            //     $query->whereIn('name', ['Approved','Uploaded PDF']);
            // })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved', 'Uploaded PDF'])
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
                'allocationItems',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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

        // $vatReserves = BankTransaction::organizationWide()
        //     ->where('vat_output', '>', 0)
        //     ->where(function ($query) use ($rangeFromNow) {
        //         $query->where('date', '<=', end($rangeFromNow));
        //     })
        //     ->orderBy('date');
        // $vatReservesByDueDate = $vatReserves;
        // $vatReserveTotals = $this->calculateTotalsByDueDate($vatReservesByDueDate, $rangeFromNow, 'date', 'vat_output');

        $rollingCashData = collect();
        foreach ($rangeFromNow as $index => $date) {
            $previousBalance = $index === 0 ? $lastBankBalanceTotal : $rollingCashData[$index - 1]['working_capital'];

            $invoicesTotal = $invoiceTotals[$date] ?? 0;
            $otherInflowsTotal = $otherInflowTotals[$date] ?? 0;
            $paymentRequestsTotal = $paymentRequestTotals[$date] ?? 0;
            $budgetAllocationsTotal = $budgetAllocationTotals[$date] ?? 0;
            // $vatReservesTotal = $vatReserveTotals[$date] ?? 0;

            $expectedAvailableCash = $previousBalance + $invoicesTotal + $otherInflowsTotal;
            $expectedDisbursements = $paymentRequestsTotal + $budgetAllocationsTotal;
            $netCashAfterDisbursements = $expectedAvailableCash - $expectedDisbursements;
            $workingCapital = $netCashAfterDisbursements - 0;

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
                'vat_reserves' => 0,
                'working_capital' => $workingCapital,
            ]);
        }

        return compact(
            'breadcrumbs',
            'type',
            'period',
            'reportDate',
            'rangeBefore',
            'rangeFromNow',
            'title',
            'organization',
            // 'bankBalances',
            'invoiceTotals',
            'otherInflowTotals',
            'paymentRequestTotals',
            'budgetAllocationTotals',
            'rollingCashData',
            'bankAccounts',
            'projects',
            'project'
        );
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareDetailedData($request, true);
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }

        return view('reports.rolling-cash.index', $data);
    }

    // app/Http/Controllers/Reports/RollingCashController.php
    public function exportForecastExport(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        // Session Parameters
        $reportDate = request()->get('reportDate');
        $period = request()->get('period');
        $type = $request->get('type', 'conso');
        $categories = request()->get('categories');

        // Session Parameter for All Projects
        $startDate = request()->get('start_date');
        $endDate = request()->get('end_date');
        $search = request()->get('search', '');

        // Session Parameter for Per Project
        $projectCode = session()->get('projectCode');

        switch ($type) {
            case 'conso':
                $exportClass = new ConsolidatedReport($organization->id, $reportDate, $period, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'),
                    request()->get('sched_invoice_sort'),
                    request()->get('sched_invoice_direction', 'asc'),
                    request()->get('sched_ar_sort'),
                    request()->get('sched_ar_direction', 'asc'),
                    request()->get('sched_other_sort'),
                    request()->get('sched_other_direction', 'asc'),
                    request()->get('sched_pr_sort'),
                    request()->get('sched_pr_direction', 'asc'),
                    request()->get('sched_ba_sort'),
                    request()->get('sched_ba_direction', 'asc'),
                );
                $returnRoute = 'portal.rolling-cashflow.forecast';
                break;
            case 'projects':
                $exportClass = new ProjectsReport($organization->id, $startDate, $endDate, $search, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'desc'));
                $returnRoute = 'portal.rolling-cashflow.projects';
                break;
            case 'detailed':
                $exportClass = new PerProjectReport($organization->id, $reportDate, $period, $projectCode, $categories);
                $returnRoute = 'portal.rolling-cashflow.detailed';
                break;
            case 'by-category':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $exportClass = new CategorySheets(
                    $organization->id,
                    $custom_report,
                    $reportDate,
                    $has_breakdowns,
                );

                $returnRoute = 'portal.rolling-cashflow.by-category';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $reportDate, $period, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'),
                    request()->get('sched_invoice_sort'),
                    request()->get('sched_invoice_direction', 'asc'),
                    request()->get('sched_ar_sort'),
                    request()->get('sched_ar_direction', 'asc'),
                    request()->get('sched_other_sort'),
                    request()->get('sched_other_direction', 'asc'),
                    request()->get('sched_pr_sort'),
                    request()->get('sched_pr_direction', 'asc'),
                    request()->get('sched_ba_sort'),
                    request()->get('sched_ba_direction', 'asc'),
                );
                $returnRoute = 'portal.rolling-cashflow.forecast';
        }

        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function preparePdf($type = 'conso')
    {
        switch ($type) {
            case 'conso':
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = 'reports.rolling-cash.conso.document';
                $filename = "{$data['organization']->name} Consolidated Rolling Cashflow Forecast";
                $reportTitle = 'Rolling Cashflow Forecast (Consolidated)';
                $orientation = 'portrait';
                $period = ucfirst($data['period']);
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        'date' => "As of {$date}",
                        'period' => "({$period})",
                    ],
                ]);
                break;
            case 'projects':
                $data = $this->prepareProjectsData(request(), false);
                $documentView = 'reports.rolling-cash.all-projects.document';
                $filename = "{$data['organization']->name} All Projects Rolling Cashflow Forecast";
                $orientation = 'landscape';

                $reportTitle = 'Rolling Cashflow Forecast (All Projects)';
                $date = date('M d Y', strtotime($data['endDate']));
                request()->merge([
                    'extra_details' => [
                        'date' => "As of {$date}",
                    ],
                ]);
                break;
            case 'detailed':
                $data = $this->prepareDetailedData(request(), false);
                $documentView = 'reports.rolling-cash.per-project.document';
                $filename = "{$data['project']->name} Project Rolling Cashflow Forecast";
                $orientation = 'portrait';

                $reportTitle = "Rolling Cashflow Forecast ({$data['project']->name})";
                $period = ucfirst($data['period']);
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        'date' => "As of {$date}",
                        'period' => "({$period})",
                    ],
                ]);
                break;

            case 'by-category':
                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $data = $this->prepareByCategoryData(request(), false);
                $documentView = 'reports.rolling-cash.by-category.document';
                $reportTitle = "Rolling Cashflow Forecast ({$custom_report->label_name})";
                $filename = "{$data['organization']->name} Rolling Cashflow Forecast ({$custom_report->label_name})";

                $orientation = 'landscape';
                request()->merge([
                    'report_id' => $custom_report->id,
                ]);

                break;
            default:
                $data = $this->prepareConsolidatedData(request());
                $documentView = 'reports.rolling-cash.document-conso';
                $filename = "{$data['organization']->name} Consolidated Rolling Cashflow Forecast";
                $reportTitle = 'Rolling Cashflow Forecast (Consolidated)';
                $orientation = 'portrait';
                $period = ucfirst($data['period']);
                $date = date('M d Y', strtotime($data['reportDate']));
                request()->merge([
                    'extra_details' => [
                        'date' => "As of {$date}",
                        'period' => "({$period})",
                    ],
                ]);
                break;
        }

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', $orientation);

        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 10,
            'margin-left' => 8,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename,
        ];
    }

    public function exportPdfForecast(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $user = auser();
        $organization = auser()->organization;

        // Store all request data to reconstruct later
        $requestData = $request->except(['_token', 'file_name']);
        $type = $request->get('type', 'conso');

        $env = env('APP_ENV');

        // Dispatch PDF export job with controller class and method
        ProcessPDFExport::dispatch(
            'App\Http\Controllers\Reports\RollingCashController', // controller class
            'preparePdf', // controller method
            $requestData,
            $request->file_name,
            $user,
            $organization->id,
            [$type], // additional parameters for preparePdf method
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        // Determine return route based on type
        switch ($type) {
            case 'conso':
                $returnRoute = 'portal.rolling-cashflow.forecast';
                break;
            case 'projects':
                $returnRoute = 'portal.rolling-cashflow.projects';
                break;
            case 'detailed':
                $returnRoute = 'portal.rolling-cashflow.detailed';
                break;
            case 'by-category':
                $returnRoute = 'portal.rolling-cashflow.by-category';
                break;
            default:
                $returnRoute = 'portal.rolling-cashflow.forecast';
        }

        return redirect()
            ->route($returnRoute, array_merge(request()->except('_token', 'file_name')))
            ->withInfo('Your PDF Export has begun and will be processed in the background. You will receive a notification when it\'s ready.');
    }

    // Update the generatePdf method to handle both direct and background exports
    public function generatePdf(Request $request)
    {
        // Check if this is a background export request
        if ($request->has('background_export')) {
            return $this->exportPdfForecast($request);
        }

        // Original direct PDF generation for preview/download
        $data = $this->preparePdf($request->type);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$data['filename'].'.pdf"',
        ]);
    }
}
