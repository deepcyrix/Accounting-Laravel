<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CashflowSummaryController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for ' . $organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (!$dateRange[1]) {
                session()->flash('error', 'Invalid date range!' . json_encode($dateRange));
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
        $period = $request->period? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        if($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);

            if($request->bank_options == 'onlyConfirmed') {
                $balances = BankBalance::organizationWide()
                    ->wherein('date', $dateRanges)
                    ->whereStatus('confirmed')
                    ->get();
            } else {
                $balances = BankBalance::organizationWide()
                    ->wherein('date', $dateRanges)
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

            $paymentRequests = PaymentRequest::organizationWide()
                ->whereIn('req_payment_date', $dateRanges)
                ->get();

            foreach ($paymentRequests as $key => $paymentRequest) {
                if (!$paymentRequest->hasApprovedVoucherFile()) {
                    unset($paymentRequests[$key]);
                }
            }

            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->sum('balance');
                $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });
                $ot[$date] = $otherInflows->where('received_date', $date)->sum('total_expected_amt');
                $totalCash[$date] = $ch[$date] + $ot[$date];

                $disbursements[$date] = $paymentRequests->where('req_payment_date', $date)->sum('total_amt');
                $net[$date] = $totalCash[$date] - $disbursements[$date];
                $endings[$date] = $beginnings[$date] + $net[$date];
            }
            return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'net', 'beginnings', 'endings', 'period'));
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
            $paymentRequests = collect();

            foreach ($validRanges as $rng) {
                array_push($endOfRanges, $rng['end_date']);

                $invoicesForRange = Invoice::organizationWide()
                    ->with(['histories'])
                    ->whereHas('histories', function ($query) use ($rng) {
                        $query->whereBetween('date', [$rng['start_date'], $rng['end_date']]);
                    })
                    ->get();
                $invoices = $invoices->merge($invoicesForRange);
                $ch[$rng['end_date']] = $invoicesForRange->sum(function ($invoice) {
                    return $invoice->histories->sum('pivot.amount');
                });

                $otherInflowsForRange = OtherInflow::organizationWide()
                    ->whereNotNull('received_date')
                    ->whereBetween('received_date', [$rng['start_date'], $rng['end_date']])
                    ->get();
                $otherInflows = $otherInflows->merge($otherInflowsForRange);
                $ot[$rng['end_date']] = $otherInflows->sum('total_expected_amt');
                $totalCash[$rng['end_date']] = $ch[$rng['end_date']] + $ot[$rng['end_date']];

                $paymentRequestsForRange = PaymentRequest::organizationWide()
                    ->whereBetween('req_payment_date', [$rng['start_date'], $rng['end_date']])
                    ->get();

                foreach ($paymentRequestsForRange as $key => $paymentRequest) {
                    if (!$paymentRequest->hasApprovedVoucherFile()) {
                        unset($paymentRequestsForRange[$key]);
                    }
                }

                $paymentRequests = $paymentRequests->merge($paymentRequestsForRange);
                $disbursements[$rng['end_date']] = $paymentRequests->sum('total_amt');
                $net[$rng['end_date']] = $totalCash[$rng['end_date']] - $disbursements[$rng['end_date']];
            }
            $dateRanges = $endOfRanges;
            if($request->bank_options == 'onlyConfirmed') {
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
                $beginnings[$date] = $balances->sum('balance');
                $endings[$date] = $beginnings[$date] + $net[$date];
            }

            return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'net', 'beginnings', 'endings', 'period'));
        }
    }

    public function projects(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for ' . $organization->name],
        ];

        $type = 'projects';
        $startDate = date('Y-m-d', strtotime('-6 months'));
        $endDate = date('Y-m-d', strtotime($request->report_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);

        $projects = Project::organizationWide()->get();
        $ch = [];
        $ot = [];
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

            $paymentRequests = $project->paymentRequests()
                ->whereIn('req_payment_date', $dateRanges)
                ->get();

            foreach ($paymentRequests as $key => $paymentRequest) {
                if (!$paymentRequest->hasApprovedVoucherFile()) {
                    unset($paymentRequests[$key]);
                }
            }

            foreach ($dateRanges as $date) {
                $ch[$project->id] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });
            }
            $ch[$project->id] = $invoices->sum(function ($invoice) {
                return $invoice->histories->sum('pivot.amount');
            });
            $ot[$project->id] = $otherInflows->sum('total_expected_amt');
            $totalCash[$project->id] = $ch[$project->id] + $ot[$project->id];
            $disbursements[$project->id] = $paymentRequests->sum('total_amt');
            $net[$project->id] = $totalCash[$project->id] - $disbursements[$project->id];
        }

        $sumColl = array_sum($ch);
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
            'ot',
            'totalCash',
            'disbursements',
            'net',
            'sumColl',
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
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for ' . $organization->name],
        ];

        $projects = Project::organizationWide()->get();
        $type = 'detailed';

        $requestProject = Project::whereCode($request->project)->first();
        $project = $requestProject ?? $projects[0];
        $perspective = $request->perspective ?? 'p1';

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (!$dateRange[1]) {
                session()->flash('error', 'Invalid date range!' . json_encode($dateRange));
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

        $period = $request->period? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        if($period == 'daily'){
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

            $paymentRequests = $project->paymentRequests()
                ->whereIn('req_payment_date', $dateRanges)
                ->get();

            foreach ($paymentRequests as $key => $paymentRequest) {
                if (!$paymentRequest->hasApprovedVoucherFile()) {
                    unset($paymentRequests[$key]);
                }
            }

            foreach ($dateRanges as $date) {
                $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                    return $invoice->histories->where('date', $date)->sum('pivot.amount');
                });
                $ot[$date] = $otherInflows->where('received_date', $date)->sum('total_expected_amt');
                $totalCash[$date] = $ch[$date] + $ot[$date];

                $disbursements[$date] = $paymentRequests->where('req_payment_date', $date)->sum('total_amt');
                $net[$date] = $totalCash[$date] - $disbursements[$date];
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
            $paymentRequests = collect();

            foreach ($validRanges as $rng) {
                array_push($endOfRanges, $rng['end_date']);

                $invoicesForRange = $project->invoices()
                    ->with(['histories'])
                    ->whereHas('histories', function ($query) use ($rng) {
                        $query->whereBetween('date', [$rng['start_date'], $rng['end_date']]);
                    })
                    ->get();
                $invoices = $invoices->merge($invoicesForRange);
                $ch[$rng['end_date']] = $invoicesForRange->sum(function ($invoice) {
                    return $invoice->histories->sum('pivot.amount');
                });

                $otherInflowsForRange = $project->otherInflows()
                    ->whereNotNull('received_date')
                    ->whereBetween('received_date', [$rng['start_date'], $rng['end_date']])
                    ->get();
                $otherInflows = $otherInflows->merge($otherInflowsForRange);
                $ot[$rng['end_date']] = $otherInflows->sum('total_expected_amt');
                $totalCash[$rng['end_date']] = $ch[$rng['end_date']] + $ot[$rng['end_date']];

                $paymentRequestsForRange = $project->paymentRequests()
                    ->whereBetween('req_payment_date', [$rng['start_date'], $rng['end_date']])
                    ->get();

                foreach ($paymentRequestsForRange as $key => $paymentRequest) {
                    if (!$paymentRequest->hasApprovedVoucherFile()) {
                        unset($paymentRequestsForRange[$key]);
                    }
                }

                $paymentRequests = $paymentRequests->merge($paymentRequestsForRange);
                $disbursements[$rng['end_date']] = $paymentRequests->sum('total_amt');
                $net[$rng['end_date']] = $totalCash[$rng['end_date']] - $disbursements[$rng['end_date']];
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
            'net'
        ));
    }
}
