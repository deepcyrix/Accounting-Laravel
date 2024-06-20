<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PerBankCashController extends Controller
{
    public function perbankDaily(Request $request)
    {
        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                    $query->leftJoin('bank_transactions', function ($join) {
                        $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                            ->on('bank_transactions.date', '=', 'bank_balances.date');
                    });
                },
            ])
            ->get();

        $beginBalances = [];
        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d'); // Format the day as string
            $formattedDayMinus = $day->clone()->subDays(1)->format('Y-m-d');
            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balance = $ba->balances()->where('date', $formattedDay)->orderBy('status', 'desc')->latest('created_at')->first();
                $previous = $ba->balances()->where('date', $formattedDayMinus)->latest('date')->orderBy('status', 'desc')->first();
                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $dayBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                //!important: add check if date is for beginning balance to override carry over
                if ($formattedDay == $beginning->date) {
                    $beginBalance[$ba->id] = [
                        'balance' => $beginning ? rateCheck($currencyCode, $beginning->balance, $formattedDay) : null,
                        'status' => $beginning ? $beginning->status : null,
                    ];
                } else {
                    $beginBalance[$ba->id] = [
                        'balance' => $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedDayMinus) : null,
                        'status' => $previous ? $previous->status : null,
                    ];
                }
                $withdraw = $ba->transactions()->where('date', $formattedDay)
                    ->get()->unique('id')->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? rateCheck($currencyCode, $withdraw ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->transactions()->where('date', $formattedDay)
                    ->get()->unique('id')->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($currencyCode, $deposit ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $dayBalances[$formattedDay] = $dayBalance;
            $withdrawalBalances[$formattedDay] = $withdrawalBalance;
            $depositBalances[$formattedDay] = $depositBalance;
            $beginBalances[$formattedDay] = $beginBalance;
        }

        return response()->json([
            'html' => view('reports.cash-position.perbank.daily')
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

    public function perbankWeekly(Request $request)
    {
        $startDate = now()->subWeeks(15)->startOfWeek()->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                },
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])->get();

        $weekBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $week) {
            $formattedWeek = $week->copy()->format('Y-m-d');
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndTime = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
            $formattedWeekMinus = $week->copy()->startOfWeek()->subDay()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balanceEntries = $ba->balances
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->sortBy('status')
                    ->sortByDesc('date');

                $thisWeek = $ba->balances->where('date', $formattedWeek)
                    ->sortByDesc('status')->sortByDesc('date')->first();

                $previous = $ba->balances()
                    ->where('date', $formattedWeekMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $beginBalance = ($formattedWeek == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedWeekMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedWeekMinus) : null);

                $weekBalance = ($thisWeek) ? rateCheck($currencyCode, $thisWeek->balance, $formattedWeek) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedWeek) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedWeekStart, $formattedWeekEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedWeek) : null;

                $weekBalances[$formattedWeek][$ba->id] = [
                    'balance' => $weekBalance,
                    'status' => $thisWeek ? $thisWeek->status : null,
                ];
                $beginBalances[$formattedWeek][$ba->id] = [
                    'balance' => $beginBalance,
                    'status' => $previous ? $previous->status : null,
                ];
                $withdrawalBalances[$formattedWeek][$ba->id] = [
                    'balance' => $withdrawalBalance,
                    'status' => $thisWeek ? $thisWeek->status : null,
                ];
                $depositBalances[$formattedWeek][$ba->id] = [
                    'balance' => $depositBalance,
                    'status' => $thisWeek ? $thisWeek->status : null,
                ];
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.perbank.weekly')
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

    public function perbankMonthly(Request $request)
    {
        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                },
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])->get();

        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $month) {
            $formattedMonth = $month->copy()->format('Y-m-d');
            $formattedMonthStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthEndTime = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            $formattedMonthMinus = $month->copy()->startOfMonth()->subDay()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balanceEntries = $ba->balances
                    ->whereBetween('date', [$formattedMonthStart, $formattedMonthEndTime])
                    ->sortBy('status')
                    ->sortByDesc('date');

                $thisMonth = $ba->balances->where('date', $formattedMonth)
                    ->sortByDesc('status')->sortByDesc('date')->first();

                $previous = $ba->balances()
                    ->where('date', $formattedMonthMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $beginBalance = ($formattedMonth == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedMonthMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedMonthMinus) : null);

                $monthBalance = ($thisMonth) ? rateCheck($currencyCode, $thisMonth->balance, $formattedMonth) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthStart, $formattedMonthEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedMonth) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedMonthStart, $formattedMonthEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedMonth) : null;

                $monthBalances[$formattedMonth][$ba->id] = [
                    'balance' => $monthBalance,
                    'status' => $thisMonth ? $thisMonth->status : null,
                ];
                $beginBalances[$formattedMonth][$ba->id] = [
                    'balance' => $beginBalance,
                    'status' => $previous ? $previous->status : null,
                ];
                $withdrawalBalances[$formattedMonth][$ba->id] = [
                    'balance' => $withdrawalBalance,
                    'status' => $thisMonth ? $thisMonth->status : null,
                ];
                $depositBalances[$formattedMonth][$ba->id] = [
                    'balance' => $depositBalance,
                    'status' => $thisMonth ? $thisMonth->status : null,
                ];
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.perbank.monthly')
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

    public function perbankQuarterly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                },
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])->get();

        $quarterBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $quarter) {
            $formattedQuarter = $quarter->copy()->format('Y-m-d');
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEndTime = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
            $formattedQuarterMinus = $quarter->copy()->startOfQuarter()->subDay()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balanceEntries = $ba->balances
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->sortBy('status')
                    ->sortByDesc('date');

                $thisQuarter = $ba->balances->where('date', $formattedQuarter)
                    ->sortByDesc('status')->sortByDesc('date')->first();

                $previous = $ba->balances()
                    ->where('date', $formattedQuarterMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $beginBalance = ($formattedQuarter == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedQuarterMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedQuarterMinus) : null);

                $quarterBalance = ($thisQuarter) ? rateCheck($currencyCode, $thisQuarter->balance, $formattedQuarter) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedQuarter) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedQuarter) : null;

                $quarterBalances[$formattedQuarter][$ba->id] = [
                    'balance' => $quarterBalance,
                    'status' => $thisQuarter ? $thisQuarter->status : null,
                ];
                $beginBalances[$formattedQuarter][$ba->id] = [
                    'balance' => $beginBalance,
                    'status' => $previous ? $previous->status : null,
                ];
                $withdrawalBalances[$formattedQuarter][$ba->id] = [
                    'balance' => $withdrawalBalance,
                    'status' => $thisQuarter ? $thisQuarter->status : null,
                ];
                $depositBalances[$formattedQuarter][$ba->id] = [
                    'balance' => $depositBalance,
                    'status' => $thisQuarter ? $thisQuarter->status : null,
                ];
            }
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.perbank.quarterly')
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

    public function perbankYearly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(3)->toDateString(); // Start of the past 2 years
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->yearsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                },
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])->get();

        $yearBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRange as $year) {
            $formattedYear = $year->copy()->format('Y-m-d');
            $formattedYearStart = $year->copy()->startOfYear()->format('Y-m-d');
            $formattedYearEndTime = $year->copy()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
            $formattedYearMinus = $year->copy()->startOfYear()->subDay()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balanceEntries = $ba->balances
                    ->whereBetween('date', [$formattedYearStart, $formattedYearEndTime])
                    ->sortBy('status')
                    ->sortByDesc('date');

                $thisYear = $ba->balances->where('date', $formattedYear)
                    ->sortByDesc('status')->sortByDesc('date')->first();

                $previous = $ba->balances()
                    ->where('date', $formattedYearMinus)
                    ->latest('date')
                    ->orderBy('status', 'desc')
                    ->first();

                $beginning = $ba->balances()->where('status', 'beginning')->first();

                $beginBalance = ($formattedYear == $beginning->date)
                    ? rateCheck($currencyCode, $beginning->balance ?? 0, $formattedYearMinus)
                    : ($previous ? rateCheck($currencyCode, $previous->balance ?? 0, $formattedYearMinus) : null);

                $yearBalance = ($thisYear) ? rateCheck($currencyCode, $thisYear->balance, $formattedYear) : null;

                $withdraw = $ba->transactions()
                    ->whereBetween('date', [$formattedYearStart, $formattedYearEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('withdrawal');

                $withdrawalBalance = ($withdraw) ? rateCheck($currencyCode, $withdraw ?? 0, $formattedYear) : null;

                $deposit = $ba->transactions()
                    ->whereBetween('date', [$formattedYearStart, $formattedYearEndTime])
                    ->get()
                    ->unique('id')
                    ->sum('deposit');

                $depositBalance = ($deposit) ? rateCheck($currencyCode, $deposit ?? 0, $formattedYear) : null;

                $yearBalances[$formattedYear][$ba->id] = [
                    'balance' => $yearBalance,
                    'status' => $thisYear ? $thisYear->status : null,
                ];
                $beginBalances[$formattedYear][$ba->id] = [
                    'balance' => $beginBalance,
                    'status' => $previous ? $previous->status : null,
                ];
                $withdrawalBalances[$formattedYear][$ba->id] = [
                    'balance' => $withdrawalBalance,
                    'status' => $thisYear ? $thisYear->status : null,
                ];
                $depositBalances[$formattedYear][$ba->id] = [
                    'balance' => $depositBalance,
                    'status' => $thisYear ? $thisYear->status : null,
                ];
            }
        }

        return response()->json([
            'html' => view('reports.cash-position.perbank.yearly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'yearBalances',
                    'withdrawalBalances',
                    'depositBalances',
                    'beginBalances'
                ))
                ->render(),
        ]);
    }
}
