<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerBankCashController extends Controller
{
    public function perbankDaily(Request $request)
    {
        $datex = now()->subDays(30)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                'bank_balances.status',
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $datex)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date', 'bank_balances.status')
            ->orderBy('bank_balances.date', 'asc')
            ->get();
        $bankAccounts = DB::table('bank_balances')
        ->where('bank_balances.organization_id', auser()->active_organization_id)
        ->select(
            'bank_transactions.id',
            'bank_balances.bank_account_id',
            'bank_balances.date',
            'bank_balances.status',
            DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
            DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
            'bank_transactions.withdrawal',
            'bank_transactions.deposit',
        )
        ->leftJoin('bank_transactions', function ($join) {
            $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                 ->on('bank_transactions.date', '=', 'bank_balances.date');
        })
        ->where('bank_balances.date', '>=', $datex)
        ->groupBy(
            'bank_balances.bank_account_id',
            'bank_balances.date',
            'bank_balances.status',
            'bank_transactions.id',
            'bank_transactions.withdrawal',
            'bank_transactions.deposit',
        )
        ->orderBy('bank_balances.date', 'asc')
        ->get()
                    ->groupBy('bank_account_id');

        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.perbank.daily')->with(compact('perBankBalances', 'bankAccounts'))->render(),
        ]);
    }

    public function perbankWeekly(Request $request)
    {
        $startDate = now()->subWeeks(25);
        $endDate = now()->endOfWeek();

        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auth()->user()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('DATE_ADD(DATE_SUB(bank_balances.date, INTERVAL WEEKDAY(bank_balances.date) DAY), INTERVAL 4 DAY) as end_of_week'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->whereBetween('bank_balances.date', [$startDate, $endDate])
            ->groupBy('bank_balances.bank_account_id', 'end_of_week')
            ->get();

        $perBanks = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                    $query->leftJoin('bank_transactions', function ($join) {
                        $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                            ->on('bank_transactions.date', '=', 'bank_balances.date');
                    });
                    $query->select(
                        'bank_balances.bank_account_id',
                        'bank_balances.date',
                        DB::raw('DATE_ADD(DATE_SUB(bank_balances.date, INTERVAL WEEKDAY(bank_balances.date) DAY), INTERVAL 4 DAY) as end_of_week'),
                        'bank_balances.balance',
                        'bank_transactions.withdrawal',
                        'bank_transactions.deposit',
                        'bank_transactions.id',
                        DB::raw('YEAR(bank_balances.date) as year'),
                        DB::raw('WEEK(bank_balances.date) as week')
                    );
                    $query->groupBy(
                        'bank_balances.bank_account_id',
                        'end_of_week',
                        'bank_balances.date',
                        'bank_balances.balance',
                        'bank_transactions.withdrawal',
                        'bank_transactions.deposit',
                        'bank_transactions.id',
                        'year',
                        'week',
                    );
                    $query->orderBy('year');
                    $query->orderBy('week');
                    $query->orderBy('bank_balances.date', 'asc');
                },
            ])
            ->orderBy('id', 'desc')
            ->get();

        $balancesPerWeek = BankBalance::select(
            DB::raw('bank_balances.bank_account_id, YEAR(bank_balances.date) as year, WEEK(bank_balances.date) as week, status, MAX(bank_balances.date) as end_of_week, MAX(bank_balances.balance) as balance'),
            'bank_transactions.withdrawal',
            'bank_transactions.deposit',
            'bank_transactions.id',
        )
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->whereIn('status', ['confirmed', 'running'])
            ->where('bank_balances.date', '>=', now()->subWeeks(25))
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->groupBy(
                'bank_account_id',
                'year',
                'week',
                'bank_balances.balance',
                'status',
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->orderBy('bank_account_id', 'desc')
            ->orderBy('status', 'desc')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.weekly')->with(compact('perBankBalances', 'balancesPerWeek', 'perBanks'))->render(),
        ]);
    }

    public function perbankMonthly(Request $request)
    {
        $date = now()->subMonths(8)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auth()->user()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m") AS month'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) AS running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) AS ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) AS withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) AS deposits')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'month')
            ->get();

        $balancesPerMonth = DB::table('bank_balances')
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('LAST_DAY(bank_balances.date) as month_ending_date'),
                DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m-01") as month_starting_date'),
                'bank_balances.status',
                DB::raw('YEAR(bank_balances.date) as year'),
                DB::raw('MAX(bank_balances.balance) as balance'),
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            // ->whereIn('status', ['confirmed', 'running'])
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->groupBy(
                'bank_balances.bank_account_id',
                'bank_balances.status',
                'month_ending_date',
                'year',
                'month_starting_date',
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->orderBy('bank_balances.bank_account_id', 'desc')
            ->orderBy('status', 'desc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.monthly')->with(compact('perBankBalances', 'balancesPerMonth'))->render(),
        ]);
    }

    public function perbankQuarterly(Request $request)
    {
        $startDate = now()->subMonths(12)->startOfQuarter()->format('Y-m-d');
        $endDate = now()->subMonths(3)->endOfQuarter()->format('Y-m-d');

        $perBankBalances = DB::table('bank_balances')
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.organization_id', auth()->user()->active_organization_id)
            ->whereBetween('bank_balances.date', [$startDate, $endDate])
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('QUARTER(bank_balances.date) as quarter'),
                DB::raw('YEAR(bank_balances.date) as year'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits')
            )
            ->groupBy('bank_balances.bank_account_id', 'quarter', 'year')
            ->get();

        $balancesPerQuarter = BankBalance::where('bank_balances.organization_id', auth()->user()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                'bank_balances.status',
                DB::raw('YEAR(bank_balances.date) as year'),
                DB::raw('QUARTER(bank_balances.date) as quarter'),
                DB::raw('MAX(bank_balances.balance) as balance'),
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            // ->whereIn('status', ['confirmed', 'running'])
            // ->whereIn('date', $quarter_end_dates)
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->latest('date')
            ->groupBy(
                'bank_balances.bank_account_id',
                'year',
                'quarter',
                'bank_balances.date',
                'bank_balances.status',
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->orderBy('bank_balances.status', 'desc')
            ->orderBy('quarter', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.quarterly')->with(compact('perBankBalances', 'balancesPerQuarter'))->render(),
        ]);
    }

    public function perbankYearly(Request $request)
    {
        $date = now()->subYears(1)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('YEAR(bank_balances.date) as year'),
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
            ->groupBy('bank_balances.bank_account_id', DB::raw('YEAR(bank_balances.date)'))
            ->get();

        $balancesPerYear = DB::table('bank_balances')
            ->select(
                'bank_transactions.id',
                'bank_balances.bank_account_id',
                'bank_balances.date',
                'bank_balances.status',
                DB::raw('YEAR(bank_balances.date) as year'),
                DB::raw('MAX(bank_balances.date) as year_ending_date'),
                DB::raw('MAX(bank_balances.balance) as balance'),
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            // ->whereIn('status', ['confirmed', 'running'])
            ->latest('bank_balances.date')
            ->groupBy(
                'bank_balances.bank_account_id',
                'year',
                'bank_balances.status',
                'bank_balances.date',
                'bank_transactions.id',
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',
            )
            ->orderBy('bank_transactions.id', 'desc')
            ->orderBy('bank_balances.bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
        'html' => view(userSide() . '.reports.cash-position.perbank.yearly')->with(compact('perBankBalances', 'balancesPerYear'))->render(),
        ]);
    }
}
