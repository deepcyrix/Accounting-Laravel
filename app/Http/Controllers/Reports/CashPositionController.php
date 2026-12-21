<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\CashPosition\AsOfDateReportExport;
use App\Exports\Reports\CashPosition\SummaryReportExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Banking\BankAccount;
use App\Policies\CashPositionPolicy;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashPositionController extends Controller
{
    public function prepareSummaryData($request, $isPaginated = false)
    {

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

        $type = 'summary';
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $balanceStatus = $request->bank_options == 'onlyReconciled' ? 'reconciled' : null;
        $request->merge(['balanceStatus' => $balanceStatus]);
        $dateRanges = getDateRange($period, $startDate, $endDate);
        $endOfRanges = $dateRanges['end'];

        $bankAccounts = BankAccount::organizationWide()
            ->with('transactions')
            ->get();

        foreach ($dateRanges['start'] as $index => $startDate) {
            $endDate = $dateRanges['end'][$index];
            $previous_start_date = $index === 0 ? $startDate : $dateRanges['start'][$index - 1];
            $previous_end_date = $index === 0 ? $endDate : $dateRanges['end'][$index - 1];
            $totalBalances["$endDate"] = [
                'total' => 0,
                'status' => 'reconciled',
            ];
            $statuses = collect();
            foreach ($bankAccounts as $ba) {
                $opening_date = Carbon::parse($ba->opening_date);
                // Initialize the account status as reconciled
                $accountReconciled = true;
                $transaction = $ba->transactions()
                    ->whereBetween('date', [$startDate, $endDate])
                    ->orderByDesc('date')
                    ->when($balanceStatus, function ($query) {
                        $query->where('recon_status', 'reconciled');
                    })
                    ->orderByDesc('level')
                    ->first();

                if ($transaction) {
                    if ($ba->currency->iso_code === 'PHP') {
                        $balance = $transaction->balance;
                    } else {
                        $balance = $transaction->balance_converted_to_php;
                        $converted_balance = $transaction->balance;
                    }
                    $status = $transaction->recon_status;
                    if ($status === 'unreconciled') {
                        $accountReconciled = false;
                    }

                } elseif ($opening_date->between(Carbon::parse($startDate), Carbon::parse($endDate))) {
                    if ($ba->currency->iso_code === 'PHP') {
                        $balance = $ba->opening_balance;
                    } else {
                        $balance = $ba->opening_balance_converted_to_php;
                        $converted_balance = $ba->opening_balance;
                    }
                    $status = 'beginning';
                } else {
                    $balance = 0;
                    $previous_transaction = $ba->transactions()
                        ->where('date', '<=', $previous_end_date)
                        ->orderByDesc('date')
                        ->when($balanceStatus, function ($query) {
                            $query->where('recon_status', 'reconciled');
                        })
                        ->orderByDesc('level')
                        ->first();

                    if ($previous_transaction) {
                        if ($ba->currency->iso_code === 'PHP') {
                            $balance = $previous_transaction->balance;
                        } else {
                            $balance = $previous_transaction->balance_converted_to_php;
                            $converted_balance = $previous_transaction->balance;
                        }
                        $status = $previous_transaction->recon_status;
                        if ($status === 'unreconciled') {
                            $accountReconciled = false;
                        }
                    } elseif ($opening_date->lessThanOrEqualTo(Carbon::parse($previous_end_date))) {
                        if ($ba->currency->iso_code === 'PHP') {
                            $balance = $ba->opening_balance;
                        } else {
                            $balance = $ba->opening_balance_converted_to_php;
                            $converted_balance = $ba->opening_balance;
                        }
                        $status = 'beginning';
                    } else {
                        $balance = 0;
                        $status = null;
                    }
                }

                // Store the balance in the format "start - end" as the key
                $dayBalances["$endDate"][$ba->id] = [
                    'balance' => $balance,
                    'converted_balance' => $converted_balance ?? 0,
                    'status' => $status,
                    'account_status' => $accountReconciled ? 'reconciled' : 'unreconciled',
                ];

                $statuses->push($status);
                // $effectiveBalance = $balance !== 0 ? $balance : ($previous_balance ?? 0);
                $totalBalances["$endDate"]['total'] += $balance;
            }
            $containsUnrecon = $statuses->contains(fn ($status) => in_array($status, ['unreconciled']));
            $totalBalances["$endDate"]['status'] = $containsUnrecon ? 'unreconciled' : 'reconciled';
        }

        $bankAccounts = $this->sortSummaryRows(
            $bankAccounts,
            $dayBalances,
            $request->input('sort'),
            $request->input('direction', 'asc'),
        );

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'dateRanges',
            'endOfRanges',
            'bankAccounts',
            'period',
            'dayBalances',
            'totalBalances'
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);

        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (! $latestAcct) {
            return redirect()->route(userside().'.bank-accounts.index')
                ->withInfo('Please create Bank Account first..');
        }

        $data = $this->prepareSummaryData($request);

        return view('reports.cash-position.index',
            $data
        );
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
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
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
        $period = $request->period ? strtolower($request->period) : 'annually';
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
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

            // !important: add check if date is for beginning balance to override carry over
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

    public function prepareAsOfDateData($request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Position As of '.date('M d Y', strtotime($reportDate))],
        ];
        $type = 'as-of-date';
        $request->merge(['type' => $type]);
        $balanceStatus = $request->bank_options == 'onlyReconciled' ? 'reconciled' : null;
        $request->merge(['balanceStatus' => $balanceStatus]);
        $bankAccounts = BankAccount::organizationWide()
            ->with('transactions')
            ->get();

        $totalBalances = [
            'total' => 0,
            'status' => 'reconciled',
        ];
        $statuses = collect();
        foreach ($bankAccounts as $ba) {
            $opening_date = Carbon::parse($ba->opening_date);
            // Initialize the account status as reconciled
            $accountReconciled = true;
            $transaction = $ba->transactions()
                // ->whereBetween('date', [$startDate, $endDate])
                ->where('date', '<=', $reportDate)
                ->orderByDesc('date')
                ->when($balanceStatus, function ($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->orderByDesc('level')
                ->first();
            if ($transaction) {
                if ($ba->currency->iso_code == 'PHP') {
                    $balance = $transaction->balance;
                } else {
                    $balance = $transaction->balance_converted_to_php;
                    $converted_balance = $transaction->balance;
                }

                $status = $transaction->recon_status;
                if ($status === 'unreconciled') {
                    $accountReconciled = false;
                }

            } elseif ($opening_date->lessThanOrEqualTo(Carbon::parse($reportDate))) {
                if ($ba->currency->iso_code == 'PHP') {
                    $balance = $ba->opening_balance;
                } else {
                    $balance = $ba->opening_balance_converted_to_php;
                    $converted_balance = $ba->opening_balance;
                }

                $status = 'beginning';
            } else {
                $balance = 0;
                $status = null;
            }

            $dayBalances[$ba->id] = [
                'balance' => $balance,
                'converted_balance' => $converted_balance ?? 0,
                'status' => $status,
                'account_status' => $accountReconciled ? 'reconciled' : 'unreconciled',
            ];
            $statuses->push($status);
            $totalBalances['total'] += $balance;

        }
        $containsUnrecon = $statuses->contains(fn ($status) => in_array($status, ['unreconciled']));
        $totalBalances['status'] = $containsUnrecon ? 'unreconciled' : 'reconciled';

        $bankAccounts = $this->sortAsOfDateBankAccounts(
            $bankAccounts,
            $dayBalances,
            $request->input('sort'),
            $request->input('direction', 'asc'),
        );

        return compact(
            'breadcrumbs',
            'organization',
            'type',
            'bankAccounts',
            'dayBalances',
            'totalBalances',
            'reportDate'
        );
    }

    protected function sortAsOfDateBankAccounts($bankAccounts, $dayBalances, $sort, $direction)
    {
        $descending = $direction === 'desc';

        if ($sort === 'balance') {
            return $bankAccounts
                ->sortBy(function ($ba) use ($dayBalances) {
                    return (float) ($dayBalances[$ba->id]['balance'] ?? 0);
                }, SORT_REGULAR, $descending)
                ->values();
        }

        if ($sort === 'purpose') {
            return $bankAccounts
                ->sortBy(function ($ba) {
                    return strtolower($ba->description ?? '');
                }, SORT_REGULAR, $descending)
                ->values();
        }

        if ($sort === 'bank_account') {
            return $bankAccounts
                ->sortBy(function ($ba) {
                    return strtolower($ba->bank_filter ?? '');
                }, SORT_REGULAR, $descending)
                ->values();
        }

        return $bankAccounts;
    }

    public function sortSummaryRows($bankAccounts, $dayBalances, $sort, $direction)
    {
        $descending = $direction === 'desc';

        if ($sort && isset($dayBalances[$sort])) {
            return $bankAccounts
                ->sortBy(function ($ba) use ($dayBalances, $sort) {
                    return (float) ($dayBalances[$sort][$ba->id]['balance'] ?? 0);
                }, SORT_REGULAR, $descending)
                ->values();
        }

        if ($sort === 'purpose') {
            return $bankAccounts
                ->sortBy(function ($ba) {
                    return strtolower($ba->description ?? '');
                }, SORT_REGULAR, $descending)
                ->values();
        }

        if ($sort === 'bank_account') {
            return $bankAccounts
                ->sortBy(function ($ba) {
                    return strtolower($ba->bank_filter ?? '');
                }, SORT_REGULAR, $descending)
                ->values();
        }

        return $bankAccounts;
    }

    public function asOfDate(Request $request)
    {
        $this->authorize('view-any', CashPositionPolicy::class);

        $latestAcct = BankAccount::organizationWide()->active()->latest()->first();
        if (! $latestAcct) {
            return redirect()->route(userside().'.bank-accounts.index')
                ->withInfo('Please create Bank Account first..');
        }

        $data = $this->prepareAsOfDateData($request);

        return view('reports.cash-position.index',
            $data
        );
    }

    public function preparePdf($type = 'summary')
    {

        $start_date = date('M d Y', strtotime(request()->start_date ?? now()->startOfYear()->toDateString()));
        $end_date = date('M d Y', strtotime(request()->end_date ?? now()->endOfYear()->toDateString()));

        switch ($type) {
            case 'summary':
                $data = $this->prepareSummaryData(request());
                $documentView = 'reports.cash-position.summary.document-index';
                $filename = "{$data['organization']->name} Cash Position Summary";
                $reportTitle = 'Cash Position (Summary)';
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
                ]);
                break;
            case 'as-of-date':
                $data = $this->prepareAsOfDateData(request());
                $date = date('M d Y', strtotime($data['reportDate']));
                $documentView = 'reports.cash-position.as-of-date.document-index';
                $filename = "{$data['organization']->name} Cash Position";
                $reportTitle = "Cash Position as of $date";
                break;
                // case 'projects':
                //     $data = $this->prepareProjectsData(request());
                //     $documentView = "reports.cashflow-summary.document-all-projects";
                //     $filename = "{$data['organization']->name} All Projects Cashflow Summary";

                //     $reportTitle = "Cashflow Summary Report (All Projects)";
                //     break;
                // case 'detailed':
                //     $data = $this->prepareDetailedData(request());
                //     $documentView = "reports.cashflow-summary.document-per-project";
                //     $filename = "{$data['project']->name} Project Cashflow Summary";

                //     $reportTitle = "Cashflow Summary Report ({$data['project']->name})";
                //     break;
            default:
                $data = $this->prepareSummaryData(request());
                $documentView = 'reports.cash-position.summary.document-index';
                $filename = "{$data['organization']->name} Cash Position Summary";
                $reportTitle = 'Cash Position (Summary)';
                $period = ucfirst($data['period']);
                request()->merge([
                    'extra_details' => [
                        'date_range' => "$start_date - $end_date",
                        'period' => "({$period})",
                    ],
                ]);
                break;
        }

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', 'portrait');

        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 10,
            'margin-left' => 8,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename,
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request->type);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$data['filename'].'.pdf"',
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        if ($request->period_range) {
            $dateRange = explode(' - ', $request->period_range);
            if (! empty($dateRange[1])) {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
            }
        }

        $type = $request->type ?? 'summary';
        $period = $request->period ? strtolower($request->period) : 'annually';

        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));

        $reportDate = $request->reportDate ?? date('Y-m-d');

        $balanceStatus = $request->balanceStatus;

        switch ($type) {
            case 'summary':
                $exportClass = new SummaryReportExport($organization->id, $startDate, $endDate, $period, $balanceStatus,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cash-positions.index';
                break;
            case 'as-of-date':
                $exportClass = new AsOfDateReportExport($organization->id, $reportDate, $balanceStatus, request()->get('sort'), request()->get('direction', 'asc'));
                $returnRoute = 'portal.cash-positions.asOfDate';
                break;
                // case 'detailed':
                //     $exportClass = new DetailedReport($organization->id,$startDate,$endDate, $period);
                //     $returnRoute = 'portal.collection-summaries.detailed';
                //     break;
                // case 'per-customer':
                //     $exportClass = new PerCustomerReport($organization->id, $startDate, $endDate, $period, $customer);
                //     $returnRoute = 'portal.collection-summaries.perCustomer';
                //     break;
            default:
                $exportClass = new SummaryReportExport($organization->id, $startDate, $endDate, $period, $balanceStatus,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cash-positions.index';
                break;
        }

        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
