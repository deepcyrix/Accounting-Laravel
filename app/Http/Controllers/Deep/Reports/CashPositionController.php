<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
        return view('deep.reports.cash-position.index');
    }

    public function daily(Request $request)
    {
        $balancesPerDay = DB::table('bank_balances')
            ->select('bank_account_id', 'date', 'status', DB::raw('MAX(balance) as balance'))
            ->whereIn('status', ['confirmed', 'beginning'])
            ->where('date', '>=', now()->subDays(30)->toDateString())
            ->orderBy('bank_account_id', 'asc')
            ->groupBy('bank_account_id', 'date', 'status')
            ->orderByRaw('FIELD(status, "confirmed", "running", "beginning")')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.daily')->with(compact('balancesPerDay'))->render(),
        ]);
    }

    public function weekly(Request $request)
    {
        $balancesPerWeek = BankBalance::select(DB::raw('bank_account_id, YEAR(date) as year, WEEK(date) as week, status, MAX(date) as end_of_week, MAX(balance) as balance'))
            ->where('date', '>=', now()->subWeeks(25))
            ->groupBy('bank_account_id', 'year', 'week', 'balance', 'status')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.weekly')->with(compact('balancesPerWeek'))->render(),
        ]);
    }

    public function monthly(Request $request)
    {
        $balancesPerMonth = DB::table('bank_balances')
            ->select('bank_account_id', DB::raw('LAST_DAY(date) as month_ending_date'), 'status', DB::raw('YEAR(date) as year'), DB::raw('MAX(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'status', 'month_ending_date', 'year')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.monthly')->with(compact('balancesPerMonth'))->render(),
        ]);
    }

    public function quarterly(Request $request)
    {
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

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.quarterly')->with(compact('balancesPerQuarter', 'years'))->render(),
        ]);
    }

    public function yearly(Request $request)
    {
        $balancesPerYear = DB::table('bank_balances')
            ->select('bank_account_id', 
                DB::raw('YEAR(date) as year'), 
                DB::raw('MAX(date) as year_ending_date'), 
                DB::raw('MAX(balance) as balance'))
            ->where('status', 'confirmed')
            ->groupBy('bank_account_id', 'year')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.yearly')->with(compact('balancesPerYear'))->render(),
        ]);
    }

    public function perbank(Request $request)
    {

        $date = now()->subDays(30)->format('Y-m-d');

        $perBankBalances = DB::table('bank_balances')
            ->select('bank_balances.bank_account_id', 'bank_balances.date', 
                DB::raw('MAX(CASE WHEN bank_balances.status = "beginning" THEN bank_balances.balance END) as beginning_balance'), 
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'), 
                DB::raw('SUM(bank_transactions.deposit) as deposits'))
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        // $beginningBalances = DB::table('bank_balances')
        //     ->select('bank_account_id', DB::raw('MAX(balance) as beginning_balance'), DB::raw('MAX(date) as date'))
        //     ->where('status', '=', 'beginning')
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->groupBy('bank_account_id')
        //     ->orderBy('date', 'desc')
        //     ->get()
        //     ->collect();

        // $endingBalances = DB::table('bank_balances')
        //     ->select('bank_account_id', DB::raw('MAX(balance) as ending_balance'), DB::raw('MAX(date) as date'))
        //     ->where('status', '=', 'confirmed')
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->groupBy('bank_account_id')
        //     ->orderBy('date', 'desc')
        //     ->get()
        //     ->collect();

        // $transactions = DB::table('bank_transactions')
        //     ->select('bank_account_id', DB::raw('DATE(date) as date'), 
        //         DB::raw('SUM(withdrawal) as withdrawals'), 
        //         DB::raw('SUM(deposit) as deposits'))
        //     ->where('date', '>=', Carbon::now()->subDays(30))
        //     ->groupBy('bank_account_id', 'date')
        //     ->get()
        //     ->collect();

        // $perBankBalances = collect();

        // $transactions->each(function ($transaction) use ($beginningBalances, $endingBalances, $perBankBalances) {
        //     $bankAccountId = $transaction->bank_account_id;
        //     $date = $transaction->date;

        //     $beginningBalance = $beginningBalances->where('bank_account_id', $bankAccountId)
        //         ->where('date', '<=', $date)
        //         ->first();

        //     $endingBalance = $endingBalances->where('bank_account_id', $bankAccountId)
        //         ->where('date', '<=', $date)
        //         ->first();

        //     $perBankBalances->push([
        //         'bank_account_id' => $bankAccountId,
        //         'date' => $date,
        //         'beginning_balance' => $beginningBalance ? $beginningBalance->beginning_balance : 0,
        //         'ending_balance' => $endingBalance ? $endingBalance->ending_balance : 0,
        //         'withdrawals' => $transaction->withdrawals,
        //         'deposits' => $transaction->deposits,
        //     ]);
        // });

        return response()->json([
          'html' => view('deep.reports.cash-position.summary.per-bank')->with(compact('perBankBalances'))->render(),
        ]);
    }
}
