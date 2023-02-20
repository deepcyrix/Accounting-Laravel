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

        $endingBalances = DB::table('bank_transactions')
            ->select('bank_account_id', 'date', DB::raw('SUM(deposit) - SUM(withdrawal) as ending_balance'))
            ->groupBy('bank_account_id', 'date')
            ->get();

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

        return view('deep.reports.cash-position.index', compact('endingBalances'));
    }
}
