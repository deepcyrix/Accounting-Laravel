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
            ->orderBy('bank_account_id', 'asc')
            ->groupBy('bank_account_id', 'date')
            ->orderBy('date', 'asc')
            ->get();

        $balancesPerWeek = BankBalance::select(DB::raw('bank_account_id, YEAR(date) as year, WEEK(date) as week, MAX(date) as end_of_week, SUM(balance) as balance'))
            ->where('status', '=', 'confirmed')
            ->where('date', '>=', now()->subWeeks(25))
            ->groupBy('bank_account_id', 'year', 'week', 'balance')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        // dd($balancesPerWeek[0]);

        // $balancesPerWeek = DB::table('bank_balances')
        //     ->select('bank_account_id', DB::raw('YEAR(date) AS year'), DB::raw('WEEK(date) AS week'), DB::raw('MAX(balance) AS balance'))
        //     ->where('status', '=', 'confirmed')
        //     ->where('date', '>=', DB::raw('DATE_SUB(NOW(), INTERVAL 15 WEEK)'))
        //     ->groupBy('bank_account_id', DB::raw('YEAR(date)'), DB::raw('WEEK(date)'))
        //     ->orderBy('bank_account_id')
        //     ->orderBy('year')
        //     ->orderBy('week')
        //     ->get();
        

        $balancesPerMonth = DB::table('bank_balances')
            ->select('bank_account_id', DB::raw('LAST_DAY(date) as month_ending_date'), DB::raw('YEAR(date) as year'), DB::raw('SUM(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'month_ending_date', 'year')
            ->orderBy('year', 'asc')
            ->get();

        // $bankAccountId = 1;
        // $year = 2022;

        // // Get the end dates of each quarter for the given year
        // $endDates = getQuarterEndDates($year);

        // // Query the bank_balances table for the end-of-quarter balances
        // $balancesPerQuarter = array();
        // foreach ($endDates as $endDate) {
        //     $balance = BankBalance::where('bank_account_id', $bankAccountId)
        //         ->where('date', '<=', $endDate)
        //         ->orderBy('date', 'desc')
        //         ->first();
        //     $balancesPerQuarter[$endDate] = $balance ? $balance->balance : 0;
        // }

        $years = [2022, 2023];
        $quarter_end_dates = collect($years)
            ->flatMap(function ($year) {
                return getQuarterEndDates($year);
            })
            ->toArray();
        $balancesPerQuarter = BankBalance::select(
            'bank_account_id',
            'date',
            DB::raw('YEAR(date) as year'),
            DB::raw('QUARTER(date) as quarter'),
            DB::raw('MAX(balance) as balance')
        )
        ->whereIn('date', $quarter_end_dates)
        ->groupBy('bank_account_id', 'year', 'quarter', 'date')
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

        $beginningBalances = DB::table('bank_balances')
            ->select('bank_account_id', 'balance as beginning_balance', 'date')
            ->where('status', '=', 'beginning')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get()
            ->collect();

        $endingBalances = DB::table('bank_balances')
            ->select('bank_account_id', 'balance as ending_balance', 'date')
            ->where('status', '=', 'confirmed')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get()
            ->collect();

        $transactions = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('DATE(date) as date'), 
                DB::raw('SUM(withdrawal) as withdrawals'), 
                DB::raw('SUM(deposit) as deposits'))
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->groupBy('bank_account_id', 'date')
            ->get()
            ->collect();

        $results = collect();

        $transactions->each(function ($transaction) use ($beginningBalances, $endingBalances, $results) {
            $bankAccountId = $transaction->bank_account_id;
            $date = $transaction->date;

            $beginningBalance = $beginningBalances->where('bank_account_id', $bankAccountId)
                ->where('date', '<=', $date)
                ->first();

            $endingBalance = $endingBalances->where('bank_account_id', $bankAccountId)
                ->where('date', '<=', $date)
                ->first();

            $results->push([
                'bank_account_id' => $bankAccountId,
                'date' => $date,
                'beginning_balance' => $beginningBalance ? $beginningBalance->beginning_balance : 0,
                'ending_balance' => $endingBalance ? $endingBalance->ending_balance : 0,
                'withdrawals' => $transaction->withdrawals,
                'deposits' => $transaction->deposits,
            ]);
        });

        // dd($results);


        return view('deep.reports.cash-position.index', compact('balancesPerDay', 'balancesPerWeek', 'balancesPerMonth', 'balancesPerQuarter', 'balancesPerYear', 'results', 'years'));
    }
}
