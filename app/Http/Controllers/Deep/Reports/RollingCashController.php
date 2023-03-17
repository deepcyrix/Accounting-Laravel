<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;

        $latestBalances = DB::table('bank_balances as bb1')
            ->selectRaw('MAX(bb1.date) as latest_date, bb1.bank_account_id')
            ->where('bb1.status', '=', 'confirmed')
            ->groupBy('bb1.bank_account_id');

        $bankBalances = DB::table('bank_balances as bb2')
            ->joinSub($latestBalances, 'latest_balances', function ($join) {
                $join->on('bb2.bank_account_id', '=', 'latest_balances.bank_account_id')
                     ->on('bb2.date', '=', 'latest_balances.latest_date');
            })
            ->where('bb2.status', '=', 'confirmed')
            ->orderBy('bb2.balance', 'desc')
            ->select('bb2.*')
            ->get();

        if(request()->has('daterange')){
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

            $latestBalances = DB::table('bank_balances as bb1')
                ->selectRaw('MAX(bb1.date) as latest_date, bb1.bank_account_id')
                ->where('bb1.status', '=', 'confirmed')
                ->whereBetween('bb1.date', [$startDate, $endDate])
                ->groupBy('bb1.bank_account_id');

            $bankBalances = DB::table('bank_balances as bb2')
                ->joinSub($latestBalances, 'latest_balances', function ($join) {
                    $join->on('bb2.bank_account_id', '=', 'latest_balances.bank_account_id')
                            ->on('bb2.date', '=', 'latest_balances.latest_date');
                })
                ->where('bb2.status', '=', 'confirmed')
                ->whereBetween('bb2.date', [$startDate, $endDate])
                ->orderBy('bb2.balance', 'desc')
                ->select('bb2.*')
                ->get();
        }

        $invoices = DB::table('invoices')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->where(function ($query) {
                $query->where('due_date', '<=', now()->format('Y-m-d'))
                    ->orWhere('due_date', '>', now()->format('Y-m-d'));
            })->get();

        $otherInflows = DB::table('other_inflows')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->where('expected_date', '<=', now()->format('Y-m-d'))
                    ->orWhere('expected_date', '>', now()->format('Y-m-d'));
            })->get();

        $paymentRequests = DB::table('payment_requests')
            ->where(function($query) {
                $query->where('request_date', '<=', date('Y-m-d'))
                    ->whereIn('status', ['release', 'approved']);
            })->get();

        $budgetAllocations = DB::table('budget_allocations')
            ->where(function($query) {
                $query->where('request_date', '<=', date('Y-m-d'))
                    ->whereIn('status', ['uploaded', 'submitted']);
            })->get();

        $bankBalanceAmt = $bankBalances->sum('balance');
        $invoiceBalanceAmt = $invoices->sum('balance');
        $otherInflowAmt = $otherInflows->sum('expected_amt');
        $availableCashAmt = floatval($invoices->sum('balance')) + floatval($otherInflows->sum('expected_amt'));
        $paymentRequestAmt = $paymentRequests->sum('total_amt');
        $budgetAllocationAmt = $budgetAllocations->sum('total_amt');
        $disbursementAmt = floatval($paymentRequestAmt) + floatval($budgetAllocationAmt);
        $forecastAmt = floatval($availableCashAmt) - floatval($disbursementAmt);

        // dd($paymentRequests, $budgetAllocations);

        return view('deep.reports.rolling-cash-forecast', compact('org', 'bankBalances', 'invoices', 'otherInflows', 'paymentRequests', 'budgetAllocations', 'bankBalanceAmt', 'invoiceBalanceAmt', 'otherInflowAmt', 'availableCashAmt', 'paymentRequestAmt', 'budgetAllocationAmt', 'forecastAmt'));
    }

    public function viewing(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Reports'],
            ['name'=>'Rolling Cash Flow Forecast Report for ' . $org->name],
        ];

        return view('deep.reports.forda-screenshots.rcff-daily', compact('breadcrumbs'));
    }
}
