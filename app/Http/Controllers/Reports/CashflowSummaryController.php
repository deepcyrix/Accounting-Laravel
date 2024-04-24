<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use Illuminate\Http\Request;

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
        $period = 'daily';

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);

        $balances = BankBalance::organizationWide()
            ->wherein('date', $dateRanges)
            ->whereStatus('confirmed')
            ->get();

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
            ->whereIn('request_date', $dateRanges)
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

        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'net', 'beginnings', 'endings'));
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
                ->whereIn('request_date', $dateRanges)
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
        $period = 'daily';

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

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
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

        // dd($ch);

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
