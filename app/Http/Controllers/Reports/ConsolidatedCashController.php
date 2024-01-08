<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsolidatedCashController extends Controller
{
    public function allbankDaily(Request $request)
    {
        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()->get();

        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d');
            $formattedDayMinus = $day->clone()->subDays(1)->format('Y-m-d');

            $dayBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $withdrawalBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $depositBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $beginBalances[$formattedDay] = ['balance' => 0, 'status' => ''];

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                $balance = $ba->balances()->where('date', $formattedDay)
                    ->orderBy('status', 'desc')->latest('created_at')->first();

                $previous = $ba->balances()->where('date', $formattedDayMinus)
                    ->latest('date')->orderBy('status', 'desc')->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $dayBalances[$formattedDay]['balance'] += $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $formattedDay) : 0;
                $dayBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                if ($formattedDay == $beginning->date) {
                    $beginBalances[$formattedDay]['balance'] += $beginning ? rateCheck($currencyCode, $beginning->balance, $formattedDay) : 0;
                    $beginBalances[$formattedDay]['status'] = $beginning ? $beginning->status : '';
                } else {
                    $beginBalances[$formattedDay]['balance'] += $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedDayMinus) : 0;
                    $beginBalances[$formattedDay]['status'] = $previous ? $previous->status : '';
                }

                $withdrawalBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('withdrawal');
                $withdrawalBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                $depositBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('deposit');
                $depositBalances[$formattedDay]['status'] = $balance ? $balance->status : '';
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-daily')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'dayBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))->render(),
        ]);
    }

    public function allbankWeekly(Request $request)
    {
        $startDate = now()->subWeeks(15)->startOfWeek()->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()->get();

        $weekBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $week) {
            $formattedWeek = $week->copy()->format('Y-m-d');
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndTime = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
            $formattedWeekMinus = $week->copy()->startOfWeek()->subDay()->format('Y-m-d');

            $weekBalances[$formattedWeek]['balance'] = 0;
            $weekBalances[$formattedWeek]['status'] = null;
            $withdrawalBalances[$formattedWeek]['balance'] = 0;
            $withdrawalBalances[$formattedWeek]['status'] = null;
            $depositBalances[$formattedWeek]['balance'] = 0;
            $depositBalances[$formattedWeek]['status'] = null;
            $beginBalances[$formattedWeek]['balance'] = 0;
            $beginBalances[$formattedWeek]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the week
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisWeek = $balanceEntries->where('date', $formattedWeek)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedWeekMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the week
                $beginBalance = ($formattedWeek == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedWeekMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedWeekMinus) : null);

                $weekBalance = ($thisWeek) ? rateCheck($currencyCode, $thisWeek->balance, $formattedWeek) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedWeek) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedWeek) : null;

                // Consolidate balances for the week
                $weekBalances[$formattedWeek]['balance'] += $weekBalance ?? 0;
                $weekBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $beginBalances[$formattedWeek]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedWeek]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedWeek]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $depositBalances[$formattedWeek]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-weekly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'weekBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function allbankMonthly(Request $request)
    {
        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()->get();

        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $month) {
            $formattedMonthly = $month->copy()->format('Y-m-d');
            $formattedMonthlyStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthlyEndTime = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            $formattedMonthlyMinus = $month->copy()->startOfMonth()->subDay()->format('Y-m-d');

            $monthBalances[$formattedMonthly]['balance'] = 0;
            $monthBalances[$formattedMonthly]['status'] = null;
            $withdrawalBalances[$formattedMonthly]['balance'] = 0;
            $withdrawalBalances[$formattedMonthly]['status'] = null;
            $depositBalances[$formattedMonthly]['balance'] = 0;
            $depositBalances[$formattedMonthly]['status'] = null;
            $beginBalances[$formattedMonthly]['balance'] = 0;
            $beginBalances[$formattedMonthly]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the month
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisMonthly = $balanceEntries->where('date', $formattedMonthly)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedMonthlyMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the month
                $beginBalance = ($formattedMonthly == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedMonthlyMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedMonthlyMinus) : null);

                $monthBalance = ($thisMonthly) ? rateCheck($currencyCode, $thisMonthly->balance, $formattedMonthly) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedMonthly) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedMonthly) : null;

                // Consolidate balances for the month
                $monthBalances[$formattedMonthly]['balance'] += $monthBalance ?? 0;
                $monthBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $beginBalances[$formattedMonthly]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedMonthly]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedMonthly]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $depositBalances[$formattedMonthly]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-monthly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'monthBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function allbankQuarterly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()->get();

        $quarterBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $quarter) {
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEndTime = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
            $formattedQuarterMinus = $quarter->copy()->startOfQuarter()->subDay()->format('Y-m-d');

            $quarterBalances[$formattedQuarter]['balance'] = 0;
            $quarterBalances[$formattedQuarter]['status'] = null;
            $withdrawalBalances[$formattedQuarter]['balance'] = 0;
            $withdrawalBalances[$formattedQuarter]['status'] = null;
            $depositBalances[$formattedQuarter]['balance'] = 0;
            $depositBalances[$formattedQuarter]['status'] = null;
            $beginBalances[$formattedQuarter]['balance'] = 0;
            $beginBalances[$formattedQuarter]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the quarter
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisQuarterly = $balanceEntries->where('date', $formattedQuarter)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedQuarterMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the quarter
                $beginBalance = ($formattedQuarter == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedQuarterMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedQuarterMinus) : null);

                $quarterBalance = ($thisQuarterly) ? rateCheck($currencyCode, $thisQuarterly->balance, $formattedQuarter) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedQuarter) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedQuarter) : null;

                // Consolidate balances for the quarter
                $quarterBalances[$formattedQuarter]['balance'] += $quarterBalance ?? 0;
                $quarterBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $beginBalances[$formattedQuarter]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedQuarter]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedQuarter]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $depositBalances[$formattedQuarter]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
            }
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-quarterly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'quarterBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances',
                    'uniqueYears',
                    'yearCounts'
                ))
                ->render(),
        ]);
    }

    public function allbankYearly(Request $request)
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
          'html' => view('reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function phpbankDaily(Request $request)
    {
        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'PHP')->get();

        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d');
            $formattedDayMinus = $day->clone()->subDays(1)->format('Y-m-d');

            $dayBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $withdrawalBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $depositBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $beginBalances[$formattedDay] = ['balance' => 0, 'status' => ''];

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                $balance = $ba->balances()->where('date', $formattedDay)
                    ->orderBy('status', 'desc')->latest('created_at')->first();

                $previous = $ba->balances()->where('date', $formattedDayMinus)
                    ->latest('date')->orderBy('status', 'desc')->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $dayBalances[$formattedDay]['balance'] += $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $formattedDay) : 0;
                $dayBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                if ($formattedDay == $beginning->date) {
                    $beginBalances[$formattedDay]['balance'] += $beginning ? rateCheck($currencyCode, $beginning->balance, $formattedDay) : 0;
                    $beginBalances[$formattedDay]['status'] = $beginning ? $beginning->status : '';
                } else {
                    $beginBalances[$formattedDay]['balance'] += $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedDayMinus) : 0;
                    $beginBalances[$formattedDay]['status'] = $previous ? $previous->status : '';
                }

                $withdrawalBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('withdrawal');
                $withdrawalBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                $depositBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('deposit');
                $depositBalances[$formattedDay]['status'] = $balance ? $balance->status : '';
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-daily')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'dayBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))->render(),
        ]);
    }

    public function phpbankWeekly(Request $request)
    {
        $startDate = now()->subWeeks(15)->startOfWeek()->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'PHP')->get();

        $weekBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $week) {
            $formattedWeek = $week->copy()->format('Y-m-d');
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndTime = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
            $formattedWeekMinus = $week->copy()->startOfWeek()->subDay()->format('Y-m-d');

            $weekBalances[$formattedWeek]['balance'] = 0;
            $weekBalances[$formattedWeek]['status'] = null;
            $withdrawalBalances[$formattedWeek]['balance'] = 0;
            $withdrawalBalances[$formattedWeek]['status'] = null;
            $depositBalances[$formattedWeek]['balance'] = 0;
            $depositBalances[$formattedWeek]['status'] = null;
            $beginBalances[$formattedWeek]['balance'] = 0;
            $beginBalances[$formattedWeek]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the week
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisWeek = $balanceEntries->where('date', $formattedWeek)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedWeekMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the week
                $beginBalance = ($formattedWeek == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedWeekMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedWeekMinus) : null);

                $weekBalance = ($thisWeek) ? rateCheck($currencyCode, $thisWeek->balance, $formattedWeek) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedWeek) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedWeek) : null;

                // Consolidate balances for the week
                $weekBalances[$formattedWeek]['balance'] += $weekBalance ?? 0;
                $weekBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $beginBalances[$formattedWeek]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedWeek]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedWeek]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $depositBalances[$formattedWeek]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-weekly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'weekBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function phpbankMonthly(Request $request)
    {
        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'PHP')->get();

        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $month) {
            $formattedMonthly = $month->copy()->format('Y-m-d');
            $formattedMonthlyStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthlyEndTime = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            $formattedMonthlyMinus = $month->copy()->startOfMonth()->subDay()->format('Y-m-d');

            $monthBalances[$formattedMonthly]['balance'] = 0;
            $monthBalances[$formattedMonthly]['status'] = null;
            $withdrawalBalances[$formattedMonthly]['balance'] = 0;
            $withdrawalBalances[$formattedMonthly]['status'] = null;
            $depositBalances[$formattedMonthly]['balance'] = 0;
            $depositBalances[$formattedMonthly]['status'] = null;
            $beginBalances[$formattedMonthly]['balance'] = 0;
            $beginBalances[$formattedMonthly]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the month
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisMonthly = $balanceEntries->where('date', $formattedMonthly)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedMonthlyMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the month
                $beginBalance = ($formattedMonthly == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedMonthlyMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedMonthlyMinus) : null);

                $monthBalance = ($thisMonthly) ? rateCheck($currencyCode, $thisMonthly->balance, $formattedMonthly) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedMonthly) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedMonthly) : null;

                // Consolidate balances for the month
                $monthBalances[$formattedMonthly]['balance'] += $monthBalance ?? 0;
                $monthBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $beginBalances[$formattedMonthly]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedMonthly]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedMonthly]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $depositBalances[$formattedMonthly]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-monthly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'monthBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function phpbankQuarterly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'PHP')->get();

        $quarterBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $quarter) {
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEndTime = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
            $formattedQuarterMinus = $quarter->copy()->startOfQuarter()->subDay()->format('Y-m-d');

            $quarterBalances[$formattedQuarter]['balance'] = 0;
            $quarterBalances[$formattedQuarter]['status'] = null;
            $withdrawalBalances[$formattedQuarter]['balance'] = 0;
            $withdrawalBalances[$formattedQuarter]['status'] = null;
            $depositBalances[$formattedQuarter]['balance'] = 0;
            $depositBalances[$formattedQuarter]['status'] = null;
            $beginBalances[$formattedQuarter]['balance'] = 0;
            $beginBalances[$formattedQuarter]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the quarter
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisQuarterly = $balanceEntries->where('date', $formattedQuarter)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedQuarterMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the quarter
                $beginBalance = ($formattedQuarter == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedQuarterMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedQuarterMinus) : null);

                $quarterBalance = ($thisQuarterly) ? rateCheck($currencyCode, $thisQuarterly->balance, $formattedQuarter) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedQuarter) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedQuarter) : null;

                // Consolidate balances for the quarter
                $quarterBalances[$formattedQuarter]['balance'] += $quarterBalance ?? 0;
                $quarterBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $beginBalances[$formattedQuarter]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedQuarter]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedQuarter]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $depositBalances[$formattedQuarter]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
            }
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-quarterly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'quarterBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances',
                    'uniqueYears',
                    'yearCounts'
                ))
                ->render(),
        ]);
    }

    public function phpbankYearly(Request $request)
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

        $allBankBalances = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba?->currency_code != 'PHP') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('reports.cash-position.consolidated.all-bank-yearly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function usdbankDaily(Request $request)
    {
        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'USD')->get();

        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d');
            $formattedDayMinus = $day->clone()->subDays(1)->format('Y-m-d');

            $dayBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $withdrawalBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $depositBalances[$formattedDay] = ['balance' => 0, 'status' => ''];
            $beginBalances[$formattedDay] = ['balance' => 0, 'status' => ''];

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                $balance = $ba->balances()->where('date', $formattedDay)
                    ->orderBy('status', 'desc')->latest('created_at')->first();

                $previous = $ba->balances()->where('date', $formattedDayMinus)
                    ->latest('date')->orderBy('status', 'desc')->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $dayBalances[$formattedDay]['balance'] += $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $formattedDay) : 0;
                $dayBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                if ($formattedDay == $beginning->date) {
                    $beginBalances[$formattedDay]['balance'] += $beginning ? rateCheck($currencyCode, $beginning->balance, $formattedDay) : 0;
                    $beginBalances[$formattedDay]['status'] = $beginning ? $beginning->status : '';
                } else {
                    $beginBalances[$formattedDay]['balance'] += $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedDayMinus) : 0;
                    $beginBalances[$formattedDay]['status'] = $previous ? $previous->status : '';
                }

                $withdrawalBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('withdrawal');
                $withdrawalBalances[$formattedDay]['status'] = $balance ? $balance->status : '';

                $depositBalances[$formattedDay]['balance'] += $ba->transactions()->where('date', $formattedDay)->sum('deposit');
                $depositBalances[$formattedDay]['status'] = $balance ? $balance->status : '';
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-daily')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'dayBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))->render(),
        ]);
    }

    public function usdbankWeekly(Request $request)
    {
        $startDate = now()->subWeeks(15)->startOfWeek()->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'USD')->get();

        $weekBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $week) {
            $formattedWeek = $week->copy()->format('Y-m-d');
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndTime = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
            $formattedWeekMinus = $week->copy()->startOfWeek()->subDay()->format('Y-m-d');

            $weekBalances[$formattedWeek]['balance'] = 0;
            $weekBalances[$formattedWeek]['status'] = null;
            $withdrawalBalances[$formattedWeek]['balance'] = 0;
            $withdrawalBalances[$formattedWeek]['status'] = null;
            $depositBalances[$formattedWeek]['balance'] = 0;
            $depositBalances[$formattedWeek]['status'] = null;
            $beginBalances[$formattedWeek]['balance'] = 0;
            $beginBalances[$formattedWeek]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the week
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisWeek = $balanceEntries->where('date', $formattedWeek)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedWeekMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the week
                $beginBalance = ($formattedWeek == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedWeekMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedWeekMinus) : null);

                $weekBalance = ($thisWeek) ? rateCheck($currencyCode, $thisWeek->balance, $formattedWeek) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedWeek) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedWeek) : null;

                // Consolidate balances for the week
                $weekBalances[$formattedWeek]['balance'] += $weekBalance ?? 0;
                $weekBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $beginBalances[$formattedWeek]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedWeek]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedWeek]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
                $depositBalances[$formattedWeek]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedWeek]['status'] = $thisWeek ? $thisWeek->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-weekly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'weekBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function usdbankMonthly(Request $request)
    {
        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'USD')->get();

        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $month) {
            $formattedMonthly = $month->copy()->format('Y-m-d');
            $formattedMonthlyStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthlyEndTime = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            $formattedMonthlyMinus = $month->copy()->startOfMonth()->subDay()->format('Y-m-d');

            $monthBalances[$formattedMonthly]['balance'] = 0;
            $monthBalances[$formattedMonthly]['status'] = null;
            $withdrawalBalances[$formattedMonthly]['balance'] = 0;
            $withdrawalBalances[$formattedMonthly]['status'] = null;
            $depositBalances[$formattedMonthly]['balance'] = 0;
            $depositBalances[$formattedMonthly]['status'] = null;
            $beginBalances[$formattedMonthly]['balance'] = 0;
            $beginBalances[$formattedMonthly]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the month
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisMonthly = $balanceEntries->where('date', $formattedMonthly)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedMonthlyMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the month
                $beginBalance = ($formattedMonthly == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedMonthlyMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedMonthlyMinus) : null);

                $monthBalance = ($thisMonthly) ? rateCheck($currencyCode, $thisMonthly->balance, $formattedMonthly) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedMonthly) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthlyStart, $formattedMonthlyEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedMonthly) : null;

                // Consolidate balances for the month
                $monthBalances[$formattedMonthly]['balance'] += $monthBalance ?? 0;
                $monthBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $beginBalances[$formattedMonthly]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedMonthly]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedMonthly]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
                $depositBalances[$formattedMonthly]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedMonthly]['status'] = $thisMonthly ? $thisMonthly->status : null;
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-monthly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'monthBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }

    public function usdbankQuarterly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->where('currency_code', 'USD')->get();

        $quarterBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $quarter) {
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEndTime = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
            $formattedQuarterMinus = $quarter->copy()->startOfQuarter()->subDay()->format('Y-m-d');

            $quarterBalances[$formattedQuarter]['balance'] = 0;
            $quarterBalances[$formattedQuarter]['status'] = null;
            $withdrawalBalances[$formattedQuarter]['balance'] = 0;
            $withdrawalBalances[$formattedQuarter]['status'] = null;
            $depositBalances[$formattedQuarter]['balance'] = 0;
            $depositBalances[$formattedQuarter]['status'] = null;
            $beginBalances[$formattedQuarter]['balance'] = 0;
            $beginBalances[$formattedQuarter]['status'] = null;

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                // Fetch balance for the quarter
                $balanceEntries = $ba->balances()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->orderBy('status')
                    ->orderByDesc('date')
                    ->get();

                $thisQuarterly = $balanceEntries->where('date', $formattedQuarter)
                    ->sortByDesc('status')
                    ->sortByDesc('date')
                    ->first();

                $previous = $ba->balances()
                    ->where('date', $formattedQuarterMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                // Calculate balances for the quarter
                $beginBalance = ($formattedQuarter == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedQuarterMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedQuarterMinus) : null);

                $quarterBalance = ($thisQuarterly) ? rateCheck($currencyCode, $thisQuarterly->balance, $formattedQuarter) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedQuarter) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedQuarter) : null;

                // Consolidate balances for the quarter
                $quarterBalances[$formattedQuarter]['balance'] += $quarterBalance ?? 0;
                $quarterBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $beginBalances[$formattedQuarter]['balance'] += $beginBalance ?? 0;
                $beginBalances[$formattedQuarter]['status'] = $previous ? $previous->status : null;
                $withdrawalBalances[$formattedQuarter]['balance'] += $withdrawalBalance ?? 0;
                $withdrawalBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
                $depositBalances[$formattedQuarter]['balance'] += $depositBalance ?? 0;
                $depositBalances[$formattedQuarter]['status'] = $thisQuarterly ? $thisQuarterly->status : null;
            }
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-quarterly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'quarterBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances',
                    'uniqueYears',
                    'yearCounts'
                ))
                ->render(),
        ]);
    }

    public function usdbankYearly(Request $request)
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

        $allBankBalances = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);
            if ($ba?->currency_code != 'USD') {
                return $item->bank_account_id;
            }
        });

        return response()->json([
          'html' => view('reports.cash-position.consolidated.all-bank-yearly')->with(compact('allBankBalances'))->render(),
        ]);
    }
}
