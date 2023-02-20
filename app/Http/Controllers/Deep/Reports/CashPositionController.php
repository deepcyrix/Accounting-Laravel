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
        // $balancesPerDayByBank = DB::table('bank_transactions')
        //     ->join('bank_accounts', 'bank_transactions.bank_account_id', '=', 'bank_accounts.id')
        //     ->join('banks', 'bank_accounts.bank_id', '=', 'banks.id')
        //     ->select('bank_accounts.id as bank_account_id', 'banks.name as bank_name', DB::raw('date, SUM(balance) as ending_balance'))
        //     ->where('bank_accounts.bank_id', '=', $bankId)
        //     ->groupBy('bank_accounts.id', 'banks.name', 'date')
        //     ->get();

        // $balancesPerDayByBank = $balancesPerDayByBank->groupBy('bank_account_id');
        // foreach ($balancesPerDayByBank as $bankAccountId => $balances) {
        //     $bankAccount = BankAccount::find($bankAccountId);
        //     echo "Bank account: " . $bankAccount->bankFilter . "\n";
        //     foreach ($balances as $balance) {
        //         echo "Ending balance for " . $balance->date . ": " . $balance->ending_balance . "\n";
        //     }
        //     echo "\n";
        // }

        // $balancesPerDayByBank = DB::table('bank_transactions')
        //     ->select('bank_account_id', DB::raw('date, SUM(balance) as ending_balance'))
        //     ->groupBy('bank_account_id', 'date')
        //     ->get();

        // $endingBalances = DB::table('bank_transactions')
        //     ->select('bank_account_id', DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
        //     ->groupBy('bank_account_id')
        //     ->get();

    // dd($endingBalances);
    //$startOfWeek = Carbon::now()->startOfWeek();
//$endOfWeek = Carbon::now()->endOfWeek();

        $endingBalances = DB::table('bank_transactions')
            ->select('bank_account_id', 'date', DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'date')
            ->get();

        // $endingBalancesWeek = DB::table('bank_transactions')
        //     ->select('bank_account_id', DB::raw('YEARWEEK(`date`) as week'), DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
        //     ->groupBy('bank_account_id', 'week')
        //     ->get();

        $endingBalancesWeek = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('WEEK(`date`) as week'), DB::raw('YEAR(`date`) as year'), DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'year', 'week')
            ->get();

        $endingBalancesMonth = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('MONTH(`date`) as month'), DB::raw('YEAR(`date`) as year'), DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'year', 'month')
            ->get();

        $endingBalancesQtrYr = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('YEAR(date) as year'), DB::raw('QUARTER(date) as quarter'), DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'year', 'quarter')
            ->get();

        $endingBalancesYear = DB::table('bank_transactions')
            ->select('bank_account_id', DB::raw('YEAR(date) as year'), DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'year')
            ->get();

        // dd($endingBalancesWeek, $endingBalancesMonth, $endingBalancesQtrYr, $endingBalancesYear);

        // $bankAccounts = BankAccount::with('bank', 'accountType', 'transactions')
        //     ->where('organization_id', auth()->user()->organization_id)
        //     ->get();

        // $summary = [];
        // foreach ($bankAccounts as $bankAccount) {
        //     $accountSummary = [];
        //     foreach ($bankAccount->transactions as $transaction) {
        //         $date = $transaction->date->format('Y-m-d');

        //         if (!isset($accountSummary[$date])) {
        //             $accountSummary[$date] = $transaction->balance;
        //         } else {
        //             $accountSummary[$date] += $transaction->balance;
        //         }
        //     }
        //     $summary[$bankAccount->bankFilter] = $accountSummary;
        // }

        return view('deep.reports.cash-position.index', compact('endingBalances', 'endingBalancesWeek', 'endingBalancesMonth', 'endingBalancesQtrYr', 'endingBalancesYear'));
    }
}
