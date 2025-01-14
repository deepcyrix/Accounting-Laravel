<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\RollingCash\AllProjects\ProjectsReport;
use App\Exports\Reports\RollingCash\Consolidated\ConsolidatedReport;
use App\Exports\Reports\RollingCash\PerProject\PerProjectReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use App\Policies\RollingCashPolicy;
use App\Services\Reports\RollingForecast\AllProjectsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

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

        session()->forget('reportDate');
        session()->forget('period');
        session()->forget('type');
        // report parameters
        $type = 'conso'; //default rolling cash report tab
        session()->put('type', $type);
        $period = strtolower($request->period ?? 'daily');
        session()->put('period', $period);
        $reportDate = request()->report_date ?
            date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);

        $titleRange = $this->getTitleRange($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $pivotDate = $reportDate;

        $bankAccounts = BankAccount::organizationWide()
            ->with('transactions')
            ->whereHas('transactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();
        $balanceSum = 0;
        if(request()->perspective !== 'inflows_and_outflows_perspective'){
            foreach ($bankAccounts as $account) {
                $balanceSum += $account->getPreviousBalanceAttribute($reportDate);
            }
        }

        $lastBankBalanceTotal = $balanceSum;
        $queryInvoices = Invoice::organizationWide()
            ->with([
                'customer',
                'project',
                'invoiceItems' => function ($query) {
                    $query->limit(1);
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
            ->orderBy('due_date')
            // ->paginate(50, ['*'], 'invoices')
            ;

        $invoices = $isPaginated
            ? $queryInvoices->paginate(50)->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryInvoices->get();

        $invoicesQuery = Invoice::organizationWide()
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

        $queryOtherInflows = OtherInflow::organizationWide()
            ->with([
                'customer',
                'project',
                'items'
            ])
            ->where('status', 'active')
            ->where('expected_date', '<=', end($rangeFromNow))
            ->orderBy('expected_date')
            ;

        $otherInflows = $isPaginated
            ? $queryOtherInflows->paginate(50, ['*'], 'otherInflows')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryOtherInflows->get();

        $otherInflowsQuery = OtherInflow::organizationWide()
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

        // $paymentRequests = collect();
        $queryPaymentRequests = PaymentRequest::organizationWide()
            ->with([
                'project',
                'payee'
            ])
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
            ->orderBy('req_payment_date')
            ;

        $paymentRequests = $isPaginated
            ? $queryPaymentRequests->paginate(50, ['*'], 'paymentRequests')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryPaymentRequests->get();

        $eloPaymentRequests = PaymentRequest::organizationWide()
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

        $queryBudgetAllocations = BudgetAllocation::organizationWide()
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
            ->whereIn('status', ['active'])
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('approx_date', '<=', end($rangeFromNow));
            })
            ->orderBy('approx_date')
            ;

        $budgetAllocations = $isPaginated
            ? $queryBudgetAllocations->paginate(50, ['*'], 'budgetAllocations')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryBudgetAllocations->get();

        $budgetQuery = BudgetAllocation::organizationWide()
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

        $vatReserves = BankTransaction::organizationWide()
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

        return compact(
            'breadcrumbs',
            'type',
            'period',
            'rangeBefore',
            'rangeFromNow',
            'title',
            'organization',
            // 'bankBalances',
            'invoices',
            'invoiceTotals',
            'invoicesQuery',
            'otherInflows',
            'otherInflowsQuery',
            'otherInflowTotals',
            'paymentRequests',
            'paymentRequestTotals',
            'eloPaymentRequests',
            'budgetAllocations',
            'budgetQuery',
            'budgetAllocationTotals',
            'rollingCash1',
            'rollingCash2',
            'rollingCash3',
            'rollingCash4',
            'rollingCash5',
            'bankAccounts'
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareConsolidatedData($request);

        return view('reports.rolling-cash.index', $data);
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

    public function prepareProjectsData(Request $request, $isPaginated = true)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        session()->forget('startDate');
        session()->forget('endDate');
        session()->forget('dateRanges');
        session()->forget('type');

        $type = 'projects';
        session()->put('type', $type);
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
        if($request->report_date) {
            $request->merge([
                'end_date' => $request->report_date
            ]);
        }

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);
        session()->put('startDate', $startDate);
        session()->put('endDate', $endDate);
        session()->put('dateRanges', $dateRanges);

        $projects = Project::organizationWide()
            ->with([
                'invoices',
                'otherInflows',
                'paymentRequests',
                'budgetAllocations',
                'invoices.bankTransactions',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ])
            // ->get()
            ;

        $allProjectsService = new AllProjectsService();
        $projects = $allProjectsService->sortAndPaginate($projects, false);

        $actual_invoice_collection = [];
        $actual_other_inflow = [];
        $expectedInflows = [];
        $expectedOutflows = [];
        $totalCash = [];

        foreach ($projects as $project) {
            $invoices = $project->invoices()
                ->with(['histories', 'bankTransactions'])
                ->whereHas('bankTransactions', function ($query) use($dateRanges) {
                    $query->where('recon_status', 'reconciled');
                })
                ->get();

            $otherInflows = $project->otherInflows()
                ->with('bankTransactions')
                ->whereHas('bankTransactions', function ($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->whereNotNull('received_date')
                ->whereIn('received_date', $dateRanges)
                ->get();

            $forecastInvoices = $project->invoices()
                ->doesntHave('bankTransactions')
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
                ->where('due_date', '<=', end($dateRanges))
                ->get();

            $forecastOtherInflows = $project->otherInflows()
                ->where('status', 'active') // Scenario 2 based on document
                // ->doesntHave('bankTransactions') // Scenario 1 based on Bank Recon (all status)
                ->where('expected_date', '<=', $endDate)
                ->get();

            $forecastBudgetAllocations = $project->budgetAllocations()
                ->doesntHave('bankTransactions')
                ->where('approx_date', '<=', $endDate)
                ->whereIn('status', ['active'])
                ->get();

            //use voucher date
            $paymentRequests = $project->paymentRequests()
                // ->whereIn('req_payment_date', $dateRanges)
                ->with('bankTransactions')
                ->whereHas('bankTransactions', function($query){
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
                ->whereBetween('request_date', [$startDate, $endDate])
                ->get();


            $forecastPaymentRequests = $project->paymentRequests()
                // ->where('req_payment_date', '<=', $endDate)
                // ->whereIn('req_payment_date', $dateRanges)
                ->doesntHave('bankTransactions')
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Uploaded PDF', 'Approved']) // include Closed status for Scenario 1
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                })
                ->whereBetween('request_date', [$startDate, $endDate])
                ->get();


            // Actuals
            $actual_invoice_collection[$project->id] = $project->invoices->flatMap(function ($invoice){
                return $invoice
                    ->bankTransactions
                    // ->whereBetween('date', [$startDate, $endDate])
                    ->pluck('pivot.allocated_amount');
            })->sum();
            // Scenario 1 based on bank recon
            $actual_collected = $invoices->flatMap(function ($invoice){
                return $invoice
                    ->bankTransactions
                    ->pluck('pivot.allocated_amount');
            })->sum();
            // Scenario 2 based on document
            $actual_collected_histories = $forecastInvoices->flatMap(function ($invoice){
                return $invoice
                    ->histories
                    ->pluck('pivot.amount');
            })->sum();
            $cwt = $forecastInvoices->sum('ewt');

            $outstanding_balance = $forecastInvoices->sum('total') - ($actual_collected_histories + $cwt);

            $actual_other_inflow[$project->id] = $otherInflows->flatMap(function ($inflow) {
                    return $inflow
                        ->bankTransactions
                        ->pluck('pivot.allocated_amount');
                })
                ->sum();
            $actual_cash_inflow[$project->id] = $actual_invoice_collection[$project->id] + $actual_other_inflow[$project->id];
            $disbursements[$project->id] = $paymentRequests->flatMap(function ($paymentRequest){
                    return $paymentRequest
                        ->bankTransactions
                        ->pluck('pivot.allocated_amount');
                })
                ->sum();

            // Net
            $net[$project->id] = $actual_cash_inflow[$project->id] - $disbursements[$project->id];

            // Expected computations
            $expectedInflows[$project->id] =
                // ($forecastOtherInflows->sum('total_expected_amt') - $actual_other_inflow[$project->id]) // Scenario 1 based on Bank recon
                $forecastOtherInflows->sum('total_expected_amt') // Scenario 2 based on document
                + $outstanding_balance
                ;
            $expectedOutflows[$project->id] = $forecastBudgetAllocations->sum('total_amt')
                + $forecastPaymentRequests->sum('total_amt')
                ;
            $cash_flow_forecast[$project->id] = ($net[$project->id] + $expectedInflows[$project->id]) - $expectedOutflows[$project->id];
        }

        $sumActualInvoiceCollection = array_sum($actual_invoice_collection);
        $sumOtherInflow = array_sum($actual_other_inflow);
        $sumExpectedInflows = array_sum($expectedInflows);
        $sumExpectedOutflows = array_sum($expectedOutflows);
        $sumCash = array_sum($actual_cash_inflow);
        $sumDisbursement = array_sum($disbursements);
        $sumNet = array_sum($net);
        $sum_cash_flow_forecast = array_sum($cash_flow_forecast);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'endDate',
            'projects',
            'actual_invoice_collection',
            'actual_other_inflow',
            'expectedInflows',
            'expectedOutflows',
            'cash_flow_forecast',
            'actual_cash_inflow',
            'disbursements',
            'net',
            'sumActualInvoiceCollection',
            'sumOtherInflow',
            'sumExpectedInflows',
            'sumExpectedOutflows',
            'sumCash',
            'sumDisbursement',
            'sumNet',
            'sum_cash_flow_forecast'
        );
    }
    public function projects(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareProjectsData($request, false);

        return view('reports.rolling-cash.index', $data);
    }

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
        session()->forget('type');

        $projects = Project::organizationWide()->get();
        $requestProject = Project::whereCode($request->project)->first();
        $project = $requestProject ?? $projects[0];
        session()->put('projectCode', $project->code);

        $type = 'detailed';
        session()->put('type', $type);
        $period = $request->period ? strtolower($request->period) : 'daily';
        session()->put('period', $period);
        $reportDate = request()->report_date ? date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $bankStatus = $request->bank_options ? ($request->bank_options == 'onlyConfirmed' ? 'confirmed' : 'unconfirmed') : 'unconfirmed';

        $titleRange = $this->getTitleRange($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $pivotDate = $reportDate;
        // $latestBankDate = BankBalance::organizationWide()->max('date');
        // $latestDate = $latestBankDate > $pivotDate ? $latestBankDate : $pivotDate;

        $bankAccounts = BankAccount::organizationWide()
            ->with('transactions')
            ->whereHas('transactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $balanceSum = 0;
        foreach ($bankAccounts as $account) {
            $balanceSum += $account->getPreviousBalanceAttribute($reportDate);
        }

        $lastBankBalanceTotal = $balanceSum;
        $queryInvoices = $project->invoices()
            ->with([
                'customer',
                'project',
                'invoiceItems' => function ($query) {
                    $query->limit(1);
                }
            ])
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ;

        $invoices = $isPaginated
            ? $queryInvoices->paginate(50, ['*'], 'invoices')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryInvoices->get();

        $invoicesQuery = $project->invoices()
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date');

        $invoicesByDueDate = $invoicesQuery;
        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesByDueDate, $rangeFromNow);

        $queryOtherInflows = $project->otherInflows()
            ->with([
                'customer',
                'project',
                'items'
            ])
            ->where('status', 'active')
            ->where('expected_date', '<=', end($rangeFromNow))
            ->orderBy('expected_date');

        $otherInflows = $isPaginated
            ? $queryOtherInflows->paginate(50, ['*'], 'otherInflows')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryOtherInflows->get();

        $otherInflowsQuery = $project->otherInflows()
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

        $queryPaymentRequests = $project->paymentRequests()
            ->with([
                'project',
                'payee'
            ])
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

        $paymentRequests = $isPaginated
            ? $queryPaymentRequests->paginate(50, ['*'], 'paymentRequests')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryPaymentRequests->get();

        $eloPaymentRequests = $project->paymentRequests()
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

        $queryBudgetAllocations = $project->budgetAllocations()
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

        $budgetAllocations = $isPaginated
            ? $queryBudgetAllocations->paginate(50, ['*'], 'otherInflows')->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ])
            : $queryBudgetAllocations->get();

        $budgetQuery = $project->budgetAllocations()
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

        $vatReserves = BankTransaction::organizationWide()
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

        return compact(
            'breadcrumbs',
            'type',
            'period',
            'rangeBefore',
            'rangeFromNow',
            'title',
            'organization',
            // 'bankBalances',
            'invoices',
            'invoicesQuery',
            'invoiceTotals',
            'otherInflows',
            'otherInflowsQuery',
            'otherInflowTotals',
            'paymentRequests',
            'eloPaymentRequests',
            'paymentRequestTotals',
            'budgetAllocations',
            'budgetQuery',
            'budgetAllocationTotals',
            'rollingCash1',
            'rollingCash2',
            'rollingCash3',
            'rollingCash4',
            'rollingCash5',
            'bankAccounts',
            'projects',
            'project'
        );
    }
    public function detailed(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $data = $this->prepareDetailedData($request, true);

        return view('reports.rolling-cash.index', $data);
    }

    public function exportForecastExport(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        //Session Parameters
        $reportDate = session()->get('reportDate');
        $period = session()->get('period');
        $type = session()->get('type');

        //Session Parameter for All Projects
        $startDate = session()->get('startDate');
        $endDate = session()->get('endDate');
        $dateRanges = session()->get('dateRanges');

        //Session Parameter for Per Project
        $projectCode = session()->get('projectCode');

        switch($type) {
            case 'conso':
                $exportClass = new ConsolidatedReport($organization->id, $reportDate, $period);
                $returnRoute = 'portal.reports.rolling-forecast';
                break;
            case 'projects':
                $exportClass = new ProjectsReport($organization->id, $startDate, $endDate, $dateRanges);
                $returnRoute = 'portal.reports.rolling-projects';
                break;
            case 'detailed':
                $exportClass = new PerProjectReport($organization->id,$reportDate,$period,$projectCode);
                $returnRoute = 'portal.reports.rolling-detailed';
                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $reportDate, $period);
                $returnRoute = 'portal.reports.rolling-forecast';
        }

        ProcessExport::dispatch(
                $exportClass, 
                $request->file_name, 
                $user, 
                'local_public'
            )
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($returnRoute)
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function preparePdf($type = 'conso')
    {
        switch ($type) {
            case 'conso':
                $data = $this->prepareConsolidatedData(request(), false);
                $documentView = "reports.rolling-cash.document-conso";
                $filename = "{$data['organization']->name} Consolidated Rolling Cashflow Forecast";
                $reportTitle = "Rolling Cashflow Forecast (Consolidated)";
                $orientation = 'portrait';
                break;
            case 'projects':
                $data = $this->prepareProjectsData(request(), false);
                $documentView = "reports.rolling-cash.document-all-projects";
                $filename = "{$data['organization']->name} All Projects Rolling Cashflow Forecast";
                $orientation = 'landscape';

                $reportTitle = "Rolling Cashflow Forecast (All Projects)";
                break;
            case 'detailed':
                $data = $this->prepareDetailedData(request(), false);
                $documentView = "reports.rolling-cash.document-per-project";
                $filename = "{$data['project']->name} Project Rolling Cashflow Forecast";
                $orientation = 'portrait';

                $reportTitle = "Rolling Cashflow Forecast ({$data['project']->name})";
                break;
            default:
                $data = $this->prepareConsolidatedData(request());
                $documentView = "reports.rolling-cash.document-conso";
                $filename = "{$data['organization']->name} Consolidated Rolling Cashflow Forecast";
                $reportTitle = "Rolling Cashflow Forecast (Consolidated)";
                $orientation = 'portrait';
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
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request->type);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $data['filename'] . '.pdf"',
        ]);
    }
}
