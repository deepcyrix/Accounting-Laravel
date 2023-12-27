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

                $withdraw = $ba->balances->where('date', $formattedDay)->sortBy('status')->unique('id')->sum('withdrawal');

                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? rateCheck($currencyCode, $withdraw ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->balances->where('date', $formattedDay)->sortBy('status')->unique('id')->sum('deposit');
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
            ])
            ->with([
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $beginBalances = [];
        $previousBeginBalances = [];
        $weekBalances = [];
        $previousWeekBalances = [];

        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $week) {
            // $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            // $formattedWeekEnd = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');
            // $formattedWeekMinus = $week->copy()->subWeeks(1)->endOfWeek()->format('Y-m-d');

            $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d'); // End of the week
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndx = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;
                $balanceEntries = $ba->balances->whereBetween('date', [$formattedWeekStart, $formattedWeekEnd])->sortBy('status')->sortByDesc('date');

                $balance = $ba->balances->whereBetween('date', [$formattedWeekStart, $formattedWeekEndx])->sortBy('status')->sortByDesc('date')->first();

                $weekBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($currencyCode, $balance->balance, $balance->date) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? rateCheck($currencyCode, $balancex->balance, $balancex->date) : null,
                    'status' => $balancex ? $balancex->status : null,
                ];

                $latestBalance = $balanceEntries->first();
                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBalanceRated = rateCheck($currencyCode, $latestBalancer, $latestBalancerDate);

                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBeginBalanceRated = rateCheck($currencyCode, $latestBalancer, $latestBalancerDate);

                if (!isset($previousWeekBalances[$ba->id])) {
                    $previousWeekBalances[$ba->id] = $latestBalanceRated;
                }

                if (!isset($previousBeginBalances[$ba->id])) {
                    $previousBeginBalances[$ba->id] = $latestBeginBalanceRated;
                }

                $totalBalances[$formattedWeekEnd] = ($totalBalances[$formattedWeekEnd] ?? 0) + ($latestBalance ? $latestBalanceRated : $previousWeekBalances[$ba->id]);
                $previousWeekBalances[$ba->id] = $totalBalances[$formattedWeekEnd];
            }
            $weekBalances[$formattedWeekEnd] = $weekBalance;
            $beginBalances[$formattedWeekEnd] = $beginBalance;

            // foreach ($bankAccounts as $ba) {
            //     $balance = $ba->balances->whereBetween('date', [$formattedWeekStart, $formattedWeekEnd])->sortByDesc('date')->sortBy('status')->first();
            //     $balancex = $ba->balances()->where('date', $formattedWeekMinus)->orderBy('status', 'desc')->latest('created_at')->first();
            //     $weekBalance[$ba->id] = [
            //         'balance' => $balance ? $balance->balance : null,
            //         'status' => $balance ? $balance->status : null,
            //     ];

            //     $beginBalance[$ba->id] = [
            //         'balance' => $balancex ? $balancex->balance : null,
            //         'status' => $balancex ? $balancex->status : null,
            //     ];

            //     // $withdraw = $ba->transactions->whereBetween('date', [$formattedWeekStart, $formattedWeekEnd])->sum('withdrawal');
            //     // $withdrawalBalance[$ba->id] = [
            //     //     'balance' => $withdraw ? $withdraw : null,
            //     //     'status' => $balance ? $balance->status : null,
            //     // ];
            //     $deposit = $ba->transactions->whereBetween('date', [$formattedWeekStart, $formattedWeekEnd])->sum('deposit');
            //     $depositBalance[$ba->id] = [
            //         'balance' => $balance ? $deposit : null,
            //         'status' => $balance ? $balance->status : null,
            //     ];
            // }
            // $weekBalances[$formattedWeekEnd] = $weekBalance;
            // $withdrawalBalances[$formattedWeekEnd] = $withdrawalBalance;
            // $depositBalances[$formattedWeekEnd] = $depositBalance;
            // $beginBalances[$formattedWeekEnd] = $beginBalance;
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
            ))->render(),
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
            ])
            ->with([
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $beginBalances = [];
        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $month) {
            $formattedMonthStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthEnd = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            $formattedMonthMinus = $month->copy()->subMonths(1)->endOfMonth()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->whereBetween('date', [$formattedMonthStart, $formattedMonthEnd])->sortBy('status')->sortByDesc('date')->first();
                $balancex = $ba->balances()->where('date', $formattedMonthMinus)->orderBy('status', 'desc')->latest('created_at')->first();
                $monthBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];

                $withdraw = $ba->transactions->whereBetween('date', [$formattedMonthStart, $formattedMonthEnd])->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->transactions->whereBetween('date', [$formattedMonthStart, $formattedMonthEnd])->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $deposit ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $monthBalances[$formattedMonthEnd] = $monthBalance;
            $withdrawalBalances[$formattedMonthEnd] = $withdrawalBalance;
            $depositBalances[$formattedMonthEnd] = $depositBalance;
            $beginBalances[$formattedMonthEnd] = $beginBalance;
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
            ))->render(),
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
            ])
            ->with([
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $beginBalances = [];
        $quarterBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $quarter) {
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');
            $formattedQuarterMinus = $quarter->copy()->subQuarters(1)->endOfQuarter()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEnd])->sortBy('status')->sortByDesc('date')->first();
                $balancex = $ba->balances()->where('date', $formattedQuarterMinus)->orderBy('status', 'desc')->latest('created_at')->first();
                $quarterBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];

                $withdraw = $ba->transactions->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEnd])->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->transactions->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEnd])->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $deposit ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $quarterBalances[$formattedQuarterEnd] = $quarterBalance;
            $withdrawalBalances[$formattedQuarterEnd] = $withdrawalBalance;
            $depositBalances[$formattedQuarterEnd] = $depositBalance;
            $beginBalances[$formattedQuarterEnd] = $beginBalance;
        }

        $uniqueYears = [];
        $yearCounts = [];
        foreach ($dateRange as $date) {
            $year = $date->year;
            if (!in_array($year, $uniqueYears)) {
                $uniqueYears[] = $year;
                $yearCounts[$year] = 1;
            } else {
                $yearCounts[$year]++;
            }
        }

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
            ))->render(),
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
            ])
            ->with([
                'transactions' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_transactions.date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $beginBalances = [];
        $yearBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $year) {
            $formattedYearStart = $year->copy()->startOfYear()->format('Y-m-d');
            $formattedYearEnd = $year->copy()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
            $formattedYearMinus = $year->copy()->subYears(1)->endOfYear()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->whereBetween('date', [$formattedYearStart, $formattedYearEnd])->sortBy('status')->sortByDesc('date')->first();
                $balancex = $ba->balances()->where('date', $formattedYearMinus)->orderBy('status', 'desc')->latest('created_at')->first();
                $yearBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];

                $withdraw = $ba->transactions->whereBetween('date', [$formattedYearStart, $formattedYearEnd])->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->transactions->whereBetween('date', [$formattedYearStart, $formattedYearEnd])->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $deposit ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $yearBalances[$formattedYearEnd] = $yearBalance;
            $withdrawalBalances[$formattedYearEnd] = $withdrawalBalance;
            $depositBalances[$formattedYearEnd] = $depositBalance;
            $beginBalances[$formattedYearEnd] = $beginBalance;
        }

        return response()->json([
        'html' => view('reports.cash-position.perbank.yearly')
        ->with(compact(
            'bankAccounts',
            'dateRange',
            'yearBalances',
            'withdrawalBalances',
            'depositBalances',
            'beginBalances',
        ))->render(),
        ]);
    }
}
