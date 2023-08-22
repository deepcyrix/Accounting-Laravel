<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Policies\CashPositionPolicy;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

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

        return view(userSide() . '.reports.cash-position.index');
    }

    public function daily(Request $request)
    {
        // $balancesPerDay = DB::table('bank_balances')
        //     ->select('bank_account_id', 'date', 'status', DB::raw('MAX(balance) as balance'))
        //     ->where('organization_id', auser()->active_organization_id)
        //     // ->whereIn('status', ['confirmed', 'running'])
        //     ->where('date', '>=', now()->subDays(30)->toDateString())
        //     ->orderBy('bank_account_id', 'asc')
        //     ->groupBy('bank_account_id', 'date', 'status')
        //     ->orderByRaw('FIELD(status, "confirmed", "running", "beginning")')
        //     ->orderBy('date', 'asc')
        //     ->get();

        $startDate = now()->subDays(30)->toDateString();
        $endDate = now()->toDateString();
    
        $dateRange = Carbon::parse($startDate)->daysUntil($endDate)->toArray();
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                }
            ])
            ->get();
            //->where('date', '>=', now()->subDays(30)->toDateString())
        $totalBalances = [];
        $dayBalances = [];
        foreach ($dateRange as $day) {
            $formattedDay = $day->format('Y-m-d'); // Format the day as string
            $totalBalances[$formattedDay] = $bankAccounts->sum(function ($ba) use ($formattedDay) {
                return $ba->balances->where('date', $formattedDay)->first()->balance ?? 0;
            });

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->where('date', $formattedDay)->sortBy('status')->first();
                $dayBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $dayBalances[$formattedDay] = $dayBalance;
        }

        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.summary.daily')->with(compact('bankAccounts','dateRange','totalBalances','dayBalances'))->render(),
        ]);
    }

    public function weekly(Request $request)
    {
        // $balancesPerWeek = BankBalance::select(DB::raw('bank_account_id, YEAR(date) as year, WEEK(date) as week, status, MAX(date) as end_of_week, MAX(balance) as balance,date'))
        //     ->where('organization_id', auser()->active_organization_id)
        //     //->whereIn('status', ['confirmed', 'running'])
        //     ->where('date', '>=', now()->subWeeks(25))
        //     ->groupBy('bank_account_id', 'year', 'week', 'balance', 'status','date')
        //     ->orderBy('bank_account_id', 'asc')
        //     ->orderBy('status', 'desc')
        //     ->orderBy('year')
        //     ->orderBy('week')
        //     ->get();

        $startDate = now()->subWeeks(25)->startOfWeek()->toDateString(); // Start from 25 weeks ago
        $endDate = now()->toDateString();
    
        $dateRange = Carbon::parse($startDate)->weeksUntil($endDate)->toArray();
    
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate])->latest('date');
                }
            ])
            ->get();
    
        $totalBalances = [];
        $weekBalances = [];
        foreach ($dateRange as $week) {
            $formattedWeekEnd = $week->copy()->endOfWeek()->format('Y-m-d'); // End of the week
            foreach ($bankAccounts as $ba) {
                $latestBalance = $ba->balances->where('date', '=', $formattedWeekEnd)->first();
                $totalBalances[$formattedWeekEnd] = ($totalBalances[$formattedWeekEnd] ?? 0) + ($latestBalance ? $latestBalance->balance : 0);
            
                $balance = $ba->balances->where('date', $formattedWeekEnd)->sortBy('status')->first();
                $weekBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $weekBalances[$formattedWeekEnd] = $weekBalance;
        }
        
        //dd($dateRange,$endDate);

        $uniqueYears = [];
        $yearCounts = [];
        foreach($dateRange as $date){
            $year = $date->year;
            if (!in_array($year, $uniqueYears)) {
                $uniqueYears[] = $year;
                $yearCounts[$year] = 1;
            }
            else {
                $yearCounts[$year]++;
            }
        }
        

        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.summary.weekly')
          ->with(compact(
            'bankAccounts', 
            'dateRange', 
            'totalBalances',
            'latestBalances',
            'uniqueYears',
            'yearCounts',
            'weekBalances'
            ))->render(),
        ]);
    }

    public function monthly(Request $request)
    {
        // $balancesPerMonth = DB::table('bank_balances')
        //     ->select('bank_account_id', DB::raw('LAST_DAY(date) as month_ending_date'),DB::raw('DATE_FORMAT(date, "%Y-%m-01") as month_starting_date'), 'status', DB::raw('YEAR(date) as year'), DB::raw('MAX(balance) as balance'),'date')
        //     ->where('organization_id', auser()->active_organization_id)
        //     // ->whereIn('status', ['confirmed', 'running'])
        //     ->groupBy('bank_account_id', 'status', 'month_ending_date', 'year','month_starting_date','date')
        //     ->orderBy('bank_account_id', 'asc')
        //     ->orderBy('status', 'desc')
        //     ->orderBy('year', 'asc')
        //     ->orderBy('date','asc')
        //     ->get();

        $startDate = now()->startOfYear()->toDateString(); // Start of the current year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year
    
        $dateRange = Carbon::parse($startDate)->monthsUntil($endDate)->toArray();
    
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate])->latest('date');
                }
            ])
            ->get();
    
        $totalBalances = [];
        $monthBalances = [];
        foreach ($dateRange as $month) {
            $formattedMonthEnd = $month->copy()->endOfMonth()->format('Y-m-d'); // End of the month
            $previousMonthBalance = [];
            foreach ($bankAccounts as $ba) {
                //$latestBalance = $ba->balances->whereBetween('date', [$formattedMonthStart,$formattedMonthEnd])->first();
                $latestBalance = $ba->balances->where('date', '=', $formattedMonthEnd)->first();
                if (!isset($previousMonthBalance[$ba->id])) {
                    $previousMonthBalance[$ba->id] = $latestBalance ? $latestBalance->balance : 0;
                }
                $totalBalances[$formattedMonthEnd] = ($totalBalances[$formattedMonthEnd] ?? 0) + ($latestBalance ? $latestBalance->balance : $previousMonthBalance[$ba->id]);
                $previousMonthBalance[$ba->id] = $totalBalances[$formattedMonthEnd]; // Update previous month balance
                
                $balance = $ba->balances->where('date', $formattedMonthEnd)->sortBy('status')->first();
                $monthBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $monthBalances[$formattedMonthEnd] = $monthBalance;
        }
        //dd($totalBalances,$monthBalances);
        $uniqueYears = [];
        $yearCounts = [];
        foreach($dateRange as $date){
            $year = $date->year;
            if (!in_array($year, $uniqueYears)) {
                $uniqueYears[] = $year;
                $yearCounts[$year] = 1;
            }
            else {
                $yearCounts[$year]++;
            }
        }

        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.summary.monthly')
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
        // $years = [2022, 2023];
        // $quarter_end_dates = collect($years)
        //     ->flatMap(function ($year) {
        //         return getQuarterEndDates($year);
        //     })
        //     ->toArray();
        // $balancesPerQuarter = BankBalance::organizationWide()
        //     ->select(
        //         'bank_account_id',
        //         'date',
        //         'status',
        //         DB::raw('YEAR(date) as year'),
        //         DB::raw('QUARTER(date) as quarter'),
        //         DB::raw('MAX(balance) as balance')
        //     )
        //     // ->whereIn('status', ['confirmed', 'running'])
        //     // ->whereIn('date', $quarter_end_dates)
        //     ->latest('date')
        //     ->groupBy('bank_account_id', 'year', 'quarter', 'date','status')
        //     ->orderBy('status', 'desc')
        //     ->orderBy('quarter', 'asc')
        //     ->orderBy('year', 'asc')
        //     ->get();
        $startDate = now()->startOfYear()->subYears(1)->toDateString(); // Start of the previous year
        $endDate = now()->endOfYear()->toDateString(); // End of the current year
        
        $dateRange = Carbon::parse($startDate)->quartersUntil($endDate)->toArray();
        
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate])->latest('date');
                }
            ])
            ->get();
        
        $totalBalances = [];
        $previousQuarterBalances = [];
        $quarterBalances = [];
        foreach ($dateRange as $quarter) {
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d'); // End of the quarter
            foreach ($bankAccounts as $ba) {
                $latestBalance = $ba->balances->where('date', '=', $formattedQuarterEnd)->first();
                if (!isset($previousQuarterBalances[$ba->id])) {
                    $previousQuarterBalances[$ba->id] = $latestBalance ? $latestBalance->balance : 0;
                }
                //$totalBalances[$formattedQuarterEnd] = ($totalBalances[$formattedQuarterEnd] ?? 0) + ($latestBalance ? $latestBalance->balance : $previousQuarterBalances[$ba->id]);
                $totalBalances[$formattedQuarterEnd] = ($totalBalances[$formattedQuarterEnd] ?? 0) + ($latestBalance ? $latestBalance->balance : 0);
                $previousQuarterBalances[$ba->id] = $totalBalances[$formattedQuarterEnd]; // Update previous quarter balance
                
                $balance = $ba->balances->where('date', $formattedQuarterEnd)->sortBy('status')->first();
                $quarterBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $quarterBalances[$formattedQuarterEnd] = $quarterBalance;
        }

        $uniqueYears = [];
        $yearCounts = [];
        foreach($dateRange as $date){
            $year = $date->year;
            if (!in_array($year, $uniqueYears)) {
                $uniqueYears[] = $year;
                $yearCounts[$year] = 1;
            }
            else {
                $yearCounts[$year]++;
            }
        }

        return response()->json([
            'html' => view(userSide() . '.reports.cash-position.summary.quarterly')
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
        // $balancesPerYear = DB::table('bank_balances')
        //     ->select(
        //         'id',
        //         'bank_account_id',
        //         'date',
        //         'status',
        //         DB::raw('YEAR(date) as year'),
        //         DB::raw('MAX(date) as year_ending_date'),
        //         DB::raw('MAX(balance) as balance')
        //     )
        //     ->where('organization_id', auser()->active_organization_id)
        //     // ->whereIn('status', ['confirmed', 'running'])
        //     ->latest('date')
        //     ->groupBy('bank_account_id', 'year','status','date','id')
        //     ->orderBy('id','desc')
        //     ->orderBy('bank_account_id', 'asc')
        //     ->orderBy('year', 'asc')
        //     ->get();

        $startDate = now()->startOfYear()->subYears(3)->toDateString(); // Start of the past 2 years
        $endDate = now()->endOfYear()->toDateString(); // End of the current year
        
        $dateRange = Carbon::parse($startDate)->yearsUntil($endDate)->toArray();
        
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate])->latest('date');
                }
            ])
            ->get();
        
        $totalBalances = [];
        $previousYearBalances = [];
        $yearBalances = [];
        foreach ($dateRange as $year) {
            $formattedYearEnd = $year->copy()->endOfYear()->format('Y-m-d'); // End of the year
            foreach ($bankAccounts as $ba) {
                $latestBalance = $ba->balances->where('date', '<=', $formattedYearEnd)->first();
                if (!isset($previousYearBalances[$ba->id])) {
                    $previousYearBalances[$ba->id] = $latestBalance ? $latestBalance->balance : 0;
                }
                $totalBalances[$formattedYearEnd] = ($totalBalances[$formattedYearEnd] ?? 0) + ($latestBalance ? $latestBalance->balance : $previousYearBalances[$ba->id]);
                $previousYearBalances[$ba->id] = $totalBalances[$formattedYearEnd]; // Update previous year balance
                
                $balance = $ba->balances->where('date','<=', $formattedYearEnd)->sortBy('status')->first();
                $yearBalance[$ba->id] = [
                    'balance' => $balance ? $balance->balance : null,
                    'status' => $balance ? $balance->status : null,
                ];
            }
            $yearBalances[$formattedYearEnd] = $yearBalance;
        }
        //dd($yearBalances);
        return response()->json([
          'html' => view(userSide() . '.reports.cash-position.summary.yearly')
          ->with(compact(
            'bankAccounts',
            'dateRange', 
            'totalBalances',
            'yearBalances'
            ))->render(),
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
                DB::raw('MAX(CASE WHEN bank_balances.status = "beginning" THEN bank_balances.balance END) as beginning_balance'),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.per-bank')->with(compact('perBankBalances'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.all-bank')->with(compact('allBankBalances'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.php-bank')->with(compact('allBankBalancesPHP'))->render(),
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
          'html' => view(userSide() . '.reports.cash-position.consolidated.usd-bank')->with(compact('allBankBalancesUSD'))->render(),
        ]);
    }
}
