<?php

namespace App\Http\Controllers\Reports;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Http\Controllers\Controller;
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

        if($request->period_range) {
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

        $allocations = BudgetAllocation::organizationWide()
            ->whereNotNull('approx_date')
            ->whereIn('approx_date', $dateRanges)
            ->get();

        $paymentRequests = PaymentRequest::organizationWide()
            ->whereNotNull('req_payment_date')
            ->whereIn('req_payment_date', $dateRanges)
            ->get();
        foreach ($dateRanges as $date) {
            $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                return $invoice->histories->where('date', $date)->sum('pivot.amount');
            });
            $ot[$date] = $otherInflows->where('received_date', $date)->sum('total_expected_amt');
            $totalCash[$date] = $ch[$date] + $ot[$date];

            $ba[$date] = $allocations->where('approx_date', $date)->sum('total_amt');
            $prf[$date] = $paymentRequests->where('req_payment_date', $date)->sum('total_amt');
            $disbursements[$date] = $ba[$date] + $prf[$date];
            $net[$date] = $totalCash[$date] - $disbursements[$date];
        }

        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot', 'totalCash', 'disbursements', 'net'));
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
        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type'));
    }

    public function detailed(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for ' . $organization->name],
        ];

        $type = 'detailed';
        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type'));
    }
}
