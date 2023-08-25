<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class PerBankCashController extends Controller
{
    public function perbankDaily(Request $request)
    {
        //$datex = now()->subDays(30)->format('Y-m-d');
        // $bankAccounts = DB::table('bank_balances')
        // ->where('bank_balances.organization_id', auser()->active_organization_id)
        // ->select(
        //     'bank_transactions.id',
        //     'bank_balances.bank_account_id',
        //     'bank_balances.date',
        //     'bank_balances.status',
        //     DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
        //     DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
        //     'bank_transactions.withdrawal',
        //     'bank_transactions.deposit',
        // )
        // ->leftJoin('bank_transactions', function ($join) {
        //     $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //          ->on('bank_transactions.date', '=', 'bank_balances.date');
        // })
        // ->where('bank_balances.date', '>=', $datex)
        // ->groupBy('bank_balances.bank_account_id', 'bank_balances.date','bank_balances.status','bank_transactions.id','bank_transactions.withdrawal',
        // 'bank_transactions.deposit',)
        // ->orderBy('bank_balances.date','asc')
        // ->get()
        //             ->groupBy('bank_account_id');
        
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
                }
            ])
            ->get();
        
        $beginBalances = [];
        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d'); // Format the day as string
            //$formattedDayMinus = $day->subDays(1)->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->where('date', $formattedDay)->sortBy('status')->first();
                $balancex = $ba->balances()->where('date','<',$formattedDay)->latest('date')->orderBy('id','desc')->first();
                $dayBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];
                
                $withdraw = $ba->balances->where('date', $formattedDay)->sortBy('status')->sum('withdrawal');
                //dd($ba->balances->where('date', $formattedDay)->sortBy('status'));
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->balances->where('date', $formattedDay)->sortBy('status')->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $balance ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $dayBalances[$formattedDay] = $dayBalance;
            $withdrawalBalances[$formattedDay] = $withdrawalBalance;
            $depositBalances[$formattedDay] = $depositBalance;
            $beginBalances[$formattedDay] = $beginBalance;
        }
        //dd($dayBalances,$withdrawalBalances,$depositBalances);


        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.perbank.daily')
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
        // $startDate = now()->subWeeks(25);
        // $endDate = now()->endOfWeek();

        // $perBankBalances = DB::table('bank_balances')
        //     ->where('bank_balances.organization_id', auth()->user()->active_organization_id)
        //     ->select(
        //         'bank_balances.bank_account_id',
        //         DB::raw('DATE_ADD(DATE_SUB(bank_balances.date, INTERVAL WEEKDAY(bank_balances.date) DAY), INTERVAL 4 DAY) as end_of_week'),
        //         DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
        //         DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
        //         DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
        //         DB::raw('SUM(bank_transactions.deposit) as deposits')
        //     )
        //     ->leftJoin('bank_transactions', function ($join) {
        //         $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //             ->on('bank_transactions.date', '=', 'bank_balances.date');
        //     })
        //     ->whereBetween('bank_balances.date', [$startDate, $endDate])
        //     ->groupBy('bank_balances.bank_account_id', 'end_of_week')
        //     ->get();

        // $perBanks = BankAccount::organizationWide()
        //     ->with([
        //         'balances' => function ($query) use ($startDate, $endDate) {
        //             $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
        //             $query->leftJoin('bank_transactions', function ($join) {
        //                 $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //                     ->on('bank_transactions.date', '=', 'bank_balances.date');
        //             });
        //             $query->select(
        //                 'bank_balances.bank_account_id',
        //                 'bank_balances.date',
        //                 DB::raw('DATE_ADD(DATE_SUB(bank_balances.date, INTERVAL WEEKDAY(bank_balances.date) DAY), INTERVAL 4 DAY) as end_of_week'),
        //                 'bank_balances.balance',
        //                 'bank_transactions.withdrawal',
        //                 'bank_transactions.deposit',
        //                 'bank_transactions.id',
        //                 DB::raw('YEAR(bank_balances.date) as year'),
        //                 DB::raw('WEEK(bank_balances.date) as week')
        //             );
        //             $query->groupBy(
        //                 'bank_balances.bank_account_id',
        //                 'end_of_week',
        //                 'bank_balances.date',
        //                 'bank_balances.balance',
        //                 'bank_transactions.withdrawal',
        //                 'bank_transactions.deposit',
        //                 'bank_transactions.id',
        //                 'year', 
        //                 'week',
        //             );
        //             $query->orderBy('year');
        //             $query->orderBy('week');
        //             $query->orderBy('bank_balances.date', 'asc');
        //         }
        //     ])
        //     ->orderBy('id','desc')
        //     ->get();

        //     $balancesPerWeek = BankBalance::select(
        //         DB::raw('bank_balances.bank_account_id, YEAR(bank_balances.date) as year, WEEK(bank_balances.date) as week, status, MAX(bank_balances.date) as end_of_week, MAX(bank_balances.balance) as balance'),
        //         'bank_transactions.withdrawal',
        //         'bank_transactions.deposit',
        //         'bank_transactions.id',
        //         'bank_balances.date'
        //         )
        //         ->where('bank_balances.organization_id', auser()->active_organization_id)
        //         ->whereIn('status', ['confirmed', 'running'])
        //         ->where('bank_balances.date', '>=', now()->subWeeks(25))
        //         ->leftJoin('bank_transactions', function ($join) {
        //             $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //                 ->on('bank_transactions.date', '=', 'bank_balances.date');
        //         })
        //         ->groupBy('bank_account_id', 'year', 'week', 'bank_balances.balance', 'status','bank_transactions.withdrawal',
        //         'bank_transactions.deposit','bank_transactions.id','bank_balances.date')
        //         ->orderBy('bank_account_id', 'desc')
        //         ->orderBy('status', 'desc')
        //         ->orderBy('year')
        //         ->orderBy('week')
        //         ->latest('bank_balances.date')
        //         ->get();
        $startDate = now()->subWeeks(25)->startOfWeek()->toDateString(); // Start from 25 weeks ago
        $endDate = now()->toDateString();
    
        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                    $query->leftJoin('bank_transactions', function ($join) {
                        $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                        ->on('bank_transactions.date', '=', 'bank_balances.date');
                    });
                }
            ])
            ->get();
        
        $beginBalances = [];
        $weekBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $week) {
            $formattedWeekStart = $week->copy()->startOfWeek()->format('Y-m-d');
            $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d');
            $formattedWeekMinus = $week->copy()->subWeeks(1)->endOfWeek()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->whereBetween('date', [$formattedWeekStart,$formattedWeekEnd])->sortByDesc('date')->sortBy('status')->first();
                $balancex = $ba->balances->whereBetween('date',[$formattedWeekMinus,$formattedWeekEnd])->sortBy('date')->first();
                $weekBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];
                
                $withdraw = $ba->balances->whereBetween('date', [$formattedWeekStart,$formattedWeekEnd])->sortBy('status')->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->balances->whereBetween('date', [$formattedWeekStart,$formattedWeekEnd])->sortBy('status')->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $balance ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $weekBalances[$formattedWeekEnd] = $weekBalance;
            $withdrawalBalances[$formattedWeekEnd] = $withdrawalBalance;
            $depositBalances[$formattedWeekEnd] = $depositBalance;
            $beginBalances[$formattedWeekEnd] = $beginBalance;
        }
        //dd($weekBalances,$withdrawalBalances,$depositBalances,$beginBalances,$dateRange);

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.weekly')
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
        // $date = now()->subMonths(8)->format('Y-m-d');
        // $perBankBalances = DB::table('bank_balances')
        //     ->where('bank_balances.organization_id', auth()->user()->active_organization_id)
        //     ->select(
        //         'bank_balances.bank_account_id',
        //         DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m") AS month'),
        //         DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) AS running_balance'),
        //         DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) AS ending_balance'),
        //         DB::raw('SUM(bank_transactions.withdrawal) AS withdrawals'),
        //         DB::raw('SUM(bank_transactions.deposit) AS deposits')
        //     )
        //     ->leftJoin('bank_transactions', function ($join) {
        //         $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //             ->on('bank_transactions.date', '=', 'bank_balances.date');
        //     })
        //     ->where('bank_balances.date', '>=', $date)
        //     ->groupBy('bank_balances.bank_account_id', 'month')
        //     ->get();
        
        // $balancesPerMonth = DB::table('bank_balances')
        //     ->select('bank_balances.bank_account_id', DB::raw('LAST_DAY(bank_balances.date) as month_ending_date'),DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m-01") as month_starting_date'), 'bank_balances.status', DB::raw('YEAR(bank_balances.date) as year'), DB::raw('MAX(bank_balances.balance) as balance'),
        //         'bank_transactions.withdrawal',
        //         'bank_transactions.deposit',
        //         'bank_transactions.id',)
        //     ->where('bank_balances.organization_id', auser()->active_organization_id)
        //     // ->whereIn('status', ['confirmed', 'running'])
        //     ->leftJoin('bank_transactions', function ($join) {
        //         $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
        //             ->on('bank_transactions.date', '=', 'bank_balances.date');
        //     })
        //     ->groupBy('bank_balances.bank_account_id', 'bank_balances.status', 'month_ending_date', 'year','month_starting_date',
        //         'bank_transactions.withdrawal',
        //         'bank_transactions.deposit',
        //         'bank_transactions.id',)
        //     ->orderBy('bank_balances.bank_account_id', 'desc')
        //     ->orderBy('status', 'desc')
        //     ->orderBy('year', 'asc')
        //     ->get();

        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year
    
        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('bank_balances.date', [$startDate, $endDate]);
                    $query->leftJoin('bank_transactions', function ($join) {
                        $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                        ->on('bank_transactions.date', '=', 'bank_balances.date');
                    });
                }
            ])
            ->get();
        
        $beginBalances = [];
        $monthBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRange as $month) {
            $formattedMonthStart = $month->copy()->startOfMonth()->format('Y-m-d');
            $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d');
            $formattedMonthMinus = $month->copy()->subMonths(1)->endOfMonth()->format('Y-m-d');

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->whereBetween('date', [$formattedMonthStart,$formattedMonthEnd])->sortBy('status')->sortByDesc('date')->first();
                $balancex = $ba->balances->whereBetween('date',[$formattedMonthMinus,$formattedMonthEnd])->sortBy('date')->first();
                // if($formattedMonthStart == '2023-02-01'){
                //     dd($balance,$balancex,$formattedMonthEnd,$formattedMonthStart,$formattedMonthMinus,$ba->balances->whereBetween('date',[$formattedMonthMinus,$formattedMonthEnd]));
                // }
                
                $monthBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];

                $beginBalance[$ba->id] = [
                    'balance' => $balancex ? $balancex->balance : null,
                    'status' => $balancex ? $balancex->status : null,
                ];
                
                $withdraw = $ba->balances->whereBetween('date', [$formattedMonthStart,$formattedMonthEnd])->sortBy('status')->sum('withdrawal');
                $withdrawalBalance[$ba->id] = [
                    'balance' => $withdraw ? $withdraw : null,
                    'status' => $balance ? $balance->status : null,
                ];
                $deposit = $ba->balances->whereBetween('date', [$formattedMonthStart,$formattedMonthEnd])->sortBy('status')->sum('deposit');
                $depositBalance[$ba->id] = [
                    'balance' => $balance ? $deposit : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $monthBalances[$formattedMonthEnd] = $monthBalance;
            $withdrawalBalances[$formattedMonthEnd] = $withdrawalBalance;
            $depositBalances[$formattedMonthEnd] = $depositBalance;
            $beginBalances[$formattedMonthEnd] = $beginBalance;
        }

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.monthly')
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
            ->groupBy('bank_balances.bank_account_id', 'year', 'quarter', 'bank_balances.date','bank_balances.status',
                'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',)
            ->orderBy('bank_balances.status', 'desc')
            ->orderBy('quarter', 'asc')
            ->orderBy('year', 'asc')
            ->get();

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.perbank.quarterly')->with(compact('perBankBalances','balancesPerQuarter'))->render(),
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
            ->groupBy('bank_balances.bank_account_id', 'year','bank_balances.status','bank_balances.date','bank_transactions.id',
            'bank_transactions.withdrawal',
                'bank_transactions.deposit',
                'bank_transactions.id',)
            ->orderBy('bank_transactions.id','desc')
            ->orderBy('bank_balances.bank_account_id', 'asc')
            ->orderBy('year', 'asc')
            ->get();


        return response()->json([
        'html' => view(userSide() . '.reports.cash-position.perbank.yearly')->with(compact('perBankBalances','balancesPerYear'))->render(),
        ]);
    }
}
