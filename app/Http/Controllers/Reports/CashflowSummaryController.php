<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashflowSummaryController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        if ($request->period_range) {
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

        $type = 'conso';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);

            if ($request->bank_options == 'onlyConfirmed') {
                $balances = BankBalance::organizationWide()
                    ->whereIn('date', $dateRanges)
                    ->whereStatus('confirmed')
                    ->get();
            } else {
                $balances = BankBalance::organizationWide()
                    ->whereIn('date', $dateRanges)
                    ->get();
            }

            $invoices = Invoice::organizationWide()
                ->with(['histories'])
                ->whereHas('histories', function ($query) use ($dateRanges) {
                    $query->whereIn('date', $dateRanges);
                })
                ->get();

            $otherInflows = OtherInflow::organizationWide()
                ->whereNotNull('received_date')
                ->whereIn('received_date', $dateRanges)
                ->get();

            $preloadPaymentRequests = PaymentRequest::organizationWide()
                ->with([
                    'checkVouchers',
                    'cashVouchers',
                    'pettyCashVouchers',
                    'telexVouchers',
                    'disbursementVouchers'
                ])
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

            $paymentRequests = collect([]);
            foreach ($preloadPaymentRequests as $paymentRequest) {
                $voucher = $paymentRequest->relatedVoucher();
                // if ($voucher && $voucher->approved_date) {
                //     if (in_array($voucher->approved_date->format('Y-m-d'), $dateRanges)) {
                //         $paymentRequests->push($voucher);
                //     }
                // }
            }

            // Preload BankTransaction data for the date ranges
            $bankTransactions = BankTransaction::organizationWide()
                ->whereIn('date', $dateRanges)
                ->where('vat_output', '>', 0)
                ->get()
                ->groupBy(function ($transaction) {
                    return Carbon::parse($transaction->date)->format('Y-m-d');
                });

            foreach ($dateRanges as $date) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $date)->endOfDay();
                $beginnings[$date] = $balances->where('date', $date)->max('balance');
                $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });
                $ot[$date] = $otherInflows->where('received_date', $date)->sum('total_expected_amt');
                $totalCash[$date] = $ch[$date] + $ot[$date];

                $disbursements[$date] = $paymentRequests->whereBetween('approved_date', [$timeStampStart, $timeStampEnd])
                    ->sum('total_amt');

                $vr[$date] = $bankTransactions->get($date, collect())->sum('vat_output');

                $net[$date] = ($totalCash[$date] - $disbursements[$date]) - ($vr[$date] ?? 0);
                $endings[$date] = ($beginnings[$date] + $net[$date]);
            }

            return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'vr', 'net', 'beginnings', 'endings', 'period'));
        } else {
            $rangeValidators = [
                'weekly' => getValidWeeksFromRange($startDate, $endDate),
                'monthly' => getValidMonthsFromRange($startDate, $endDate),
                'quarterly' => getValidQuartersFromRange($startDate, $endDate),
                'annually' => getValidYearsFromRange($startDate, $endDate),
            ];

            $validRanges = $rangeValidators[$period];
            $endOfRanges = [];
            $invoices = collect();
            $otherInflows = collect();

            $vatReserves = collect();

            $preloadPaymentRequests = PaymentRequest::organizationWide()
                ->with([
                    'checkVoucher',
                    'cashVoucher',
                    'pettyCashVoucher',
                    'telexVoucher',
                    'disbursementVoucher'
                ])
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
            $invoicesQuery = Invoice::organizationWide()
                ->with(['histories'])
                ->whereHas('histories')
                ->get();

            // Preload other inflows
            $otherInflowsQuery = OtherInflow::organizationWide()
                ->whereNotNull('received_date')
                ->where(function ($query) use ($validRanges) {
                    foreach ($validRanges as $rng) {
                        $query->orWhereBetween('received_date', [$rng['start_date'], $rng['end_date']]);
                    }
                })
                ->get();

            // Preload bank transactions for VAT reserves
            $bankTransactions = BankTransaction::organizationWide()
                ->where(function ($query) use ($validRanges) {
                    foreach ($validRanges as $rng) {
                        $query->orWhereBetween('date', [$rng['start_date'], $rng['end_date']]);
                    }
                })
                ->get()
                ->groupBy(function ($transaction) {
                    return Carbon::parse($transaction->date)->format('Y-m-d');
                });

            foreach ($validRanges as $rng) {
                $paymentRequests = collect();
                array_push($endOfRanges, $rng['end_date']);

                $invoicesForRange = $invoicesQuery->filter(function ($invoice) use ($rng) {
                    return $invoice->histories->contains(function ($history) use ($rng) {
                        return Carbon::parse($history->date)->between($rng['start_date'], $rng['end_date']);
                    });
                });
                $invoices = $invoicesForRange;
                $ch[$rng['end_date']] = $invoices->flatMap(function ($invoice) use ($rng){
                    return $invoice
                        ->histories
                        ->whereBetween('date', [$rng['start_date'], $rng['end_date']])
                        ->pluck('pivot.amount');
                })->sum();

                $otherInflowsForRange = $otherInflowsQuery->filter(function ($inflow) use ($rng) {
                    return Carbon::parse($inflow->received_date)
                        ->between($rng['start_date'], $rng['end_date']);
                });
                $otherInflows = $otherInflowsForRange;
                $ot[$rng['end_date']] = $otherInflows->sum('total_expected_amt');
                $totalCash[$rng['end_date']] = $ch[$rng['end_date']] + $ot[$rng['end_date']];

                $paymentRequestsForRange = collect([]);
                foreach ($preloadPaymentRequests as $paymentRequest) {
                    $voucher = $paymentRequest->relatedVoucher();
                    if ($voucher && $voucher->approved_date) {
                        if ($voucher->approved_date->between($rng['start_date'], $rng['end_date'])) {
                            $paymentRequestsForRange->push($paymentRequest);
                        }
                    }
                }
                $vatReservesForRange = $bankTransactions->filter(function ($transactions) use ($rng) {
                    return $transactions->contains(function ($transaction) use ($rng) {
                        return $transaction->date->between($rng['start_date'], $rng['end_date']);
                    });
                });

                $vatReserves = $vatReserves->merge($vatReservesForRange);
                $vr[$rng['end_date']] = $vatReserves->sum('vat_output');

                $paymentRequests = $paymentRequests->merge($paymentRequestsForRange);
                $disbursements[$rng['end_date']] = $paymentRequests->sum('total_amt');

                $net[$rng['end_date']] =
                    ($totalCash[$rng['end_date']] - $disbursements[$rng['end_date']])
                    - ($vr[$rng['end_date']] ?? 0);
            }
            $dateRanges = $endOfRanges;
            if ($request->bank_options == 'onlyConfirmed') {
                $balances = BankBalance::organizationWide()
                    ->wherein('date', $dateRanges)
                    ->whereStatus('confirmed')
                    ->get();
            } else {
                $balances = BankBalance::organizationWide()
                    ->wherein('date', $dateRanges)
                    ->get();
            }

            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->where('date', $date)->max('balance');
                $endings[$date] = $beginnings[$date] + $net[$date];
            }

            return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'vr', 'net', 'beginnings', 'endings', 'period'));
        }
    }

    public function projects(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $type = 'projects';

        $request->merge([
            'date_view' => $request?->date_view ?? 1
        ]);

        if ($request->period_range) {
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
        // $invoices = Invoice::organizationWide()
        //     ->with(['histories'])
        //     ->whereHas('histories', function ($query) use ($dateRanges) {
        //         $query->whereIn('date', $dateRanges);
        //     })->get();

        $otherInflows = OtherInflow::whereHas('project', function ($query) {
            $query->organizationWide();
            })
            ->whereNotNull('received_date')
            ->whereIn('received_date', $dateRanges)
            ->get();

        $preloadPaymentRequests = PaymentRequest::whereHas('project', function ($query) {
                $query->organizationWide();
            })
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->whereIn('req_payment_date', $dateRanges)
            ->get();
        
        $ch = [];
        // $cwt = [];
        $ot = [];
        $totalCash = [];
        $totalCh = [];

        foreach ($projects as $project) {
            $projectOtherInflows = $otherInflows->where('project_id', $project->id);
            $projectPaymentRequests = $preloadPaymentRequests->where('project_id', $project->id);

            $paymentRequests = collect([]);
            foreach ($projectPaymentRequests as $key => $paymentRequest) {
                $vouchers = $paymentRequest->relatedVoucher();
                // dd($voucher->count());
                if ($vouchers->count() > 0) {
                    foreach ($vouchers as $voucher) {
                        if (in_array($voucher->approved_date->format('Y-m-d'), $dateRanges)) {
                            $paymentRequests->push($voucher);
                        }
                    }
                }
                // if ($voucher && $voucher->approved_date) {
                //     if (in_array($voucher->approved_date->format('Y-m-d'), $dateRanges)) {
                //         $paymentRequests->push($voucher);
                //     }
                // }
            }

            $ch[$project->id] = $project->invoices->flatMap(function ($invoice) use ($startDate, $endDate) {
                return $invoice->histories
                    // ->whereBetween('date', [$startDate, $endDate])
                    ->pluck('amount');
            })->sum();
            // $cwt[$project->id] = $project->invoices->filter(function ($invoice) {
            //     return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
            // })->sum('ewt');

            $ot[$project->id] = $projectOtherInflows->sum('total_expected_amt');
            $totalCash[$project->id] = $ch[$project->id] + $ot[$project->id];
            $disbursements[$project->id] = $paymentRequests->sum('total_amt');
            $net[$project->id] = $totalCash[$project->id] - $disbursements[$project->id];
        }

        $sumColl = array_sum($ch);
        // $sumCwt = array_sum($cwt);
        $sumOth = array_sum($ot);
        $sumCash = array_sum($totalCash);
        $sumDisb = array_sum($disbursements);
        $sumNet = array_sum($net);

        return view('reports.cashflow-summary.index', compact(
            'organization',
            'breadcrumbs',
            'type',
            'endDate',
            'projects',
            'ch',
            // 'cwt',
            'ot',
            'totalCash',
            'disbursements',
            'net',
            'sumColl',
            // 'sumCwt',
            'sumOth',
            'sumCash',
            'sumDisb',
            'sumNet'
        ));
    }

    public function detailed(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $projects = Project::organizationWide()->get();
        $type = 'detailed';

        $requestProject = Project::whereCode($request->project)->first();

        $project = $requestProject ?? $projects[0];
        $perspective = $request->perspective ?? 'p1';

        if ($request->period_range) {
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

        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $ch = [];
        $cwt = [];
        $ot = [];
        $totalCash = [];
        $totalCh = [];
        $disbursements = [];
        $net = [];

        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);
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

            $preloadPaymentRequests = $project->paymentRequests()
                ->with([
                    'checkVoucher',
                    'cashVoucher',
                    'pettyCashVoucher',
                    'telexVoucher',
                    'disbursementVoucher'
                ])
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

            $paymentRequests = collect([]);
            foreach ($preloadPaymentRequests as $key => $paymentRequest) {
                $voucher = $paymentRequest->relatedVoucher();
                if ($voucher && $voucher->approved_date) {
                    if (in_array($voucher->approved_date->format('Y-m-d'), $dateRanges)) {
                        $paymentRequests->push($voucher);
                    }
                }
            }

            foreach ($dateRanges as $date) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $date)->endOfDay();
                $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });

                $ot[$date] = $otherInflows->where('received_date', $date)->sum('total_expected_amt');
                $totalCash[$date] = $ch[$date] + $ot[$date];

                // $disbursements[$date] = $paymentRequests->where('req_payment_date', $date)->sum('total_amt');
                $disbursements[$date] = $paymentRequests->whereBetween('approved_date', [$timeStampStart, $timeStampEnd])
                    ->sum('total_amt');

                $net[$date] = ($totalCash[$date] - $disbursements[$date]); // - ($vr[$date] ?? 0)
            }
        } else {
            $rangeValidators = [
                'weekly' => getValidWeeksFromRange($startDate, $endDate),
                'monthly' => getValidMonthsFromRange($startDate, $endDate),
                'quarterly' => getValidQuartersFromRange($startDate, $endDate),
                'annually' => getValidYearsFromRange($startDate, $endDate),
            ];

            $validRanges = $rangeValidators[$period];
            $endOfRanges = [];
            $invoices = collect();
            $otherInflows = collect();
            $vatReserves = collect();

            $preloadPaymentRequests = $project->paymentRequests()
                ->with([
                    'checkVoucher',
                    'cashVoucher',
                    'pettyCashVoucher',
                    'telexVoucher',
                    'disbursementVoucher'
                ])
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
                ->with(['histories', 'customer'])
                ->whereHas('histories', function ($query) use ($validRanges) {
                    foreach ($validRanges as $rng) {
                        $query->orWhereBetween('date', [$rng['start_date'], $rng['end_date']]);
                    }
                })
                ->get();

            // Preload other inflows
            $preloadOtherInflows = $project->otherInflows()
                ->whereNotNull('received_date')
                ->where(function ($query) use ($validRanges) {
                    foreach ($validRanges as $rng) {
                        $query->orWhereBetween('received_date', [$rng['start_date'], $rng['end_date']]);
                    }
                })
                ->get();
            
            $paymentRequests = collect();
            foreach ($validRanges as $rng) {
                $timeStampStart = Carbon::createFromFormat('Y-m-d', $rng['start_date'])->startOfDay();
                $timeStampEnd = Carbon::createFromFormat('Y-m-d', $rng['end_date'])->endOfDay();
                array_push($endOfRanges, $rng['end_date']);

                $invoicesForRange = $preloadInvoices->filter(function ($invoice) use ($rng) {
                    return $invoice->histories->contains(function ($history) use ($rng) {
                        return Carbon::parse($history->date)->between($rng['start_date'], $rng['end_date']);
                    });
                });
                $invoices = $invoices->merge($invoicesForRange);

                $ch[$rng['end_date']] = $invoices->sum(function ($invoice) use ($rng) {
                    return $invoice->histories
                        ->whereBetween('date', [$rng['start_date'], $rng['end_date']])
                        ->sum('pivot.amount');
                });

                $otherInflowsForRange = $preloadOtherInflows->filter(function ($inflow) use ($rng) {
                    return Carbon::parse($inflow->received_date)->between($rng['start_date'], $rng['end_date']);
                });
                $otherInflows = $otherInflows->merge($otherInflowsForRange);
                $ot[$rng['end_date']] = $otherInflowsForRange->sum('total_expected_amt');
                $totalCash[$rng['end_date']] = $ch[$rng['end_date']] + $ot[$rng['end_date']];

                $paymentRequestsForRange = collect([]);
                foreach ($preloadPaymentRequests as $paymentRequest) {
                    $voucher = $paymentRequest->relatedVoucher();
                    if ($voucher && $voucher->approved_date) {
                        if ($voucher->approved_date->between($rng['start_date'], $rng['end_date'])) {
                            $paymentRequestsForRange->push($paymentRequest);
                        }
                    }
                }

                $paymentRequests = $paymentRequestsForRange;

                $disbursements[$rng['end_date']] = $paymentRequests->sum('total_amt');

                $net[$rng['end_date']] = ($totalCash[$rng['end_date']] - $disbursements[$rng['end_date']]); // - ($vr[$rng['end_date']] ?? 0)
            }
            $dateRanges = $endOfRanges;
        }

        return view('reports.cashflow-summary.index', compact(
            'organization',
            'breadcrumbs',
            'type',
            'projects',
            'project',
            'perspective',
            'period',
            'dateRanges',
            'invoices',
            'otherInflows',
            'paymentRequests',
            'ch',
            'ot',
            'totalCash',
            'disbursements',
            // 'vr',
            'net'
        ));
    }
}
