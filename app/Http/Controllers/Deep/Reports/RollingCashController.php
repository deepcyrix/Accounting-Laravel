<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Http\Request;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for ' . $organization->name],
        ];

        $daysBefore = daysBefore();
        $daysFromNow = daysFromNow();

        $bankBalances = BankBalance::organizationWide()
            ->whereIn('date', $daysBefore)
            ->where('organization_id', '=', $organization->id)
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();

        $lastBankBalanceTotal = $bankBalances->where('date', $daysFromNow[0])
            ->sum('balance');

        $invoices = Invoice::organizationWide()
            ->whereBetween('due_date', [$daysFromNow[0], end($daysFromNow)])
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->get();
        $invoicesByDueDate = $invoices->groupBy('due_date');
        $invoiceTotals = [];
        foreach ($daysFromNow as $dueDate) {
            $invoicesForDueDate = $invoicesByDueDate->get($dueDate);
            if ($invoicesForDueDate) {
                $invoiceTotals[$dueDate] = $invoicesForDueDate->sum('total');
            } else {
                $invoiceTotals[$dueDate] = 0;
            }
        }

        $otherInflows = OtherInflow::organizationWide()
        ->where('status', 'active')
        ->where(function ($query) use ($daysFromNow) {
            $query->whereBetween('expected_date', [$daysFromNow[0], end($daysFromNow)])
                  ->orWhere(function ($query) use ($daysFromNow) {
                      $query->whereNull('expected_date')
                            ->whereBetween('start_date', [$daysFromNow[0], end($daysFromNow)])
                            ->whereBetween('end_date', [$daysFromNow[0], end($daysFromNow)]);
                  });
        })
        ->get();
        // $otherInflows = OtherInflow::organizationWide()
        //     ->where('status', 'active')
        //     ->whereBetween('expected_date', [$daysFromNow[0], end($daysFromNow)])
        //     ->get();

        $otherInflowsByDueDate = $otherInflows->groupBy('expected_date');
        $otherInflowTotals = [];
        foreach ($daysFromNow as $dueDate) {
            $otherInflowsForDueDate = $otherInflowsByDueDate->get($dueDate);
            if ($otherInflowsForDueDate) {
                $otherInflowTotals[$dueDate] = $otherInflowsForDueDate->sum('expected_amt');
            } else {
                $otherInflowTotals[$dueDate] = 0;
            }
        }

        $paymentRequests = PaymentRequest::organizationWide()
            ->whereBetween('req_payment_date', [$daysFromNow[0], end($daysFromNow)])
            ->whereHas('statusFlags', function ($query) {
                $query->whereIn('name', ['Approved/Uploaded PDF', 'Closed']);
            })->get();

        $paymentRequestsByDueDate = $paymentRequests->groupBy('req_payment_date');
        $paymentRequestTotals = [];
        foreach ($daysFromNow as $dueDate) {
            $paymentRequestsForDueDate = $paymentRequestsByDueDate->get($dueDate);
            if ($paymentRequestsForDueDate) {
                $paymentRequestTotals[$dueDate] = $paymentRequestsForDueDate->sum('total_amt');
            } else {
                $paymentRequestTotals[$dueDate] = 0;
            }
        }

        // dd($paymentRequests, $daysFromNow);

        // $budgetAllocations = BudgetAllocation::organizationWide()
        //     ->whereBetween('approx_date', [$daysFromNow[0], end($daysFromNow)])
        //     ->whereIn('status', ['uploaded', 'submitted'])
        //     ->get();
        $budgetAllocations = BudgetAllocation::organizationWide()
            ->whereIn('status', ['uploaded', 'submitted'])
            ->where(function ($query) use ($daysFromNow) {
                $query->whereBetween('approx_date', [$daysFromNow[0], end($daysFromNow)])
                      ->orWhere(function ($query) use ($daysFromNow) {
                          $query->whereNull('approx_date')
                                ->where(function ($query) use ($daysFromNow) {
                                    $query->whereBetween('start_date', [$daysFromNow[0], end($daysFromNow)])
                                          ->orWhereBetween('end_date', [$daysFromNow[0], end($daysFromNow)]);
                                });
                      });
            })
            ->get();


        $budgetAllocationsByDueDate = $budgetAllocations->groupBy('approx_date');
        $budgetAllocationTotals = [];
        foreach ($daysFromNow as $dueDate) {
            $budgetAllocationsForDueDate = $budgetAllocationsByDueDate->get($dueDate);
            if ($budgetAllocationsForDueDate) {
                $budgetAllocationTotals[$dueDate] = $budgetAllocationsForDueDate->sum('total_amt');
            } else {
                $budgetAllocationTotals[$dueDate] = 0;
            }
        }

        $b2 = $lastBankBalanceTotal;
        $b3 = $invoiceTotals[$daysFromNow[0]];
        $b4 = $otherInflowTotals[$daysFromNow[0]];
        $b5 = $b2 + $b3 + $b4;
        $b6 = $paymentRequestTotals[$daysFromNow[0]];
        $b7 = $budgetAllocationTotals[$daysFromNow[0]];
        $b8 = $b5 - ($b6 + $b7);

        $rollingCash1 = [$b2, $b5, $b8];

        $c2 = $b8;
        $c3 = $invoiceTotals[$daysFromNow[1]];
        $c4 = $otherInflowTotals[$daysFromNow[1]];
        $c5 = $c2 + $c3 + $c4;
        $c6 = $paymentRequestTotals[$daysFromNow[1]];
        $c7 = $budgetAllocationTotals[$daysFromNow[1]];
        $c8 = $c5 - ($c6 + $c7);

        $rollingCash2 = [$c2, $c5, $c8];

        $d2 = $c8;
        $d3 = $invoiceTotals[$daysFromNow[2]];
        $d4 = $otherInflowTotals[$daysFromNow[2]];
        $d5 = $d2 + $d3 + $d4;
        $d6 = $paymentRequestTotals[$daysFromNow[2]];
        $d7 = $budgetAllocationTotals[$daysFromNow[2]];
        $d8 = $d5 - ($d6 + $d7);

        $rollingCash3 = [$d2, $d5, $d8];

        $e2 = $d8;
        $e3 = $invoiceTotals[$daysFromNow[3]];
        $e4 = $otherInflowTotals[$daysFromNow[3]];
        $e5 = $e2 + $e3 + $e4;
        $e6 = $paymentRequestTotals[$daysFromNow[3]];
        $e7 = $budgetAllocationTotals[$daysFromNow[3]];
        $e8 = $e5 - ($e6 + $e7);

        $rollingCash4 = [$e2, $e5, $e8];

        $f2 = $e8;
        $f3 = $invoiceTotals[$daysFromNow[4]];
        $f4 = $otherInflowTotals[$daysFromNow[4]];
        $f5 = $f2 + $f3 + $f4;
        $f6 = $paymentRequestTotals[$daysFromNow[4]];
        $f7 = $budgetAllocationTotals[$daysFromNow[4]];
        $f8 = $f5 - ($f6 + $f7);

        $rollingCash5 = [$f2, $f5, $f8];

        return view('deep.reports.rolling-cash.daily', compact('breadcrumbs', 'daysBefore', 'daysFromNow', 'organization', 'bankBalances', 'invoices', 'invoiceTotals', 'otherInflows', 'otherInflowTotals', 'paymentRequests', 'paymentRequestTotals', 'budgetAllocations', 'budgetAllocationTotals', 'rollingCash1', 'rollingCash2', 'rollingCash3', 'rollingCash4', 'rollingCash5'));
    }

    public function viewing(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Reports'],
            ['name'=>'Rolling Cash Flow Forecast Report for GFTG Property Holdings Corporation'],
        ];

        return view('deep.reports.forda-screenshots.rcff-daily', compact('breadcrumbs'));
    }
}
