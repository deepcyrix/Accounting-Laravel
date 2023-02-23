<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Http\Controllers\Controller;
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
                ->select('bank_account_id', DB::raw('YEAR(date) AS year'), DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY) AS week_ending_date'), 'balance')
                ->where('status', '=', 'confirmed')
                ->whereIn('date', function ($query) {
                    $query->select(DB::raw('MAX(date)'))
                          ->from('bank_balances')
                          ->where('status', '=', 'confirmed')
                          ->groupBy('bank_account_id', DB::raw('DATE_ADD(date, INTERVAL (7-DAYOFWEEK(date)) DAY)'));
                })
                ->orderBy('bank_account_id')
                ->orderBy('year')
                ->orderBy('week_ending_date')
                ->get();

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

        return view('deep.reports.cash-position.index', compact('balancesPerDay', 'balancesPerWeek', 'balancesPerMonth', 'balancesPerQuarter', 'balancesPerYear'));
    }
}
