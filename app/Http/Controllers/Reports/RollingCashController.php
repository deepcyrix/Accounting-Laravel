<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Policies\RollingCashPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', RollingCashPolicy::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for ' . $organization->name],
        ];

        $reportDate = $request->reportDate ?
            date('Y-m-d', strtotime($request->reportDate)) : date('Y-m-d');

        $titleRange = $this->getTitleRange($reportDate, $request->rcf_type);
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
            // ->where('status', '=', 'confirmed')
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
        $invoices = Invoice::organizationWide()
            ->where('due_date', '<=', end($rangeFromNow))
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->get();
        $invoicesByDueDate = $invoices;
        $invoiceTotals = [];
        $date = $reportDate;
        foreach ($rangeFromNow as $index => $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay();
                $date = $date->toDateString();
            }
            $invoicesForDueDate = $invoicesByDueDate->whereIn('due_date', generateDateRange($date, $dueDate));
            if ($index == 0) {
                $invoicesForDueDate = $invoicesByDueDate->where('due_date', '<=', $dueDate);
            }
            if ($invoicesForDueDate) {
                $invoiceTotals[$dueDate] = $invoicesForDueDate->sum('total');
            } else {
                $invoiceTotals[$dueDate] = 0;
            }
            $date = $dueDate;
        }

        $otherInflows = OtherInflow::organizationWide()
        ->where('status', 'active')
        ->where(function ($query) use ($reportDate, $rangeFromNow) {
            $query->where('expected_date', '<=', end($rangeFromNow));
        })
        ->orderBy('expected_date')
        ->get();
        $otherInflowsByDueDate = $otherInflows;
        $otherInflowTotals = [];
        $date = $reportDate;
        foreach ($rangeFromNow as $index => $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay();
                $date = $date->toDateString();
            }
            $otherInflowsForDueDate = $otherInflowsByDueDate
                                        ->whereIn('expected_date', generateDateRange($date, $dueDate));
            if ($index == 0) {
                $otherInflowsForDueDate = $otherInflowsByDueDate->where('expected_date', '<=', $dueDate);
            }

            if ($otherInflowsForDueDate) {
                $otherInflowTotals[$dueDate] = $otherInflowsForDueDate->sum('total_expected_amt');
            } else {
                $otherInflowTotals[$dueDate] = 0;
            }
            $date = $dueDate;
        }

        $paymentRequests = collect();
        $eloPaymentRequests = PaymentRequest::organizationWide()
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('statusFlags', function ($query) {
                $query->whereIn('name', ['Approved/Uploaded PDF', 'Closed']);
            })
            ->orderBy('req_payment_date')
            ->get();
        foreach ($eloPaymentRequests as $pr) {
            if ($pr->currentStatus()->name != 'Closed') {
                $paymentRequests->push($pr);
            }
        }

        $paymentRequestsByDueDate = $paymentRequests;
        $paymentRequestTotals = [];
        $date = $reportDate;
        foreach ($rangeFromNow as $index=> $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay();
                $date = $date->toDateString();
            }
            $paymentRequestsForDueDate = $paymentRequestsByDueDate->whereIn('req_payment_date', generateDateRange($date, $dueDate));
            if ($index == 0) {
                $paymentRequestsForDueDate = $paymentRequestsByDueDate->where('req_payment_date', '<=', $dueDate);
            }
            if ($paymentRequestsForDueDate) {
                $paymentRequestTotals[$dueDate] = $paymentRequestsForDueDate->sum('total_amt');
            } else {
                $paymentRequestTotals[$dueDate] = 0;
            }
            $date = $dueDate;
        }

        $budgetAllocations = BudgetAllocation::organizationWide()
            ->whereIn('status', ['uploaded', 'submitted', 'processed', 'active'])
            ->where(function ($query) use ($reportDate, $rangeFromNow) {
                $query->where('approx_date', '<=', end($rangeFromNow));
            })
            ->orderBy('approx_date')
            ->get();

        $budgetAllocationsByDueDate = $budgetAllocations;
        $budgetAllocationTotals = [];
        $date = $reportDate;
        foreach ($rangeFromNow as $index => $dueDate) {
            if ($index != 0) {
                $date = Carbon::parse($date)->addDay();
                $date = $date->toDateString();
            }
            $budgetAllocationsForDueDate = $budgetAllocationsByDueDate->whereIn('approx_date', generateDateRange($date, $dueDate));
            if ($index == 0) {
                $budgetAllocationsForDueDate = $budgetAllocationsByDueDate->where('approx_date', '<=', $dueDate);
            }
            if ($budgetAllocationsForDueDate) {
                $budgetAllocationTotals[$dueDate] = $budgetAllocationsForDueDate->sum('total_amt');
            } else {
                $budgetAllocationTotals[$dueDate] = 0;
            }
            $date = $dueDate;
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

        // return view('reports.rolling-cash', compact('breadcrumbs', 'rangeBefore', 'rangeFromNow', 'title', 'organization', 'bankBalances', 'invoices', 'invoiceTotals', 'otherInflows', 'otherInflowTotals', 'paymentRequests', 'paymentRequestTotals', 'budgetAllocations', 'budgetAllocationTotals', 'rollingCash1', 'rollingCash2', 'rollingCash3', 'rollingCash4', 'rollingCash5', 'bankAccounts'));
        return view('reports.rolling-cash.index', compact('breadcrumbs', 'rangeBefore', 'rangeFromNow', 'title', 'organization', 'bankBalances', 'invoices', 'invoiceTotals', 'otherInflows', 'otherInflowTotals', 'paymentRequests', 'paymentRequestTotals', 'budgetAllocations', 'budgetAllocationTotals', 'rollingCash1', 'rollingCash2', 'rollingCash3', 'rollingCash4', 'rollingCash5', 'bankAccounts'));
    }

    public function getTitleRange($date, $type)
    {
        switch($type) {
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
            case 'yearly':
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
}
