<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Policies\CashPositionPolicy;
use DB;
use Illuminate\Http\Request;

class CashPositionController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', CashPositionPolicy::class);


        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (!$latestAcct) {
            return redirect()->route('portal.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        return view('portal.reports.cash-position.index');
    }

    public function daily(Request $request)
    {
        $balancesPerDay = DB::table('bank_balances')
            ->select('bank_account_id', 'date', 'status', DB::raw('MAX(balance) as balance'))
            ->where('organization_id', auser()->active_organization_id)
            ->whereIn('status', ['confirmed', 'running'])
            ->where('date', '>=', now()->subDays(30)->toDateString())
            ->orderBy('bank_account_id', 'asc')
            ->groupBy('bank_account_id', 'date', 'status')
            ->orderByRaw('FIELD(status, "confirmed", "running", "beginning")')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.summary.daily')->with(compact('balancesPerDay'))->render(),
        ]);
    }

    public function weekly(Request $request)
    {
        $balancesPerWeek = BankBalance::select(DB::raw('bank_account_id, YEAR(date) as year, WEEK(date) as week, status, MAX(date) as end_of_week, MAX(balance) as balance'))
            ->where('organization_id', auser()->active_organization_id)
            ->whereIn('status', ['confirmed', 'running'])
            ->where('date', '>=', now()->subWeeks(25))
            ->groupBy('bank_account_id', 'year', 'week', 'balance', 'status')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.summary.weekly')->with(compact('balancesPerWeek'))->render(),
        ]);
    }

    public function monthly(Request $request)
    {
        $balancesPerMonth = DB::table('bank_balances')
            ->select('bank_account_id', DB::raw('LAST_DAY(date) as month_ending_date'), 'status', DB::raw('YEAR(date) as year'), DB::raw('MAX(balance) as balance'))
            ->where('organization_id', auser()->active_organization_id)
            ->whereIn('status', ['confirmed', 'running'])
            ->groupBy('bank_account_id', 'status', 'month_ending_date', 'year')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.summary.monthly')->with(compact('balancesPerMonth'))->render(),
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
        $balancesPerQuarter = BankBalance::organizationWide()
            ->select(
                'bank_account_id',
                'date',
                DB::raw('YEAR(date) as year'),
                DB::raw('QUARTER(date) as quarter'),
                DB::raw('MAX(balance) as balance')
            )
            ->whereIn('status', ['confirmed', 'running'])
            ->whereIn('date', $quarter_end_dates)
            ->groupBy('bank_account_id', 'year', 'quarter', 'date')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.summary.quarterly')->with(compact('balancesPerQuarter', 'years'))->render(),
        ]);
    }

    public function yearly(Request $request)
    {
        $balancesPerYear = DB::table('bank_balances')
            ->select(
                'bank_account_id',
                DB::raw('YEAR(date) as year'),
                DB::raw('MAX(date) as year_ending_date'),
                DB::raw('MAX(balance) as balance')
            )
            ->where('organization_id', auser()->active_organization_id)
            ->whereIn('status', ['confirmed', 'running'])
            ->groupBy('bank_account_id', 'year')
            ->orderBy('bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.summary.yearly')->with(compact('balancesPerYear'))->render(),
        ]);
    }

    public function perbank(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
        ]);
    }



    public function perbankWeekly(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
        ]);
    }

    public function allbankDaily(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.date')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function phpbankDaily(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        $allBankBalancesPHP = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba->currency->iso_code != 'PHP') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
        ]);
    }

    public function usdbankDaily(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        $allBankBalancesUSD = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba->currency->iso_code != 'USD') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.usd-bank')->with(compact('allBankBalancesUSD'))->render(),
        ]);
    }

    public function allbank(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.date')
            ->get();

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function phpbank(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        $allBankBalancesPHP = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba->currency->iso_code != 'PHP') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
        ]);
    }

    public function usdbank(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
            ->get();

        $allBankBalancesUSD = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba->currency->iso_code != 'USD') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('portal.reports.cash-position.consolidated.usd-bank')->with(compact('allBankBalancesUSD'))->render(),
        ]);
    }
}
