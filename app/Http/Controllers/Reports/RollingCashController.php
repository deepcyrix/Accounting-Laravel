<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use App\Policies\RollingCashPolicy;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        // report parameters
        $type = 'conso'; //default rolling cash report tab
        $period = strtolower($request->period ?? 'daily');
        $reportDate = request()->report_date ?
            date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        $bankStatus = $request->bank_options === 'onlyConfirmed' ? 'confirmed' : 'unconfirmed';

        $titleRange = $this->getTitleRange($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $pivotDate = $reportDate;
        $latestBankDate = BankBalance::organizationWide()->max('date');
        $latestDate = max($latestBankDate, $pivotDate);

        $bankAccounts = BankAccount::organizationWide()->get();
        // $bankBalances = BankBalance::organizationWide()
        //     ->where(function ($query) use ($rangeBefore, $latestDate) {
        //         $query->whereIn('date', $rangeBefore)
        //             ->orWhere('date', '<', $latestDate);
        //     })
        //     ->when($bankStatus === 'confirmed', function ($query) use ($bankStatus) {
        //         $query->where('status', $bankStatus);
        //     })
        //     ->orderBy('date', 'asc')
        //     ->get();

        $balanceSum = 0;
        if(request()->perspective !== 'p3'){
            foreach ($bankAccounts as $account) {
                $balanceSum += $account->getPreviousBalanceAttribute($latestDate);
            //     $latestBalance = $account->balances()
            //         ->where('date', '<=', $latestDate)
            //         ->latest('date')
            //         ->first();
    
            //     if ($latestBalance) {
            //         $balanceSum += $latestBalance->balance;
            //     }
            }
        }

        $lastBankBalanceTotal = $balanceSum;
        $invoices = Invoice::organizationWide()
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
            ->paginate(50, ['*'], 'invoices')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ]);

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

        $otherInflows = OtherInflow::organizationWide()
            ->with([
                'customer',
                'project',
                'items'
            ])
            ->where('status', 'active')
            ->where('expected_date', '<=', end($rangeFromNow))
            ->orderBy('expected_date')
            ->paginate(50, ['*'], 'otherInflows')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ]);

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
        $paymentRequests = PaymentRequest::organizationWide()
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
            ->orderBy('req_payment_date')
            ->paginate(50, ['*'], 'paymentRequests')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ]);

        $eloPaymentRequests = PaymentRequest::organizationWide()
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
        $paymentRequestTotals = $this->calculateTotalsByDueDate($eloPaymentRequests, $rangeFromNow, 'req_payment_date', 'total_amt');

        $budgetAllocations = BudgetAllocation::organizationWide()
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
            ->paginate(50, ['*'], 'budgetAllocations')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options
            ]);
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

        return view('reports.rolling-cash.index', compact(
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
        ));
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

    public function projects(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        $type = 'projects';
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

        $projects = Project::organizationWide()->get();
        $ch = [];
        $ot = [];
        $fot = [];
        $fba = [];
        $totalCash = [];
        $totalCh = [];
        foreach ($projects as $project) {
            $invoices = $project->invoices()
                ->with(['histories'])
                ->whereHas('histories', function ($query) use ($dateRanges) {
                    $query->whereIn('date', $dateRanges);
                })
                ->get();

            $otherInflows = $project->otherInflows()
                ->whereNotNull('received_date')
                ->whereIn('received_date', $dateRanges)
                ->get();

            $forecastInvoices = $project->invoices()
                ->whereIn('collection_status', ['unpaid', 'partial'])
                ->get();

            $forecastOtherInflows = $project->otherInflows()
                ->where('expected_date', '<=', $endDate)
                ->get();

            $forecastOutflows = $project->budgetAllocations()
                ->where('approx_date', '<=', $endDate)
                ->get();

            //use voucher date
            $paymentRequests = $project->paymentRequests()
                ->whereIn('req_payment_date', $dateRanges)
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


            $forecastPaymentRequests = $project->paymentRequests()
                // ->where('req_payment_date', '<=', $endDate)
                // ->whereIn('req_payment_date', $dateRanges)
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Uploaded PDF', 'Approved'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                })
                ->get();


            foreach ($dateRanges as $date) {
                $ch[$project->id] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });
            }
            // $ch[$project->id] = $invoices->sum(function ($invoice) {
            //     return $invoice->histories->sum('pivot.amount');
            // });
            $ch[$project->id] = $project->invoices->flatMap(function ($invoice){
                return $invoice->histories
                    // ->whereBetween('date', [$startDate, $endDate])
                    ->pluck('amount');
            })->sum();
            $ot[$project->id] = $otherInflows->sum('total_expected_amt');
            $actual_collected = $forecastInvoices->flatMap(function ($invoice){
                return $invoice->histories->pluck('pivot.amount');
            })->sum();
            $cwt = $forecastInvoices->sum('ewt');

            $outstanding_balance = $forecastInvoices->sum('total') - ($actual_collected + $cwt);

            $ot[$project->id] = $otherInflows->sum('total_expected_amt');
            $fot[$project->id] = $forecastOtherInflows->sum('total_expected_amt')
                + $outstanding_balance;
                // + $forecastInvoices->sum('balance');
            $fba[$project->id] = $forecastOutflows->sum('total_amt')
                + $forecastPaymentRequests->sum('total_amt');
            $totalCash[$project->id] = $ch[$project->id] + $ot[$project->id];
            $disbursements[$project->id] = $paymentRequests->sum('total_amt');
            $net[$project->id] = $totalCash[$project->id] - $disbursements[$project->id];
            $cffc[$project->id] = ($net[$project->id] + $fot[$project->id]) - $fba[$project->id];
        }

        $sumColl = array_sum($ch);
        $sumOth = array_sum($ot);
        $sumFoth = array_sum($fot);
        $sumFba = array_sum($fba);
        $sumCash = array_sum($totalCash);
        $sumDisb = array_sum($disbursements);
        $sumNet = array_sum($net);
        $sumCffc = array_sum($cffc);

        return view('reports.rolling-cash.index', compact(
            'organization',
            'breadcrumbs',
            'type',
            'endDate',
            'projects',
            'ch',
            'ot',
            'fot',
            'fba',
            'cffc',
            'totalCash',
            'disbursements',
            'net',
            'sumColl',
            'sumOth',
            'sumFoth',
            'sumFba',
            'sumCash',
            'sumDisb',
            'sumNet',
            'sumCffc'));
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        $projects = Project::organizationWide()->get();
        $requestProject = Project::whereCode($request->project)->first();
        $project = $requestProject ?? $projects[0];

        $type = 'detailed';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $reportDate = request()->report_date ? date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        $bankStatus = $request->bank_options ? ($request->bank_options == 'onlyConfirmed' ? 'confirmed' : 'unconfirmed') : 'unconfirmed';

        $titleRange = $this->getTitleRange($reportDate, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $title = $titleRange['title'];

        $pivotDate = $reportDate;
        $latestBankDate = BankBalance::organizationWide()->max('date');
        $latestDate = $latestBankDate > $pivotDate ? $latestBankDate : $pivotDate;

        $bankAccounts = BankAccount::organizationWide()->get();
        $bankBalances = BankBalance::organizationWide()
            ->where(function ($query) use ($rangeBefore, $latestDate) {
                $query->whereIn('date', $rangeBefore)
                    ->orWhere('date', '<', $latestDate);
            })
            ->when($bankStatus === 'confirmed', function ($query) use ($bankStatus) {
                $query->where('status', $bankStatus);
            })
            ->orderBy('date', 'asc')
            ->get();

        $balanceSum = 0;
        foreach ($bankAccounts as $account) {
            $latestBalance = $account->balances()
                ->where('date', '<=', $latestDate)
                // ->where('status', 'confirmed')
                ->latest('date')
                ->first();

            if ($latestBalance) {
                $balanceSum += $latestBalance->balance;
            }
        }

        $lastBankBalanceTotal = $balanceSum;
        $invoices = $project->invoices()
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
            ->paginate(50, ['*'], 'invoices')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options,
                'project' => $request->project,
            ]);

        $invoicesQuery = $project->invoices()
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date');

        $invoicesByDueDate = $invoicesQuery;
        $invoiceTotals = $this->calculateTotalsByDueDateInvoice($invoicesByDueDate, $rangeFromNow);

        $otherInflows = $project->otherInflows()
            ->with([
                'customer',
                'project',
                'items'
            ])
            ->where('status', 'active')
            ->where('expected_date', '<=', end($rangeFromNow))
            ->orderBy('expected_date')
            ->paginate(50, ['*'], 'otherInflows')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options,
                'project' => $request->project,
            ]);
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

        $paymentRequests = $project->paymentRequests()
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
            ->orderBy('req_payment_date')
            ->paginate(50, ['*'], 'paymentRequests')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options,
                'project' => $request->project,
            ]);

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

        $budgetAllocations = $project->budgetAllocations()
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
            ->paginate(50, ['*'], 'budgetAllocations')
            ->appends([
                'period_range' => $request->period_range,
                'period' => $request->period,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'bank_options' => $request->bank_options,
                'project' => $request->project,
            ]);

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

        return view('reports.rolling-cash.index', compact(
            'breadcrumbs',
            'type',
            'period',
            'rangeBefore',
            'rangeFromNow',
            'title',
            'organization',
            'bankBalances',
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
        ));
    }
}
