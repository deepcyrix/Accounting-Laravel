<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Policies\CashPositionPolicy;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CashPositionxController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);

        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (!$latestAcct) {
            return redirect()->route(userside() . '.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        $organization = auser()->organization;
        $bankAccounts = BankAccount::organizationWide()->get();
        $banks = Bank::all();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for ' . $organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (!$dateRange[1]) {
                session()->flash('error', 'Invalid date range!' . json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $type = 'summary';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);

            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

                $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            $totalBalances = [];
            $dayBalances = [];
            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->sum('balance');

                $totalBalances[$date] = $bankAccounts->sum(function ($ba) use ($date) {
                    $balance = $ba->balances->where('date', $date)->sortBy('status')->first();
    
                    return rateCheck($ba->currency_code, $balance->balance ?? 0, $date);
                });

                foreach ($bankAccounts as $ba) {
                    $balance = $ba->balances->where('date', $date)->sortBy('status')->first();
                    $dayBalances[$date][$ba->id] = [
                        'balance' => $balance ? rateCheck($ba->currency_code, $balance->balance ?? 0, $date) : null,
                        'status' => $balance ? $balance->status : null,
                        // 'tooltip' => $ba->currency_code == 'USD' ? $balance->balance ?? 0 : null,
                    ];
                }
            }
            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'bankAccounts', 'period', 'dayBalances', 'totalBalances'));
        } else {
            $rangeValidators = [
                'weekly' => getValidWeeksFromRange($startDate, $endDate),
                'monthly' => getValidMonthsFromRange($startDate, $endDate),
                'quarterly' => getValidQuartersFromRange($startDate, $endDate),
                'annually' => getValidYearsFromRange($startDate, $endDate),
            ];

            $validRanges = $rangeValidators[$period];
            $endOfRanges = [];
           
            foreach ($validRanges as $rng) {
                array_push($endOfRanges, $rng['end_date']);
            }
            $dateRanges = $endOfRanges;
            
            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

                $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            $totalBalances = [];
            $dayBalances = [];
            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->sum('balance');

                $totalBalances[$date] = $bankAccounts->sum(function ($ba) use ($date) {
                    $balance = $ba->balances->where('date', $date)->sortBy('status')->first();
    
                    return rateCheck($ba->currency_code, $balance->balance ?? 0, $date);
                });

                foreach ($bankAccounts as $ba) {
                    $balance = $ba->balances->where('date', $date)->sortBy('status')->first();
                    $dayBalances[$date][$ba->id] = [
                        'balance' => $balance ? rateCheck($ba->currency_code, $balance->balance ?? 0, $date) : null,
                        'status' => $balance ? $balance->status : null,
                        // 'tooltip' => $ba->currency_code == 'USD' ? $balance->balance ?? 0 : null,
                    ];
                }
            }
            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'bankAccounts', 'period', 'dayBalances', 'totalBalances'));
        }
    }

    public function allbanks(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for ' . $organization->name],
        ];

        $type = 'allbanks';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (!$dateRange[1]) {
                session()->flash('error', 'Invalid date range!' . json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);

            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->sum('balance');
            }

            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'period'));
        } else {
            $rangeValidators = [
                'weekly' => getValidWeeksFromRange($startDate, $endDate),
                'monthly' => getValidMonthsFromRange($startDate, $endDate),
                'quarterly' => getValidQuartersFromRange($startDate, $endDate),
                'annually' => getValidYearsFromRange($startDate, $endDate),
            ];

            $validRanges = $rangeValidators[$period];
            $endOfRanges = [];
           
            foreach ($validRanges as $rng) {
                array_push($endOfRanges, $rng['end_date']);
            }
            $dateRanges = $endOfRanges;
            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'period'));
        }
    }

    public function perbank(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for ' . $organization->name],
        ];

        $type = 'perbank';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        
        $bankAccounts = BankAccount::organizationWide()
            ->get();
        $requestBankAccount = BankAccount::find(deobfuscate($request->bank_account));
        $activeBankAccount = $requestBankAccount ?? $bankAccounts[0];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (!$dateRange[1]) {
                session()->flash('error', 'Invalid date range!' . json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);

            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            $totalBalances = [];
            $dayBalances = [];
            foreach ($dateRanges as $date) {
                $beginnings[$date] = $balances->sum('balance');

                $totalBalances[$date] = $bankAccounts->sum(function ($ba) use ($date) {
                    $balance = $ba->balances->where('date', $date)->sortBy('status')->first();
    
                    return rateCheck($ba->currency_code, $balance->balance ?? 0, $date);
                });
            }

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances->where('date', $formattedDay)->sortBy('status')->first();
                $dayBalances[$formattedDay][$ba->id] = [
                    'balance' => $balance ? rateCheck($ba->currency_code, $balance->balance ?? 0, $formattedDay) : null,
                    'status' => $balance ? $balance->status : null,
                    // 'tooltip' => $ba->currency_code == 'USD' ? $balance->balance ?? 0 : null,
                ];
            }

            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'bankAccounts', 'activeBankAccount', 'dateRanges', 'period'));
        } else {
            $rangeValidators = [
                'weekly' => getValidWeeksFromRange($startDate, $endDate),
                'monthly' => getValidMonthsFromRange($startDate, $endDate),
                'quarterly' => getValidQuartersFromRange($startDate, $endDate),
                'annually' => getValidYearsFromRange($startDate, $endDate),
            ];

            $validRanges = $rangeValidators[$period];
            $endOfRanges = [];
           
            foreach ($validRanges as $rng) {
                array_push($endOfRanges, $rng['end_date']);
            }
            $dateRanges = $endOfRanges;
            $balances = BankBalance::organizationWide()
                ->whereIn('date', $dateRanges)
                ->when($request->bank_options == 'onlyConfirmed',
                    function ($query) {
                        return $query->whereStatus('confirmed');
                    })
                ->get();

            return view('reports.cash-positionx.index', compact('organization', 'breadcrumbs', 'type', 'bankAccounts', 'activeBankAccount', 'dateRanges', 'period'));
        }
    }
}
