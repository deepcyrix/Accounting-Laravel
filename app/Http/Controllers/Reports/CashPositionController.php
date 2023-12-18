<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Banking\BankAccount;
use App\Policies\CashPositionPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashPositionController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', CashPositionPolicy::class);

        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (!$latestAcct) {
            return redirect()->route(userSide() . '.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        $bankAccounts = BankAccount::organizationWide()->get();
        $banks = Bank::all();
        return view('reports.cash-position.index', compact('banks', 'bankAccounts'));
    }

    public function daily(Request $request)
    {
        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();

        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                },
            ])
            ->get();
        $totalBalances = [];
        $previousDayBalances = [];
        $dayBalances = [];
        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d');
            $totalBalances[$formattedDay] = $bankAccounts->sum(function ($ba) use ($formattedDay) {
                $balance = $ba->balances->where('date', $formattedDay)->sortBy('status')->first();

                return rateCheck($ba->currency->iso_code, $balance->balance ?? 0, $formattedDay);
            });

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->where('date', $formattedDay)->sortBy('status')->first();
                $dayBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency->iso_code, $balance->balance ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                    // 'tooltip' => $ba->currency?->iso_code == 'USD' ? $balance->balance ?? 0 : null,
                ];
            }
            $dayBalances[$formattedDay] = $dayBalance;
        }

        return response()->json([
          'html' => view('reports.cash-position.summary.daily')->with(compact('bankAccounts', 'dateRange', 'totalBalances', 'dayBalances'))->render(),
        ]);
    }

    public function weekly(Request $request)
    {
        $startDate = now()->subWeeks(15)->startOfWeek()->toDateString(); // Start from 25 weeks ago
        $endDate = now()->toDateString();
        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $totalBalances = [];
        $previousWeekBalances = [];
        $weekBalances = [];

        foreach ($dateRange as $week) {
            $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d'); // End of the week
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEndx = $week->copy()->endOfWeek()->endOfDay()->format('Y-m-d H:i:s');

            foreach ($bankAccounts as $ba) {
                $balanceEntries = $ba->balances->whereBetween('date', [$formattedWeekStart, $formattedWeekEnd])->sortBy('status')->sortByDesc('date');

                $balance = $ba->balances->whereBetween('date', [$formattedWeekStart, $formattedWeekEndx])->sortBy('status')->sortByDesc('date')->first();

                $weekBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency->iso_code, $balance->balance, $balance->date) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $latestBalance = $balanceEntries->first();
                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBalanceRated = rateCheck($ba->currency->iso_code, $latestBalancer, $latestBalancerDate);

                if (!isset($previousWeekBalances[$ba->id])) {
                    $previousWeekBalances[$ba->id] = $latestBalanceRated;
                }
                $totalBalances[$formattedWeekEnd] = ($totalBalances[$formattedWeekEnd] ?? 0) + ($latestBalance ? $latestBalanceRated : $previousWeekBalances[$ba->id]);
                $previousWeekBalances[$ba->id] = $totalBalances[$formattedWeekEnd]; // Update previous year balance
            }
            $weekBalances[$formattedWeekEnd] = $weekBalance;
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.summary.weekly')
                ->with(compact(
                    'bankAccounts',
                    'dateRange',
                    'totalBalances',
                    'uniqueYears',
                    'yearCounts',
                    'weekBalances'
                ))->render(),
        ]);
    }

    public function monthly(Request $request)
    {
        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $totalBalances = [];
        $previousMonthBalances = [];
        $monthBalances = [];
        foreach ($dateRange as $month) {
            $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d'); // End of the month
            $formattedMonthStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthEndx = $month->copy()->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');

            foreach ($bankAccounts as $ba) {
                $balanceEntries = $ba->balances->whereBetween('date', [$formattedMonthStart, $formattedMonthEndx])->sortBy('status')->sortByDesc('date');

                $balance = $ba->balances->whereBetween('date', [$formattedMonthStart, $formattedMonthEndx])->sortBy('status')->sortByDesc('date')->first();

                $monthBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency->iso_code, $balance->balance, $balance->date) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $latestBalance = $balanceEntries->first();
                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBalanceRated = rateCheck($ba->currency->iso_code, $latestBalancer, $latestBalancerDate);

                if (!isset($previousMonthBalances[$ba->id])) {
                    $previousMonthBalances[$ba->id] = $latestBalanceRated;
                }

                // dd($previousMonthBalances);
                $totalBalances[$formattedMonthEnd] = ($totalBalances[$formattedMonthEnd] ?? 0) + ($latestBalance ? $latestBalanceRated : $previousMonthBalances[$ba->id]);
                $previousMonthBalances[$ba->id] = $totalBalances[$formattedMonthEnd];
            }
            $monthBalances[$formattedMonthEnd] = $monthBalance;
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
          'html' => view('reports.cash-position.summary.monthly')
          ->with(compact(
              'bankAccounts',
              'dateRange',
              'totalBalances',
              'uniqueYears',
              'yearCounts',
              'monthBalances'
          ))->render(),
        ]);
    }

    public function quarterly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year

        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $totalBalances = [];
        $previousQuarterBalances = [];
        $quarterBalances = [];
        foreach ($dateRange as $quarter) {
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d'); // End of the year
            $formattedQuarterStart = $quarter->copy()->startOfQuarter()->format('Y-m-d');
            $formattedQuarterEndx = $quarter->copy()->endOfQuarter()->endOfDay()->format('Y-m-d H:i:s');

            foreach ($bankAccounts as $ba) {
                $balanceEntries = $ba->balances->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndx])->sortBy('status')->sortByDesc('date');

                $balance = $ba->balances->whereBetween('date', [$formattedQuarterStart, $formattedQuarterEndx])->sortBy('status')->sortByDesc('date')->first();

                $quarterBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency->iso_code, $balance->balance, $balance->date) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $latestBalance = $balanceEntries->first();
                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBalanceRated = rateCheck($ba->currency->iso_code, $latestBalancer, $latestBalancerDate);

                if (!isset($previousQuarterBalances[$ba->id])) {
                    $previousQuarterBalances[$ba->id] = $latestBalanceRated;
                }

                $totalBalances[$formattedQuarterEnd] = ($totalBalances[$formattedQuarterEnd] ?? 0) + ($latestBalance ? $latestBalanceRated : $previousQuarterBalances[$ba->id]);
                $previousQuarterBalances[$ba->id] = $totalBalances[$formattedQuarterEnd];
            }
            $quarterBalances[$formattedQuarterEnd] = $quarterBalance;
        }

        $uniqueYears = collect($dateRange)->pluck('year')->unique()->values();
        $yearCounts = collect($dateRange)->groupBy('year')->map->count();

        return response()->json([
            'html' => view('reports.cash-position.summary.quarterly')
            ->with(compact(
                'bankAccounts',
                'dateRange',
                'totalBalances',
                'uniqueYears',
                'yearCounts',
                'quarterBalances'
            ))->render(),
        ]);
    }

    public function yearly(Request $request)
    {
        $startDate = now()->startOfYear()->subYears(3)->toDateString(); // Start of the past 2 years
        $endDate = now()->endOfYear()->toDateString(); // End of the current year
        $dateRange = Carbon::parse($startDate)->yearsUntil($endDate)->toArray();

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                },
            ])
            ->get();

        $totalBalances = [];
        $previousYearBalances = [];
        $yearBalances = [];

        foreach ($dateRange as $year) {
            $formattedYearEnd = $year->copy()->endOfYear()->format('Y-m-d'); // End of the year
            $formattedYearStart = $year->copy()->startOfYear()->format('Y-m-d');
            $formattedYearEndx = $year->copy()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');

            foreach ($bankAccounts as $ba) {
                $balanceEntries = $ba->balances->whereBetween('date', [$formattedYearStart, $formattedYearEnd])->sortBy('status')->sortByDesc('date');

                $balance = $ba->balances->whereBetween('date', [$formattedYearStart, $formattedYearEndx])->sortBy('status')->sortByDesc('date')->first();

                $yearBalance[$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency->iso_code, $balance->balance, $balance->date) : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $latestBalance = $balanceEntries->first();
                $latestBalancer = $latestBalance ? $latestBalance->balance : 0;
                $latestBalancerDate = $latestBalance ? $latestBalance->date : null;
                $latestBalanceRated = rateCheck($ba->currency->iso_code, $latestBalancer, $latestBalancerDate);

                if (!isset($previousYearBalances[$ba->id])) {
                    $previousYearBalances[$ba->id] = $latestBalanceRated;
                }
                $totalBalances[$formattedYearEnd] = ($totalBalances[$formattedYearEnd] ?? 0) + ($latestBalance ? $latestBalanceRated : $previousYearBalances[$ba->id]);
                $previousYearBalances[$ba->id] = $totalBalances[$formattedYearEnd]; // Update previous year balance
            }
            $yearBalances[$formattedYearEnd] = $yearBalance;
        }

        return response()->json([
          'html' => view('reports.cash-position.summary.yearly')
          ->with(compact(
              'bankAccounts',
              'dateRange',
              'totalBalances',
              'yearBalances'
          ))->render(),
        ]);
    }

    // public function perbank(Request $request)
    // {
    //     $date = now()->subDays(30)->format('Y-m-d');
    //     $perBankBalances = DB::table('bank_balances')
    //         ->where('bank_balances.organization_id', auser()->active_organization_id)
    //         ->select(
    //             'bank_balances.bank_account_id',
    //             'bank_balances.date',
    //             DB::raw('MAX(CASE WHEN bank_balances.status = "beginning" THEN bank_balances.balance END) as beginning_balance'),
    //             DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
    //             DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
    //             DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
    //             DB::raw('SUM(bank_transactions.deposit) as deposits')
    //         )
    //         ->leftJoin('bank_transactions', function ($join) {
    //             $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
    //                  ->on('bank_transactions.date', '=', 'bank_balances.date');
    //         })
    //         ->where('bank_balances.date', '>=', $date)
    //         ->groupBy('bank_balances.bank_account_id', 'bank_balances.date')
    //         ->get();

    //     return response()->json([
    //       'html' => view('reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
    //     ]);
    // }

    public function perbank(Request $request)
    {
        $date = now()->subDays(30)->format('Y-m-d');
        $perBankBalances = DB::table('bank_balances')
            ->join('bank_accounts', 'bank_accounts.id', '=', 'bank_balances.bank_account_id')
            ->where('bank_accounts.organization_id', auth()->user()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                'bank_balances.date',
                DB::raw('MAX(CASE WHEN bank_balances.status = "beginning" THEN bank_balances.balance END) as beginning_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits'),
                'bank_accounts.currency_iso_code' // Retrieve currency ISO code
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                    ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->where('bank_balances.date', '>=', $date)
            ->groupBy('bank_balances.bank_account_id', 'bank_balances.date', 'bank_accounts.currency_iso_code')
            ->get();

        $perBankBalances->transform(function ($balance) {
            dd($balance->bankAccount?->currency->iso_code);
            if ($balance->bankAccount?->currency->iso_code === 'USD') {
                $balance->withdrawals = $this->rateCheck($balance->currency_iso_code, $balance->withdrawals, $balance->date);
            }
            return $balance;
        });

        return response()->json([
            'html' => view('reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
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
          'html' => view('reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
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
          'html' => view('reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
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
          'html' => view('reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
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
          'html' => view('reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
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
          'html' => view('reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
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
          'html' => view('reports.cash-position.consolidated.usd-bank')->with(compact('allBankBalancesUSD'))->render(),
        ]);
    }
}
