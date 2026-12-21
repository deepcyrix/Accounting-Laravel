<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\CashFlowSummary\AllProject;
use App\Exports\Reports\CashFlowSummary\ByCategory\CategorySheets;
use App\Exports\Reports\CashFlowSummary\ConsolidatedReport;
use App\Exports\Reports\CashFlowSummary\PerProject\PerProject;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\CashflowSummaryFormRequest;
use App\Jobs\ProcessExport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Project;
use App\Models\Reports\CustomReport;
use App\Policies\CashFlowSummaryPolicy;
use App\Services\Reports\CashflowSummary\AllProjectsService;
use App\Services\Reports\CashflowSummary\PerProjectService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CashflowSummaryController extends Controller
{
    public function sortConsoRows(array $keys, array $rowValues, $sort, $direction)
    {
        if (! $sort || ! isset($rowValues[$keys[0]][$sort])) {
            return $keys;
        }

        $sortableKeys = ['invoice_collection', 'advance_collection', 'other_inflow'];
        $nonSortableKeys = array_diff($keys, $sortableKeys);

        $sorted = collect($sortableKeys)
            ->filter(fn ($key) => in_array($key, $keys))
            ->sortBy(function ($key) use ($rowValues, $sort) {
                return (float) ($rowValues[$key][$sort] ?? 0);
            }, SORT_REGULAR, $direction === 'desc')
            ->values()
            ->all();

        $result = [];
        $sortableIndex = 0;
        foreach ($keys as $key) {
            if (in_array($key, $sortableKeys)) {
                $result[] = $sorted[$sortableIndex++];
            } else {
                $result[] = $key;
            }
        }

        return $result;
    }

    public function prepareConsolidatedData(Request $request)
    {

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        // session()->forget('startDate');
        // session()->forget('endDate');
        // session()->forget('period');
        // session()->forget('perspective');
        // session()->put('perspective', request()->perspective);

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

        $type = 'conso';
        $request->merge(['type' => $type]);
        $period = $request->period ? strtolower($request->period) : 'annually';
        // session()->put('period', $period);
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        // session()->put('startDate', $startDate);
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        // session()->put('endDate',$endDate);

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators[$period];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $invoicesQuery = Invoice::organizationWide()
            ->with([
                'histories',
                'bankTransactions',
            ])
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->where(function ($query) use ($validRanges) {
                $query->whereHas('histories', function ($query) use ($validRanges) {
                    foreach ($validRanges as $rng) {
                        // $query->whereIn('date', $validRanges);
                        $query->orWhereBetween('date', [$rng['start_date'], $rng['end_date']]);
                    }

                });
            })
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->get();

        $receiptsQuery = AcknowledgementReceipt::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->get();

        $otherInflowsQuery = OtherInflow::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->whereNotNull('received_date')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            // ->where( function ($query) use ($validRanges) {
            //     // $query->whereIn('received_date', $validRanges);
            //     foreach ($validRanges as $rng) {
            //         $query->orWhereBetween('received_date', [$rng['start_date'], $rng['end_date']]);
            //     }
            // })
            ->get();

        $preloadPaymentRequests = PaymentRequest::organizationWide()
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved', 'Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->get();

        $preloadCashVouchers = CashVoucher::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function ($query) {
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            // ->whereIn('status', ['uploaded', 'approved'])
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['uploaded', 'approved']);
            })
            ->get();

        $preloadCheckVouchers = CheckVoucher::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function ($query) {
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['uploaded', 'approved']);
            })
            ->get();

        $preloadTelexVouchers = TelexVoucher::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function ($query) {
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['uploaded', 'approved']);
            })
            ->get();

        $preloadDisbursementVouchers = Voucher::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where(function ($query) {
                $query->doesntHave('paymentRequests');
            })
            ->whereHas('bankTransactions')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->whereIn('name', ['uploaded', 'approved']);
            })
            ->get();

        $preloadBudgetAllocations = BudgetAllocation::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Processed');
            })
            ->get();

        // Preload BankTransaction data for the date ranges
        $bankTransactionsVat = BankTransaction::organizationWide()
            ->where(function ($query) use ($validRanges) {
                foreach ($validRanges as $range) {
                    $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                }
            })
            ->where('recon_status', 'reconciled')
            ->where('vat_output', '>', 0)
            ->get()
            ->groupBy(function ($transaction) {
                return Carbon::parse($transaction->date)->format('Y-m-d');
            });

        $startOfRanges = [];
        $endOfRanges = [];
        $actual_invoice_collection = [];
        $sumActualInflows = [];
        $vatReserves = collect();
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();
            $paymentRequests = collect();
            $cashVouchers = collect();
            $checkVouchers = collect();
            $telexVouchers = collect();
            $disbursementVouchers = collect();
            $budgetAllocations = collect();
            array_push($endOfRanges, $range['end_date']);
            array_push($startOfRanges, $range['start_date']);

            $invoicesForRange = $invoicesQuery->filter(function ($invoice) use ($range) {
                // return $invoice->histories->contains(function ($history) use ($range) {
                //     return Carbon::parse($history->date)->between($range['start_date'], $range['end_date']);
                // });
                return $invoice->bankTransactions->contains(function ($transaction) use ($range) {
                    return Carbon::parse($transaction->date)->between($range['start_date'], $range['end_date']);
                });
            });
            $invoices = $invoicesForRange;
            $actual_invoice_collection[$range['end_date']] = $invoices->flatMap(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                return $invoice
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })->sum();

            $receiptsForRange = $receiptsQuery->filter(function ($receipt) use ($timeStampStart, $timeStampEnd) {
                return $receipt->bankTransactions->contains(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                    return Carbon::parse($transaction->date)
                        ->between($timeStampStart, $timeStampEnd);
                });
            });
            $receipts = $receiptsForRange;
            $actual_receipts[$range['end_date']] = $receipts->flatMap(function ($receipt) use ($timeStampStart, $timeStampEnd) {
                return $receipt
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
                ->sum();

            $otherInflowsForRange = $otherInflowsQuery->filter(function ($inflow) use ($timeStampStart, $timeStampEnd) {
                return $inflow->bankTransactions->contains(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                    return Carbon::parse($transaction->date)
                        ->between($timeStampStart, $timeStampEnd);
                });
            });
            $otherInflows = $otherInflowsForRange;
            $actual_other_inflows[$range['end_date']] = $otherInflows->flatMap(function ($inflow) use ($timeStampStart, $timeStampEnd) {
                return $inflow
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
                ->sum();

            $sumActualInflows[$range['end_date']] = $actual_invoice_collection[$range['end_date']] + $actual_receipts[$range['end_date']] + $actual_other_inflows[$range['end_date']];

            $paymentRequestsForRange = collect([]);
            foreach ($preloadPaymentRequests as $paymentRequest) {
                $transactions = $paymentRequest->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $paymentRequestsForRange->push($transaction);
                        }
                    }
                }
            }

            // Vouchers

            $cashVouchersForRange = collect([]);
            foreach ($preloadCashVouchers as $cashVoucher) {
                $transactions = $cashVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $cashVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $checkVouchersForRange = collect([]);
            foreach ($preloadCheckVouchers as $checkVoucher) {
                $transactions = $checkVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $checkVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $telexVouchersForRange = collect([]);
            foreach ($preloadTelexVouchers as $telexVoucher) {
                $transactions = $telexVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $telexVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $disbursementVouchersForRange = collect([]);
            foreach ($preloadDisbursementVouchers as $disbursementVoucher) {
                $transactions = $disbursementVoucher->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $disbursementVouchersForRange->push($transaction);
                        }
                    }
                }
            }

            $budgetAllocationsForRange = collect([]);
            foreach ($preloadBudgetAllocations as $budgetAllocation) {
                $transactions = $budgetAllocation->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($timeStampStart, $timeStampEnd)) {
                            $budgetAllocationsForRange->push($transaction);
                        }
                    }
                }
            }

            $budgetAllocations = $budgetAllocations->merge($budgetAllocationsForRange);
            $cashVouchers = $cashVouchers->merge($cashVouchersForRange);
            $checkVouchers = $checkVouchers->merge($checkVouchersForRange);
            $telexVouchers = $telexVouchers->merge($telexVouchersForRange);
            $disbursementVouchers = $disbursementVouchers->merge($disbursementVouchersForRange);
            $paymentRequests = $paymentRequests->merge($paymentRequestsForRange);
            $disbursements[$range['end_date']] = $paymentRequests->sum('pivot.allocated_amount')
                + $cashVouchers->sum('pivot.allocated_amount')
                + $checkVouchers->sum('pivot.allocated_amount')
                + $telexVouchers->sum('pivot.allocated_amount')
                + $disbursementVouchers->sum('pivot.allocated_amount')
                + $budgetAllocations->sum('pivot.allocated_amount');

            $vatReservesForRange = $bankTransactionsVat
                ->filter(function ($transactions) use ($range) {
                    return $transactions->contains(function ($transaction) use ($range) {
                        return $transaction->date->between($range['start_date'], $range['end_date']);
                    });
                });

            $vatReserves = $vatReserves->merge($vatReservesForRange);
            $vat_collections[$range['end_date']] = $vatReserves->sum('vat_output');

            $net_cash_flow[$range['end_date']] =
                ($sumActualInflows[$range['end_date']] - $disbursements[$range['end_date']]);
            -($vat_collections[$range['end_date']] ?? 0);
        }
        $dateRanges = $endOfRanges;

        foreach ($validRanges as $date) {
            $maxBalance = 0;
            $bankAccounts = BankAccount::organizationWide()
                ->active()
                ->with([
                    'transactions',
                ])
                ->whereHas('transactions')
                ->latest()
                ->get();

            foreach ($bankAccounts as $bankAccount) {
                $previousBalance = $bankAccount->transactions()
                    ->select('balance', 'date')
                    ->whereDate('date', '<', $date['start_date'])
                    ->where(function ($query) use ($date) {
                        // foreach ($validRanges as $range) {
                        // $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                        // }
                        $query->where('date', '<', $date['start_date'])
                            ->orWhere(function ($subQuery) use ($date) {
                                $subQuery->where('date', $date['start_date']);
                            });
                    })
                    ->where('recon_status', 'reconciled')
                    ->orderBy('date', 'desc')
                    ->orderBy('level', 'desc')
                    ->value('balance');
                // ->get()

                if ($previousBalance == null) {
                    $previousBalance = $bankAccount->opening_balance;
                }
                $maxBalance += $previousBalance;
            }

            $beginnings[$date['end_date']] = $maxBalance;
            $endings[$date['end_date']] = $beginnings[$date['end_date']] + ($net_cash_flow[$date['end_date']] ?? 0); // Ensure $net_cash_flow[$date] is defined
        }

        $consoRowKeys = ['invoice_collection', 'advance_collection', 'other_inflow', 'cash_inflow', 'disbursement'];
        if (request()->perspective == 'excluding_vat_perspective') {
            $consoRowKeys[] = 'vat';
        }
        $consoRowValues = [
            'invoice_collection' => $actual_invoice_collection,
            'advance_collection' => $actual_receipts,
            'other_inflow' => $actual_other_inflows,
            'cash_inflow' => $sumActualInflows,
            'disbursement' => $disbursements,
        ];
        if (request()->perspective == 'excluding_vat_perspective') {
            $consoRowValues['vat'] = $vat_collections;
        }
        $rowOrder = $this->sortConsoRows(
            $consoRowKeys,
            $consoRowValues,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );

        return compact('organization',
            'breadcrumbs',
            'type',
            'dateRanges',
            'actual_invoice_collection',
            'actual_receipts',
            'actual_other_inflows',
            'sumActualInflows',
            'disbursements',
            'vat_collections',
            'net_cash_flow',
            'beginnings',
            'endings',
            'period',
            'rowOrder',
            'consoRowValues'
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', CashFlowSummaryPolicy::class);

        $data = $this->prepareConsolidatedData($request);

        return view('reports.cashflow-summary.index',
            $data
        );
    }

    public function prepareProjectsData(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $type = 'projects';
        $request->merge(['type' => $type]);

        // Date range filter
        if ($request->report_date) {
            $request->merge([
                'end_date' => $request->report_date,
            ]);
        }
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $dateRanges = generateDateRange($startDate, $endDate);

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $projects = Project::organizationWide()
            ->with([
                'invoices',
                'otherInflows',
                'paymentRequests',
                'invoices.bankTransactions',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ]);
        $preloadPaymentRequests = PaymentRequest::organizationWide()
            ->whereHas('project')
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved', 'Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->whereBetween('request_date', [$startDate, $endDate])
            ->get();

        $allProjectsService = new AllProjectsService;
        $projects = $allProjectsService->sortAndPaginate(
            $projects,
            false,
            $request->get('sort'),
            $request->get('direction', 'asc'),
        );

        $invoicesQuery = Invoice::organizationWide()
            ->with([
                'histories',
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('project')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $otherInflowsQuery = OtherInflow::organizationWide()
            ->with([
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('project')
            ->whereNotNull('received_date')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $actual_invoice_collections = [];
        $actual_other_inflows = [];
        $actual_cash_inflows = [];
        $actual_disbursements = [];
        $net_cash_flow = [];

        foreach ($projects as $project) {
            $projectPaymentRequests = $preloadPaymentRequests->where('project_id', $project->id);
            $paymentRequests = collect([]);

            foreach ($projectPaymentRequests as $key => $paymentRequest) {
                // $vouchers = $paymentRequest->relatedVoucher();
                $transactions = $paymentRequest->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($startDate, $endDate)) {
                            $paymentRequests->push($transaction);
                        }
                    }
                }
            }

            $projectInvoices = $invoicesQuery->where('project_id', $project->id);
            $invoices = collect([]);
            foreach ($projectInvoices as $key => $invoice) {
                $transactions = $invoice->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($startDate, $endDate)) {
                            $invoices->push($transaction);
                        }
                    }
                }
            }

            $projectOtherInflows = $otherInflowsQuery->where('project_id', $project->id);
            $otherInflows = collect([]);
            foreach ($projectOtherInflows as $key => $otherInflow) {
                $transactions = $otherInflow->bankTransactions;

                if ($transactions->count() > 0) {
                    foreach ($transactions as $transaction) {
                        if ($transaction->date->between($startDate, $endDate)) {
                            $otherInflows->push($transaction);
                        }
                    }
                }
            }

            // $actual_other_inflows[$project->id] = $project->otherInflows->sum('total_expected_amt');
            $actual_invoice_collections[$project->id] = $invoices->sum('pivot.allocated_amount');
            $actual_other_inflows[$project->id] = $otherInflows->sum('pivot.allocated_amount');
            $actual_cash_inflows[$project->id] = $actual_invoice_collections[$project->id] + $actual_other_inflows[$project->id];
            $actual_disbursements[$project->id] = $paymentRequests->sum('pivot.allocated_amount');
            $net_cash_flow[$project->id] = $actual_cash_inflows[$project->id] - $actual_disbursements[$project->id];
        }

        $sumActualInvoiceCollections = array_sum($actual_invoice_collections);
        $sumActualOtherInflow = array_sum($actual_other_inflows);
        $sumActualCashInflow = array_sum($actual_cash_inflows);
        $sumActualDisbursements = array_sum($actual_disbursements);
        $sumNetCashFlow = array_sum($net_cash_flow);

        return [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'projects' => $projects,
            'endDate' => $endDate,
            'actual_invoice_collections' => $actual_invoice_collections,
            'actual_other_inflows' => $actual_other_inflows,
            'actual_cash_inflows' => $actual_cash_inflows,
            'actual_disbursements' => $actual_disbursements,
            'net_cash_flow' => $net_cash_flow,
            'sumActualInvoiceCollections' => $sumActualInvoiceCollections,
            'sumActualOtherInflow' => $sumActualOtherInflow,
            'sumActualCashInflow' => $sumActualCashInflow,
            'sumActualDisbursements' => $sumActualDisbursements,
            'sumNetCashFlow' => $sumNetCashFlow,
        ];
    }

    public function projects(Request $request)
    {
        $this->authorize('view-any', CashFlowSummaryPolicy::class);

        $data = $this->prepareProjectsData(request());

        return view('reports.cashflow-summary.index', $data);
    }

    /**
     *  CATEGORY METHODS START
     */
    public function prepareByCategoryData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $type = 'by-category';
        $request->merge(['type' => $type]);

        $reportDate = request()->report_date ?
            date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');

        $categories = Category::organizationWide()
            ->with('descendants')
            ->get();

        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'cashflow-summary')
            ->orderBy('created_at')
            ->get();

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'reportDate',
            'categories',
            'custom_reports'
        );
    }

    public function byCategory(Request $request)
    {
        $this->authorize('view-any', CashFlowSummaryPolicy::class);

        $data = $this->prepareByCategoryData($request);

        return view('reports.cashflow-summary.index', $data);
    }

    public function store(CashflowSummaryFormRequest $request)
    {
        DB::beginTransaction();

        $organization = auser()->organization;
        $reports = CustomReport::organizationWide()
            ->where('slug', 'cashflow-summary')
            ->get();

        // Temporary max scenario can create
        if ($reports->count() == 5) {
            return redirect()
                ->route('portal.cashflow.by-category')
                ->withWarning('Maximum Reports has been reached.');
        }

        try {

            $custom_report = new CustomReport;
            $custom_report->organization_id = $organization->id;
            $custom_report->name = 'Cashflow Summary';
            $custom_report->slug = 'cashflow-summary';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
                ['key' => 'categories'],
                [
                    'organization_id' => $organization->id,
                    'value' => json_encode($request->categories),
                    'value_type' => 'json',
                ]
            );

            DB::commit();

            return redirect()
                ->route('portal.cashflow.by-category')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Creating Cashflow Summary Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.cashflow.by-category')
                ->withDanger(
                    'Report could not be saved. No changes were made.
                Please contact your system administrator if the issue continues.'
                );
        }
    }

    public function edit($cipher)
    {
        $id = decrypt($cipher);
        $report = CustomReport::organizationWide()
            ->where('id', $id)
            ->with('configurations')
            ->firstOrFail();

        return response()->json([
            'report' => $report,
        ]);
    }

    public function update(CashflowSummaryFormRequest $request, $cipher)
    {
        DB::beginTransaction();

        $organization = auser()->organization;

        try {

            $id = decrypt($cipher);
            $custom_report = CustomReport::findOrFail($id);
            $custom_report->organization_id = $organization->id;
            $custom_report->name = 'Cashflow Summary';
            $custom_report->slug = 'cashflow-summary';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
                ['key' => 'categories'],
                [
                    'organization_id' => $organization->id,
                    'value' => json_encode($request->categories),
                    'value_type' => 'json',
                ]
            );

            DB::commit();

            return redirect()
                ->route('portal.cashflow.by-category')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Updating Cashflow Summary Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.cashflow.by-category')
                ->withDanger(
                    'Report could not be updated. No changes were made.
                Please contact your system administrator if the issue continues.'
                );
        }
    }

    public function destroy($cipher)
    {
        $id = decrypt($cipher);
        $report = CustomReport::organizationWide()
            ->where('id', $id)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $report->delete();
        // tracelog($allocation, 'deleted');

        return redirect()
            ->route('portal.cashflow.by-category')
            ->withSuccess('Scenario entry deleted!');
    }

    /**
     *  CATEGORY METHODS END
     */
    public function prepareDetailedData(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for '.$organization->name],
        ];

        $projects = Project::organizationWide()->get();
        $type = 'detailed';
        $request->merge(['type' => $type]);

        $project_code = $request->project !== null ? $request->project : '';
        $requestProject = Project::when($project_code, function ($query, $project_code) {
            $query->whereCode($project_code);
        })
            ->first();

        $project = $requestProject ?? ($projects->isNotEmpty() ? $projects->first() : null);
        if (! $project) {
            // Handle the case where there are no projects and no request project
            return redirect()->route('portal.projects.index')
                ->withDanger('No projects found.');
        }
        session()->put('project', $project->id);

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

        $period = $request->period ? strtolower($request->period) : 'daily';
        request()->merge(['period' => $period]);
        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'daily' => getValidDailyFromRange($startDate, $endDate),
            'weekly' => getValidWeeksFromRange($startDate, $endDate),
            'monthly' => getValidMonthsFromRange($startDate, $endDate),
            'quarterly' => getValidQuartersFromRange($startDate, $endDate),
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];

        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $validRanges = $rangeValidators[$period];
        $endOfRanges = [];
        $invoices = collect();
        $actual_invoices = collect();
        $otherInflows = collect();
        $vatReserves = collect();
        $paymentRequests = collect();

        $preloadPaymentRequests = $project->paymentRequests()
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankTransactions',
            ])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->get();
        // Preload invoices with histories
        $preloadInvoices = $project->invoices()
            ->with(['histories', 'customer', 'bankTransactions'])
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('histories', function ($query) use ($validRanges) {
                foreach ($validRanges as $range) {
                    $query->orWhereBetween('date', [$range['start_date'], $range['end_date']]);
                }
            })
            ->get();
        // Preload other inflows
        $preloadOtherInflows = $project->otherInflows()
            ->whereNotNull('received_date')
            ->with('bankTransactions')
            ->when(! empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();

        $actual_invoice_collections = [];
        $actual_other_inflows = [];
        $actual_cash_inflows = [];
        $actual_disbursements = [];
        $net_cash_flow = [];
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::createFromFormat('Y-m-d', $range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::createFromFormat('Y-m-d', $range['end_date'])->endOfDay();

            array_push($endOfRanges, $range['end_date']);

            $invoicesForRange = $preloadInvoices
                ->filter(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                    return $invoice
                        // ->histories
                        ->bankTransactions
                        ->contains(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                            return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                        });
                });

            $filteredInvoices = $invoicesForRange->map(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                $filteredBankTransactions = $invoice
                    ->bankTransactions
                    ->filter(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                    });

                return [
                    'customer' => $invoice->customer?->entry,
                    'category' => $invoice->category,
                    'code' => $invoice->code,
                    'description' => $invoice->invoiceItems()->first()?->description,
                    'transactions' => $filteredBankTransactions->map(function ($history) {
                        return [
                            'date' => $history->date,
                            'amount' => $history->pivot->allocated_amount,
                        ];
                    }),
                ];
            });
            $invoices = $invoices->merge($filteredInvoices);
            $actual_invoices = $invoicesForRange;
            $actual_invoice_collections[$range['end_date']] = $actual_invoices->sum(function ($invoice) use ($timeStampStart, $timeStampEnd) {
                return $invoice
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->sum('pivot.allocated_amount');
            });

            $otherInflowsForRange = $preloadOtherInflows
                ->filter(function ($inflow) use ($timeStampStart, $timeStampEnd) {
                    // return Carbon::parse($inflow->received_date)
                    //     ->between($range['start_date'], $range['end_date']);
                    return $inflow->bankTransactions->contains(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)
                            ->between($timeStampStart, $timeStampEnd);
                    });
                });
            $otherInflows = $otherInflowsForRange;
            $actual_other_inflows[$range['end_date']] = $otherInflows->flatMap(function ($inflow) use ($timeStampStart, $timeStampEnd) {
                return $inflow
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->pluck('pivot.allocated_amount');
            })
                ->sum();
            // $actual_other_inflows[$range['end_date']] = $otherInflows->sum('total_expected_amt');

            $sumActualInflows[$range['end_date']] = $actual_invoice_collections[$range['end_date']] + $actual_other_inflows[$range['end_date']];

            $paymentRequestsForRange = $preloadPaymentRequests
                ->filter(function ($paymentRequest) use ($timeStampStart, $timeStampEnd) {
                    return $paymentRequest
                        ->bankTransactions
                        ->contains(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                            return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                        });
                });

            $filteredPaymentRequests = $paymentRequestsForRange->map(function ($paymentRequest) use ($timeStampStart, $timeStampEnd) {
                $filteredBankTransactions = $paymentRequest
                    ->bankTransactions
                    ->filter(function ($transaction) use ($timeStampStart, $timeStampEnd) {
                        return Carbon::parse($transaction->date)->between($timeStampStart, $timeStampEnd);
                    });

                return [
                    'payee' => $paymentRequest->payee?->entry,
                    'code' => $paymentRequest->code,
                    'description' => $paymentRequest->purpose,
                    'transactions' => $filteredBankTransactions->map(function ($history) {
                        return [
                            'date' => $history->date,
                            'amount' => $history->pivot->allocated_amount,
                        ];
                    }),
                ];
            });

            $paymentRequests = $paymentRequests->merge($filteredPaymentRequests);
            $actualPaymentRequests = $paymentRequestsForRange;
            $disbursements[$range['end_date']] = $actualPaymentRequests->sum(function ($paymentRequest) use ($timeStampStart, $timeStampEnd) {
                return $paymentRequest
                    ->bankTransactions
                    ->whereBetween('date', [$timeStampStart, $timeStampEnd])
                    ->sum('pivot.allocated_amount');
            });

            $net_cash_flow[$range['end_date']] =
                    ($sumActualInflows[$range['end_date']] - $disbursements[$range['end_date']]);
            // - ($vat_collections[$range['end_date']] ?? 0);
        }

        $dateRanges = $endOfRanges;

        $perProjectService = new PerProjectService;
        $sort = $request->get('sort');
        $direction = $request->get('direction', 'asc');
        $invoices = $perProjectService->sortInvoices($invoices, $sort, $direction);
        $preloadOtherInflows = $perProjectService->sortOtherInflows($preloadOtherInflows, $sort, $direction);
        $paymentRequests = $perProjectService->sortPaymentRequests($paymentRequests, $sort, $direction);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'projects',
            'project',
            'period',
            'dateRanges',
            'invoices',
            'preloadOtherInflows',
            'paymentRequests',
            'actual_invoice_collections',
            'actual_other_inflows',
            'disbursements',
            'sumActualInflows',
            'disbursements',
            'net_cash_flow',
        );
    }

    public function detailed(Request $request)
    {
        $this->authorize('view-any', CashFlowSummaryPolicy::class);

        $data = $this->prepareDetailedData(request());
        // Check if $data is an instance of RedirectResponse
        if ($data instanceof RedirectResponse) {
            return $data;  // If it's a redirect, proceed with it
        }

        return view('reports.cashflow-summary.index', $data);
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

        if ($request->report_date) {
            $request->merge([
                'end_date' => $request->report_date,
            ]);
        }

        $type = request()->get('type', 'conso');

        if ($type === 'conso') {
            $period = $request->period ? strtolower($request->period) : 'annually';
            $defaultStart = now()->startOfYear()->toDateString();
            $defaultEnd = now()->endOfYear()->toDateString();
        } elseif ($type === 'projects') {
            $period = $request->period ? strtolower($request->period) : 'daily';
            $defaultStart = now()->subMonths(12)->toDateString();
            $defaultEnd = now()->endOfYear()->toDateString();
        } else {
            $period = $request->period ? strtolower($request->period) : 'daily';
            $defaultStart = now()->subDays(6)->toDateString();
            $defaultEnd = now()->toDateString();
        }

        $startDate = date('Y-m-d', strtotime($request->start_date ?? $defaultStart));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? $defaultEnd));
        $reportDate = $request->get('reportDate', $request->get('report_date', now()->endOfYear()->format('Y-m-d')));
        $perspective = request()->get('perspective') ?? 'inflows_and_outflow_perspective';

        // Session Parameter Detailed
        $project = session()->get('project');

        $categories = request()->get('categories');

        switch ($type) {
            case 'conso':
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $perspective, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cashflow.summary';
                break;
            case 'projects':
                $exportClass = new AllProject($organization->id, $startDate, $endDate, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cashflow.projects';
                break;
            case 'detailed':
                $exportClass = new PerProject($organization->id, $startDate, $endDate, $period, $project, $categories);
                $returnRoute = 'portal.cashflow.detailed';
                break;
            case 'by-category':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request

                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $exportClass = new CategorySheets(
                    $organization->id,
                    $custom_report,
                    $reportDate,
                    $has_breakdowns,
                );
                $returnRoute = 'portal.cashflow.by-category';

                break;
            default:
                $exportClass = new ConsolidatedReport($organization->id, $startDate, $endDate, $period, $perspective, $categories,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.cashflow.summary';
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

    public function preparePdf($type = 'projects')// Change default to 'conso' later
    {
        switch ($type) {
            case 'conso':
                $data = $this->prepareConsolidatedData(request());
                $documentView = 'reports.cashflow-summary.conso.document';
                $filename = "{$data['organization']->name} Consolidated Cashflow Summary";
                $reportTitle = 'Cashflow Summary Report (Consolidated)';
                break;
            case 'projects':
                $data = $this->prepareProjectsData(request());
                $documentView = 'reports.cashflow-summary.all-projects.document';
                $filename = "{$data['organization']->name} All Projects Cashflow Summary";

                $reportTitle = 'Cashflow Summary Report (All Projects)';
                break;
            case 'detailed':
                $data = $this->prepareDetailedData(request());
                $documentView = 'reports.cashflow-summary.per-project.document';
                $filename = "{$data['project']->name} Project Cashflow Summary";

                $reportTitle = "Cashflow Summary Report ({$data['project']->name})";
                break;
            case 'by-category':
                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $data = $this->prepareByCategoryData(request());
                $documentView = 'reports.cashflow-summary.by-category.document';
                $filename = "{$data['organization']->name} Project Cashflow Summary ({$custom_report->label_name})";

                $reportTitle = "Cashflow Summary Report ({$custom_report->label_name})";

                request()->merge([
                    'report_id' => $custom_report->id,
                ]);
                break;
            default:
                $data = $this->prepareConsolidatedData(request());
                $documentView = 'reports.cashflow-summary.conso.document';
                $filename = "{$data['organization']->name} Consolidated Cashflow Summary";
                $reportTitle = 'Cashflow Summary Report (Consolidated)';
                break;
        }

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', 'landscape');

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
}
