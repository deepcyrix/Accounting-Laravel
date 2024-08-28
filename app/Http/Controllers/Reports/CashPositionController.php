<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Policies\CashPositionPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashPositionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);

        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (! $latestAcct) {
            return redirect()->route(userside().'.bank-accounts.index')
                ->with('info', 'Please create Bank Account first..');
        }

        $organization = auser()->organization;
        $bankAccounts = BankAccount::organizationWide()->get();
        $banks = Bank::all();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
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
        $balanceStatus = $request->bank_options == 'onlyConfirmed' ? 'confirmed' : '';
        $dateRanges = $this->getDateRange($period, $startDate, $endDate);

        $filter = function ($query) {
            return $query->where('status', 'confirmed');
        };

        $totalBalances = [];
        $dayBalances = [];
        foreach ($dateRanges as $date) {
            $totalBalances[$date] = $bankAccounts->sum(function ($ba) use ($date, $balanceStatus, $filter) {
                $balance = $ba->balances()
                    ->when($balanceStatus == 'confirmed', $filter)
                    ->where('status', '!=', 'beginning')
                    ->where('date','<=', $date)
                    // ->sortBy(function ($balance) {
                    //     //'confirmed' status to make it come first
                    //     return $balance->status === 'confirmed' ? 0 : 1;
                    // })
                    ->latest('date')
                    ->first();

                return rateCheck($ba->currency_code, $balance->balance ?? 0, $date);
            });

            foreach ($bankAccounts as $ba) {
                $balance = $ba->balances()
                    ->where('date','<=', $date)
                    ->latest('date')
                    ->where('status', '!=', 'beginning')
                    ->when($balanceStatus == 'confirmed', $filter)
                    // ->sortBy(function ($balance) {
                    //     //'confirmed' status to make it come first
                    //     return $balance->status === 'confirmed' ? 0 : 1;
                    // })
                    ->first();
                $dayBalances[$date][$ba->id] = [
                    'balance' => $balance ?
                        rateCheck($ba->currency_code, $balance->balance ?? 0, $date) : null,
                    'status' => $balance ? $balance->status : null,
                    // 'tooltip' => $ba->currency_code == 'USD' ? $balance->balance ?? 0 : null,
                ];
            }
        }

        return view('reports.cash-position.index', compact('organization', 'breadcrumbs', 'type', 'dateRanges', 'bankAccounts', 'period', 'dayBalances', 'totalBalances'));
    }

    public function allbanks(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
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

        $type = 'allbanks';
        $perspective = $request->perspective ? strtolower($request->perspective) : 'all';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        $balanceStatus = $request->bank_options == 'onlyConfirmed' ? 'confirmed' : '';
        $dateRanges = $this->getDateRange($period, $startDate, $endDate);

        $currCode = $request->perspective;
        $filterCurrency = function ($query) use ($currCode) {
            return $query->where('currency_code', $currCode);
        };

        $bankAccounts = BankAccount::organizationWide()
            ->when($currCode != 'all', $filterCurrency)
            ->get();
        $balanceStatus = $request->bank_options == 'onlyConfirmed' ? 'confirmed' : '';
        $filter = function ($query) {
            return $query->where('status', 'confirmed');
        };

        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        $beginBalances = [];

        foreach ($dateRanges as $date) {
            $dateMinus = date('Y-m-d', strtotime($date.' -1 day'));
            $dayBalances[$date] = ['balance' => 0, 'status' => ''];
            $withdrawalBalances[$date] = ['balance' => 0, 'status' => ''];
            $depositBalances[$date] = ['balance' => 0, 'status' => ''];
            $beginBalances[$date] = ['balance' => 0, 'status' => ''];

            foreach ($bankAccounts as $ba) {
                $currencyCode = $ba->currency_code;

                $balance = $ba->balances()->where('date', $date)
                    ->when($balanceStatus == 'confirmed', $filter)
                    ->orderBy('status', 'desc')->latest('created_at')->first();

                $previous = $ba->balances()->where('date', $dateMinus)
                    ->when($balanceStatus == 'confirmed', $filter)
                    ->latest('date')->orderBy('status', 'desc')->first();

                $beginning = $ba->balances()
                    ->where('status', 'beginning')->first();

                $dayBalances[$date]['balance'] += $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $date) : 0;
                $dayBalances[$date]['status'] = $balance ? $balance->status : '';

                if ($date == $beginning->date) {
                    $beginBalances[$date]['balance'] += $beginning ? rateCheck($currencyCode, $beginning->balance, $date) : 0;
                    $beginBalances[$date]['status'] = $beginning ? $beginning->status : '';
                } else {
                    $beginBalances[$date]['balance'] += $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $dateMinus) : 0;
                    $beginBalances[$date]['status'] = $previous ? $previous->status : '';
                }

                $withdrawalBalances[$date]['balance'] += $ba->transactions()->where('date', $date)->sum('withdrawal');
                $withdrawalBalances[$date]['status'] = $balance ? $balance->status : '';

                $depositBalances[$date]['balance'] += $ba->transactions()->where('date', $date)->sum('deposit');
                $depositBalances[$date]['status'] = $balance ? $balance->status : '';
            }
        }

        return view('reports.cash-position.index', compact('organization', 'breadcrumbs', 'type', 'bankAccounts', 'dayBalances', 'perspective', 'beginBalances', 'withdrawalBalances', 'depositBalances', 'dateRanges', 'period'));
    }

    public function perbank(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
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

        $type = 'perbank';
        $period = $request->period ? strtolower($request->period) : 'daily';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));
        $dateRanges = $this->getDateRange($period, $startDate, $endDate);

        $bankAccounts = BankAccount::organizationWide()
            ->get();
        $requestBankAccount = BankAccount::find(deobfuscate($request->bank_account));
        $ba = $requestBankAccount ?? $bankAccounts[0];

        $balanceStatus = $request->bank_options == 'onlyConfirmed' ? 'confirmed' : '';
        $filter = function ($query) {
            return $query->where('status', 'confirmed');
        };

        $beginBalances = [];
        $dayBalances = [];
        $withdrawalBalances = [];
        $depositBalances = [];
        foreach ($dateRanges as $date) {
            $dateMinus = date('Y-m-d', strtotime($date.' -1 day'));

            $currencyCode = $ba->currency_code;
            $balance = $ba->balances()
                ->when($balanceStatus == 'confirmed', $filter)
                ->where('date', $date)->orderBy('status', 'desc')
                ->latest('created_at')->first();

            $previous = $ba->balances()
                ->when($balanceStatus == 'confirmed', $filter)
                ->where('date', $dateMinus)->latest('date')
                ->orderBy('status', 'desc')->first();

            $beginning = $ba->balances()
                ->where('status', 'beginning')->first();

            $dayBalances[$date] = [
                'balance' => $balance ? rateCheck($currencyCode, $balance->balance ?? 0, $date) : null,
                'status' => $balance ? $balance->status : null,
            ];

            //!important: add check if date is for beginning balance to override carry over
            if ($date == $beginning->date) {
                $beginBalances[$date] = [
                    'balance' => $beginning ? rateCheck($currencyCode, $beginning->balance, $date) : null,
                    'status' => $beginning ? $beginning->status : null,
                ];
            } else {
                $beginBalances[$date] = [
                    'balance' => $previous ? rateCheck($currencyCode, $previous->balance ?? 0, $dateMinus) : null,
                    'status' => $previous ? $previous->status : null,
                ];
            }

            $withdraw = $ba->transactions()->where('date', $date)
                ->get()->unique('id')->sum('withdrawal');
            $withdrawalBalances[$date] = [
                'balance' => $withdraw ? rateCheck($currencyCode, $withdraw ?? 0, $date) : null,
                'status' => $balance ? $balance->status : null,
            ];
            $deposit = $ba->transactions()->where('date', $date)
                ->get()->unique('id')->sum('deposit');
            $depositBalances[$date] = [
                'balance' => $balance ? rateCheck($currencyCode, $deposit ?? 0, $date) : null,
                'status' => $balance ? $balance->status : null,
            ];
        }

        return view('reports.cash-position.index', compact('organization', 'breadcrumbs', 'type', 'bankAccounts', 'ba', 'dayBalances', 'beginBalances', 'withdrawalBalances', 'depositBalances', 'dateRanges', 'period'));
    }

    public function getDateRange($period, $startDate, $endDate)
    {
        if ($period == 'daily') {
            $dateRanges = generateDateRange($startDate, $endDate);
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
        }

        return $dateRanges;
    }

    public function sync()
    {
        $accounts = BankAccount::organizationWide()->get();
        foreach ($accounts as $account) {
            $startTransaction = $account->beginning_entry;
            $latestDate = Carbon::parse($startTransaction->date);
            $currentDate = Carbon::now();

            while ($latestDate->lessThanOrEqualTo($currentDate)) {
                $latestDateFormatted = $latestDate->format('Y-m-d');
                $latestTransaction = $account->transactions()->where('date', '<=', $latestDateFormatted)
                    ->latest('date')
                    ->orderBy('level', 'desc')
                    ->first();
                if (! $latestTransaction) {
                    $latestTransaction = $account->balances()->where('date', '<=', $latestDateFormatted)
                        ->latest('date')->first();
                }
                $latestDatebalanceEntry = BankBalance::accountWide($account->id)
                    ->dateWide($latestDateFormatted)->get();
                $countEntries = $latestDatebalanceEntry->where('status', 'running')->count();
                if ($countEntries >= 1) {
                    foreach ($latestDatebalanceEntry->where('status', 'running') as $entry) {
                        $entry->delete();
                        $countEntries -= 1;
                    }
                }
                if ($countEntries == 0) {
                    $bb = BankBalance::create([
                        'organization_id' => $account->organization_id,
                        'bank_account_id' => $account->id,
                        'date' => $latestDateFormatted,
                        'balance' => $latestTransaction->balance,
                        'status' => 'running',
                    ]);
                }
                $latestDate->addDays(1);
            }
        }

        return redirect()
            ->route('portal.cash-positions.index')
            ->withSuccess('Bank balances history synced to date..');
    }
}
