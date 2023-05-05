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

        $rangeBefore = daysBefore();
        $rangeFromNow = daysFromNow();
        $title = 'Daily Rolling Cash Flow Forecast';
        if ($request->rcf_type) {
            switch($request->rcf_type) {
                case 'weekly':
                    $rangeBefore = weeksBefore();
                    $rangeFromNow = weeksFromNow();
                    $title = 'Weekly Rolling Cash Flow Forecast';
                    break;
                case 'monthly':
                    $rangeBefore = monthsBefore(5);
                    $rangeFromNow = monthsFromNow();
                    $title = 'Monthly Rolling Cash Flow Forecast';
                    break;
                case 'quarterly':
                    $rangeBefore = quartersBefore(5);
                    $rangeFromNow = quartersFromNow();
                    $title = 'Quarterly Rolling Cash Flow Forecast';
                    break;
                case 'yearly':
                    $rangeBefore = yearsBefore();
                    $rangeFromNow = yearsFromNow();
                    $title = 'Yearly Rolling Cash Flow Forecast';
                    break;
                default:
                    break;
            }
        }

        $latestDate = BankBalance::organizationWide()
            ->where('organization_id', '=', $organization->id)
            ->where('status', '=', 'confirmed')
            ->max('date');

        $bankBalances = BankBalance::organizationWide()
            ->where(function ($query) use ($rangeBefore, $latestDate) {
                $query->whereIn('date', $rangeBefore)
                    ->orWhere('date', $latestDate);
            })
            ->where('organization_id', '=', $organization->id)
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();

        $lastBankBalanceTotal = $bankBalances->where('date', $latestDate)->first()->balance;

        $invoices = Invoice::organizationWide()
            ->whereBetween('due_date', [$rangeFromNow[0], end($rangeFromNow)])
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->get();
        $invoicesByDueDate = $invoices->groupBy('due_date');
        $invoiceTotals = [];
        foreach ($rangeFromNow as $dueDate) {
            $invoicesForDueDate = $invoicesByDueDate->get($dueDate);
            if ($invoicesForDueDate) {
                $invoiceTotals[$dueDate] = $invoicesForDueDate->sum('total');
            } else {
                $invoiceTotals[$dueDate] = 0;
            }
        }

        $otherInflows = OtherInflow::organizationWide()
        ->where('status', 'active')
        ->where(function ($query) use ($rangeFromNow) {
            $query->whereBetween('expected_date', [$rangeFromNow[0], end($rangeFromNow)])
                  ->orWhere(function ($query) use ($rangeFromNow) {
                      $query->whereNull('expected_date')
                            ->whereBetween('start_date', [$rangeFromNow[0], end($rangeFromNow)])
                            ->whereBetween('end_date', [$rangeFromNow[0], end($rangeFromNow)]);
                  });
        })
        ->get();

        $otherInflowsByDueDate = $otherInflows->groupBy('expected_date');
        $otherInflowTotals = [];
        foreach ($rangeFromNow as $dueDate) {
            $otherInflowsForDueDate = $otherInflowsByDueDate->get($dueDate);
            if ($otherInflowsForDueDate) {
                $otherInflowTotals[$dueDate] = $otherInflowsForDueDate->sum('expected_amt');
            } else {
                $otherInflowTotals[$dueDate] = 0;
            }
        }

        $paymentRequests = PaymentRequest::organizationWide()
            ->whereBetween('req_payment_date', [$rangeFromNow[0], end($rangeFromNow)])
            ->whereHas('statusFlags', function ($query) {
                $query->whereIn('name', ['Approved/Uploaded PDF', 'Closed']);
            })->get();

        $paymentRequestsByDueDate = $paymentRequests->groupBy('req_payment_date');
        $paymentRequestTotals = [];
        foreach ($rangeFromNow as $dueDate) {
            $paymentRequestsForDueDate = $paymentRequestsByDueDate->get($dueDate);
            if ($paymentRequestsForDueDate) {
                $paymentRequestTotals[$dueDate] = $paymentRequestsForDueDate->sum('total_amt');
            } else {
                $paymentRequestTotals[$dueDate] = 0;
            }
        }

        $budgetAllocations = BudgetAllocation::organizationWide()
            ->whereIn('status', ['uploaded', 'submitted'])
            ->where(function ($query) use ($rangeFromNow) {
                $query->whereBetween('approx_date', [$rangeFromNow[0], end($rangeFromNow)])
                      ->orWhere(function ($query) use ($rangeFromNow) {
                          $query->whereNull('approx_date')
                                ->where(function ($query) use ($rangeFromNow) {
                                    $query->whereBetween('start_date', [$rangeFromNow[0], end($rangeFromNow)])
                                          ->orWhereBetween('end_date', [$rangeFromNow[0], end($rangeFromNow)]);
                                });
                      });
            })
            ->get();

        $budgetAllocationsByDueDate = $budgetAllocations->groupBy('approx_date');
        $budgetAllocationTotals = [];
        foreach ($rangeFromNow as $dueDate) {
            $budgetAllocationsForDueDate = $budgetAllocationsByDueDate->get($dueDate);
            if ($budgetAllocationsForDueDate) {
                $budgetAllocationTotals[$dueDate] = $budgetAllocationsForDueDate->sum('total_amt');
            } else {
                $budgetAllocationTotals[$dueDate] = 0;
            }
        }

        $b2 = $lastBankBalanceTotal;
        $b3 = $invoiceTotals[$rangeFromNow[0]];
        $b4 = $otherInflowTotals[$rangeFromNow[0]];
        $b5 = $b2 + $b3 + $b4;
        $b6 = $paymentRequestTotals[$rangeFromNow[0]];
        $b7 = $budgetAllocationTotals[$rangeFromNow[0]];
        $b67 = $b6 + $b7;
        $b8 = $b5 - $b67;

        $rollingCash1 = [$b2, $b5, $b8, $b67];

        $c2 = $b8;
        $c3 = $invoiceTotals[$rangeFromNow[1]];
        $c4 = $otherInflowTotals[$rangeFromNow[1]];
        $c5 = $c2 + $c3 + $c4;
        $c6 = $paymentRequestTotals[$rangeFromNow[1]];
        $c7 = $budgetAllocationTotals[$rangeFromNow[1]];
        $c67 = $c6 + $c7;
        $c8 = $c5 - $c67;

        $rollingCash2 = [$c2, $c5, $c8, $c67];

        $d2 = $c8;
        $d3 = $invoiceTotals[$rangeFromNow[2]];
        $d4 = $otherInflowTotals[$rangeFromNow[2]];
        $d5 = $d2 + $d3 + $d4;
        $d6 = $paymentRequestTotals[$rangeFromNow[2]];
        $d7 = $budgetAllocationTotals[$rangeFromNow[2]];
        $d67 = $d6 + $d7;
        $d8 = $d5 - $d67;

        $rollingCash3 = [$d2, $d5, $d8, $d67];

        $e2 = $d8;
        $e3 = $invoiceTotals[$rangeFromNow[3]];
        $e4 = $otherInflowTotals[$rangeFromNow[3]];
        $e5 = $e2 + $e3 + $e4;
        $e6 = $paymentRequestTotals[$rangeFromNow[3]];
        $e7 = $budgetAllocationTotals[$rangeFromNow[3]];
        $e67 = $e6 + $e7;
        $e8 = $e5 - $e67;

        $rollingCash4 = [$e2, $e5, $e8, $e67];

        $f2 = $e8;
        $f3 = $invoiceTotals[$rangeFromNow[4]];
        $f4 = $otherInflowTotals[$rangeFromNow[4]];
        $f5 = $f2 + $f3 + $f4;
        $f6 = $paymentRequestTotals[$rangeFromNow[4]];
        $f7 = $budgetAllocationTotals[$rangeFromNow[4]];
        $f67 = $f6 + $f7;
        $f8 = $f5 - $f67;

        $rollingCash5 = [$f2, $f5, $f8, $f67];

        return view('deep.reports.rolling-cash', compact('breadcrumbs', 'rangeBefore', 'rangeFromNow', 'title', 'organization', 'bankBalances', 'invoices', 'invoiceTotals', 'otherInflows', 'otherInflowTotals', 'paymentRequests', 'paymentRequestTotals', 'budgetAllocations', 'budgetAllocationTotals', 'rollingCash1', 'rollingCash2', 'rollingCash3', 'rollingCash4', 'rollingCash5'));
    }

    public function weekly(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for ' . $organization->name],
        ];

        $weeksBefore = weeksBefore();
        $weeksFromNow = weeksFromNow();
        dd($weeksBefore, $weeksFromNow);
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
