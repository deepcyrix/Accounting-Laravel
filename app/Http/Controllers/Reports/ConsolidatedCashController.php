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
        $startDate = now()->subDays(60);
        $endDate = now();

        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m-%d") as date'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits'),
                DB::raw('MIN(bank_balances.balance) as beginning_balance')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->whereBetween('bank_balances.date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $allBankBalances = $allBankBalances->filter(function ($balance) {
            return date('D', strtotime($balance->date)) === 'Fri';
        });

        return response()->json([
            'html' => view('reports.cash-position.consolidated.all-bank-weekly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function allbankMonthly(Request $request)
    {
        $date = now()->subMonths(6)->format('Y-m-d');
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
            'html' => view('reports.cash-position.consolidated.all-bank-monthly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function allbankQuarterly(Request $request)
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
        $startDate = now()->subDays(60);
        $endDate = now();

        $allBankBalances = DB::table('bank_balances')
            ->where('bank_balances.organization_id', auser()->active_organization_id)
            ->select(
                'bank_balances.bank_account_id',
                DB::raw('DATE_FORMAT(bank_balances.date, "%Y-%m-%d") as date'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "running" THEN bank_balances.balance END) as running_balance'),
                DB::raw('MAX(CASE WHEN bank_balances.status = "confirmed" THEN bank_balances.balance END) as ending_balance'),
                DB::raw('SUM(bank_transactions.withdrawal) as withdrawals'),
                DB::raw('SUM(bank_transactions.deposit) as deposits'),
                DB::raw('MIN(bank_balances.balance) as beginning_balance')
            )
            ->leftJoin('bank_transactions', function ($join) {
                $join->on('bank_transactions.bank_account_id', '=', 'bank_balances.bank_account_id')
                     ->on('bank_transactions.date', '=', 'bank_balances.date');
            })
            ->whereBetween('bank_balances.date', [$startDate, $endDate])
            ->groupBy('bank_balances.bank_account_id', 'date')
            ->orderBy('date')
            ->get();

        $allBankBalances = $allBankBalances->reject(function ($item) {
            $ba = BankAccount::find($item->bank_account_id);

            return $ba?->currency_code != 'PHP';
        })->filter(function ($balance) {
            return date('D', strtotime($balance->date)) === 'Fri';
        });

        return response()->json([
          'html' => view('reports.cash-position.consolidated.all-bank-weekly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function phpbankMonthly(Request $request)
    {
        $date = now()->subMonths(6)->format('Y-m-d');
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
          'html' => view('reports.cash-position.consolidated.all-bank-monthly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function phpbankQuarterly(Request $request)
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
          'html' => view('reports.cash-position.consolidated.all-bank-quarterly')->with(compact('allBankBalances'))->render(),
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

    // public function usdbankDaily(Request $request)
    // {
    //     $date = now()->subDays(30)->format('Y-m-d');
    //     $allBankBalances = DB::table('bank_balances')
    //         ->where('bank_balances.organization_id', auser()->active_organization_id)
    //         ->select(
    //             'bank_balances.bank_account_id',
    //             'bank_balances.date',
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

    //     $allBankBalances = $allBankBalances->reject(function ($item) {
    //         $ba = BankAccount::find($item->bank_account_id);
    //         if ($ba?->currency_code != 'USD') {
    //             return $item->bank_account_id;
    //         }
    //     });

    //     $currency = 'USD';

    //     return response()->json([
    //       'html' => view('reports.cash-position.consolidated.all-bank-daily')->with(compact('allBankBalances', 'currency'))->render(),
    //     ]);
    // }

    public function usdbankWeekly(Request $request)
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
          'html' => view('reports.cash-position.consolidated.all-bank-weekly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function usdbankMonthly(Request $request)
    {
        $date = now()->subMonths(6)->format('Y-m-d');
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
          'html' => view('reports.cash-position.consolidated.all-bank-monthly')->with(compact('allBankBalances'))->render(),
        ]);
    }

    public function usdbankQuarterly(Request $request)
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
          'html' => view('reports.cash-position.consolidated.all-bank-quarterly')->with(compact('allBankBalances'))->render(),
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
