<?php

namespace App\Http\Controllers\Reports;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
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

        foreach ($dateRanges as $date) {
            $ch[$date] = $invoices->sum(function ($invoice) use ($date) {
                return $invoice->histories->where('date', $date)->sum('pivot.amount');
            });
            $ot[$date] = $otherInflows->where('date', $date)->sum('total_expected_amt');
        }

        // dd($otherInflows);

        // foreach ($dateRanges as $date) {
        //     // $invoices = Invoice::organizationWide()
        //     //     ->with(['histories' => function ($query) use ($date) {
        //     //         $query->whereDate('date', $date);
        //     //     }])
        //     //     ->get();

        //     $amount = 0;
        //     foreach ($invoices as $invoice) {
        //         foreach ($invoice->histories as $history) {
        //             $amount += $history->pivot->amount;
        //         }
        //     }
        //     $cashflow[$date] = $amount;
        // }

        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'ch', 'ot'));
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
