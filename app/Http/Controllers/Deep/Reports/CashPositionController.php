<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DB;

class CashPositionController extends Controller
{
    public function index()
    {

        $latestAcct = BankAccount::organizationWide()->latest()->first();
        if(!$latestAcct){
            return redirect()->route('deep.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        $balancesPerDay = DB::table('bank_balances')
            ->select('bank_account_id', 'date', DB::raw('SUM(balance) as balance'))
            ->where('status', 'confirmed')
            ->where('date', '>=', now()->subDays(30)->toDateString())
            ->groupBy('bank_account_id', 'date')
            ->orderBy('date', 'asc')
            ->get();

        $balancesPerWeek = DB::table('bank_balances')
            ->select('bank_account_id', DB::raw('YEAR(date) AS year'), DB::raw('WEEK(date) AS week'), DB::raw('MAX(balance) AS balance'))
            ->where('status', '=', 'confirmed')
            ->where('date', '>=', DB::raw('DATE_SUB(NOW(), INTERVAL 15 WEEK)'))
            ->groupBy('bank_account_id', DB::raw('YEAR(date)'), DB::raw('WEEK(date)'))
            ->orderBy('bank_account_id')
            ->orderBy('year')
            ->orderBy('week')
            ->get();
        // dd($balancesPerWeek->where('year', 2022)->count());
        // $balancesPerWeek = DB::table('bank_balances')
        //         ->select('bank_account_id', DB::raw('YEAR(date) AS year'), DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY) AS week_ending_date'), 'balance')
        //         ->where('status', '=', 'confirmed')
        //         ->whereIn('date', function ($query) {
        //             $query->select(DB::raw('MAX(date)'))
        //                   ->from('bank_balances')
        //                   ->where('status', '=', 'confirmed')
        //                   ->groupBy('bank_account_id', DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY)'));
        //         })
        //         ->orderBy('bank_account_id')
        //         ->orderBy('year')
        //         ->orderBy('week_ending_date')
        //         ->get();

        // $balancesPerWeek = DB::table('bank_balances')
        //         ->select('bank_account_id', DB::raw('YEAR(date) AS year'), DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY) AS week_ending_date'), 'balance')
        //         ->where('status', '=', 'confirmed')
        //         ->whereIn('date', function ($query) {
        //             $query->select(DB::raw('MAX(date)'))
        //                   ->from('bank_balances')
        //                   ->where('status', '=', 'confirmed')
        //                   ->where('date', '>=', DB::raw('DATE_SUB(NOW(), INTERVAL 15 WEEK)'))
        //                   ->groupBy('bank_account_id', DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY)'));
        //         })
        //         ->orderBy('bank_account_id')
        //         ->orderBy('year')
        //         ->orderBy('week_ending_date')
        //         ->get();


        // $balancesPerWeek = DB::table('bank_balances')
        //     ->select('bank_account_id', DB::raw('DATE_SUB(date, INTERVAL (WEEKDAY(date) + 1) % 7 DAY) as week_ending_date'), DB::raw('YEAR(date) as year'), DB::raw('SUM(balance) as balance'))
        //     ->where('status', 'confirmed')
        //     ->where('date', '>=', now()->subMonths(3)->toDateString())
        //     ->groupBy('bank_account_id', 'week_ending_date', 'year')
        //     ->orderBy('week_ending_date', 'asc')
        //     ->get();

        $balancesPerMonth = DB::table('bank_balances')
            ->select('bank_account_id', DB::raw('LAST_DAY(date) as month_ending_date'), DB::raw('YEAR(date) as year'), DB::raw('SUM(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'month_ending_date', 'year')
            ->orderBy('year', 'asc')
            ->get();

        $balancesPerQuarter = DB::table('bank_balances')
            ->select('bank_account_id', 
                DB::raw('CONCAT(YEAR(date), "-", QUARTER(date)) as qtr_ending_date'), 
                DB::raw('YEAR(date) as year'),
                DB::raw('MAX(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'qtr_ending_date', 'year')
            ->orderBy('qtr_ending_date', 'asc')
            ->get();

        $balancesPerQuarter = DB::table('bank_balances')
            ->select('bank_account_id', 
                DB::raw('CONCAT(YEAR(date), "-", QUARTER(date)) as qtr_ending_date'), 
                DB::raw('YEAR(date) as year'),
                DB::raw('MAX(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'qtr_ending_date', 'year')
            ->orderBy('qtr_ending_date', 'asc')
            ->get();


        $balancesPerYear = DB::table('bank_balances')
            ->select('bank_account_id', 
                DB::raw('YEAR(date) as year'), 
                DB::raw('MAX(date) as year_ending_date'), 
                DB::raw('MAX(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'year')
            ->orderBy('year', 'asc')
            ->get();

        // $thirtyDaysAgo = now()->subDays(30)->toDateString();
        // $results = DB::table('bank_balances as bb')
        //     ->select('bb.bank_account_id',
        //         DB::raw("SUM(CASE WHEN bb.status = 'beginning' THEN bb.balance ELSE 0 END) as beginning_balance"),
        //         DB::raw("SUM(CASE WHEN bb.status = 'confirmed' THEN bb.balance ELSE 0 END) as ending_balance"),
        //         DB::raw("SUM(CASE WHEN bt.date >= '$thirtyDaysAgo' THEN bt.withdrawal ELSE 0 END) as withdrawals"),
        //         DB::raw("SUM(CASE WHEN bt.date >= '$thirtyDaysAgo' THEN bt.deposit ELSE 0 END) as deposits")
        //     )
        //     ->leftJoin('bank_transactions as bt', function ($join) {
        //         $join->on('bb.bank_account_id', '=', 'bt.bank_account_id')
        //             ->where('bt.date', '>=', DB::raw('DATE_SUB(bb.date, INTERVAL 30 DAY)'));
        //             // ->where(function ($query) {
        //             //     $query->where('bt.status', '=', 'approved')
        //             //         ->orWhereNull('bt.status');
        //             // });
        //     })
        //     ->groupBy('bb.bank_account_id')
        //     ->get();
        // dd($results);

        // $beginningBalances = DB::table('bank_balances')
        //     ->select('bank_account_id', 'balance as beginning_balance')
        //     ->where('status', '=', 'beginning')
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->orderBy('date', 'desc')
        //     ->get();

        // $endingBalances = DB::table('bank_balances')
        //     ->select('bank_account_id', 'balance as ending_balance')
        //     ->where('status', '=', 'confirmed')
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->orderBy('date', 'desc')
        //     ->get();

        // $transactions = DB::table('bank_transactions')
        //     ->select('bank_account_id', DB::raw('DATE(date) as date'), 
        //         DB::raw('SUM(withdrawal) as withdrawals'), 
        //         DB::raw('SUM(deposit) as deposits'))
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->groupBy('bank_account_id', 'date')
        //     ->get();

        // $results = [];

        // foreach ($transactions as $transaction) {
        //     $bankAccountId = $transaction->bank_account_id;
        //     $date = $transaction->date;

        //     $beginningBalance = $beginningBalances->where('bank_account_id', $bankAccountId)
        //         ->where('date', '<=', $date)
        //         ->first();

        //     $endingBalance = $endingBalances->where('bank_account_id', $bankAccountId)
        //         ->where('date', '<=', $date)
        //         ->first();

        //     $results[] = [
        //         'bank_account_id' => $bankAccountId,
        //         'date' => $date,
        //         'beginning_balance' => $beginningBalance ? $beginningBalance->beginning_balance : 0,
        //         'ending_balance' => $endingBalance ? $endingBalance->ending_balance : 0,
        //         'withdrawals' => $transaction->withdrawals,
        //         'deposits' => $transaction->deposits,
        //     ];
        // }

        // dd($results);

        $beginningBalances = DB::table('bank_balances')
            ->select('bank_account_id', 'balance as beginning_balance', 'date')
            ->where('status', '=', 'beginning')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        $endingBalances = DB::table('bank_balances')
            ->select('bank_account_id', 'balance as ending_balance', 'date')
            ->where('status', '=', 'confirmed')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        $transactions = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('DATE(date) as date'), 
                DB::raw('SUM(withdrawal) as withdrawals'), 
                DB::raw('SUM(deposit) as deposits'))
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->groupBy('bank_account_id', 'date')
            ->get();

        $results = [];

        foreach ($transactions as $transaction) {
            $bankAccountId = $transaction->bank_account_id;
            $date = $transaction->date;

            $beginningBalance = $beginningBalances->where('bank_account_id', $bankAccountId)
                ->where('date', '<=', $date)
                ->first();

            $endingBalance = $endingBalances->where('bank_account_id', $bankAccountId)
                ->where('date', '<=', $date)
                ->first();

            $results[] = [
                'bank_account_id' => $bankAccountId,
                'date' => $date,
                'beginning_balance' => $beginningBalance ? $beginningBalance->beginning_balance : 0,
                'ending_balance' => $endingBalance ? $endingBalance->ending_balance : 0,
                'withdrawals' => $transaction->withdrawals,
                'deposits' => $transaction->deposits,
            ];
        }
        // dd($results);


        return view('deep.reports.cash-position.index', compact('balancesPerDay', 'balancesPerWeek', 'balancesPerMonth', 'balancesPerQuarter', 'balancesPerYear', 'results'));
    }
}
