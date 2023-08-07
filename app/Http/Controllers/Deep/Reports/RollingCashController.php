<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Policies\RollingCashPolicy;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        // $rangeBefore = daysBefore(5, $reportDate);
        // $rangeFromNow = daysFromNow(5, $reportDate);

        $title = 'Daily Rolling Cash Flow Forecast';
        // if ($request->rcf_type) {
            switch($request->rcf_type) {
                case 'weekly':
                    $rangeBefore = weeksBefore(5, $reportDate);
                    $rangeFromNow = weeksFromNow(5, $reportDate);
                    $title = 'Weekly Rolling Cash Flow Forecast';
                    break;
                case 'monthly':
                    $rangeBefore = monthsBefore(5, $reportDate);
                    $rangeFromNow = monthsFromNow(5, $reportDate);
                    $title = 'Monthly Rolling Cash Flow Forecast';
                    break;
                case 'quarterly':
                    $rangeBefore = quartersBefore(4, $reportDate);
                    $rangeFromNow = quartersFromNow(4, $reportDate);
                    $title = 'Quarterly Rolling Cash Flow Forecast';
                    break;
                case 'yearly':
                    $rangeBefore = yearsBefore(4, $reportDate);
                    $rangeFromNow = yearsFromNow(4, $reportDate);
                    $title = 'Yearly Rolling Cash Flow Forecast';
                    break;
                default:
                    $rangeBefore = daysBefore(5, $reportDate);
                    $rangeFromNow = daysFromNow(5, $reportDate);
                    $title = 'Daily Rolling Cash Flow Forecast';
                    break;
            }
        //}
        if (request()->reportDate) {
            $latestDate = $reportDate;
        } else {
            $latestDate = BankBalance::organizationWide()
            ->where('status', '=', 'confirmed')
            ->max('date');
        }

        $bankAccounts = BankAccount::organizationWide()->get();

        $bankBalances = BankBalance::organizationWide()
            ->where(function ($query) use ($rangeBefore, $latestDate) {
                $query->whereIn('date', $rangeBefore)
                    ->orWhere('date','<', $latestDate);
            })
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();

        //$balanceSum += $account->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()->balance;
        $balanceSum = 0;
        foreach ($bankAccounts as $account) {
            $latestBalance = $account->balances()
                ->where('date', '<=', $latestDate)
                ->where('status', 'confirmed')
                ->latest('date')
                ->first();

            if ($latestBalance) {
                $balanceSum += $latestBalance->balance;
            }
        }

        $lastBankBalanceTotal = $balanceSum;
        // $lastBankBalanceTotal = $bankBalances->first()->balance;
        // dd($lastBankBalance, $latestDate);
        // // $lastBankBalanceTotal = 0;
        // if($lastBankBalance){
        //     $lastBankBalanceTotal = $lastBankBalance->balance;
        // }
        // dd($latestDate, $lastBankBalance);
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
            $query->whereBetween('expected_date', [$rangeFromNow[0], end($rangeFromNow)]);
        })
        ->get();

        $otherInflowsByDueDate = $otherInflows;
        $otherInflowTotals = [];
        $excludedDates = $rangeFromNow; // Initialize an array to hold excluded dates
        foreach ($rangeFromNow as $index => $dueDate) {
            
            //$otherInflowsForDueDate = $otherInflowsByDueDate->get($dueDate);
            // Get the inflows for the current due date that have expected_date less than $dueDate
            $date = Carbon::parse('2023-08-04')->addDay();
            $date2 = Carbon::parse('2023-08-11')->addDay();

            $otherInflowsForDueDate = $otherInflowsByDueDate->whereBetween('expected_date', [$date,$date2])
                                        ->where('expected_date','<=',$dueDate);
            if($index == 2){
                dd($index,$excludedDates,$otherInflowsForDueDate);
            }
            
            if ($otherInflowsForDueDate) {
                $otherInflowTotals[$dueDate] = $otherInflowsForDueDate->sum('total_expected_amt');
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
            ->whereIn('status', ['uploaded', 'submitted','processed','active'])
            ->where(function ($query) use ($rangeFromNow) {
                $query->whereBetween('approx_date', [$rangeFromNow[0], end($rangeFromNow)]);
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

        return view('portal.reports.rolling-cash', compact('breadcrumbs', 'rangeBefore', 'rangeFromNow', 'title', 'organization', 'bankBalances', 'invoices', 'invoiceTotals', 'otherInflows', 'otherInflowTotals', 'paymentRequests', 'paymentRequestTotals', 'budgetAllocations', 'budgetAllocationTotals', 'rollingCash1', 'rollingCash2', 'rollingCash3', 'rollingCash4', 'rollingCash5','bankAccounts'));
    }
}
