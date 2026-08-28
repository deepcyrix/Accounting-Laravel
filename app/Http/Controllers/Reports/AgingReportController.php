<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\Aging\Detailed;
use App\Exports\Reports\Aging\PerCustomer;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Models\Core\Category;
use App\Models\Inflows\AccountStatement;
use App\Models\Inflows\Invoice;
use App\Policies\AgingReportPolicy;
use App\Services\Reports\ArAgingReport\DetailedService;
use App\Services\Reports\ArAgingReport\PerCustomerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class AgingReportController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', AgingReportPolicy::class);

        return redirect()->route(userside().'.aging-reports.detailedReport');
    }

    protected function prepareDetailedReportData(Request $request, $isPaginated = true)
    {
        $this->authorize('view-any', AgingReportPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Account Receivables Aging Report for ' . $organization->name],
        ];

        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate);

        $search = $request->get('search', '');
        session()->forget('category');
        $invoiceCategory = $request->get('select_invoices', '');
        session()->put('category', $invoiceCategory);
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $sort = $request->get('sort', 'defaultSort');
        $direction = $request->get('direction', 'asc');

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Invoice::organizationWide()
            ->search($search)
            ->with([
                'customer',
                'project',
                'histories',
                'statusFlags' => function ($query) use ($reportDate) {
                    $query->where('date', '<=', $reportDate)
                        ->orWhere('name', 'Tax certificate on-hand');
                }
            ])
            ->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                $query->where('date', '<=', $reportDate);
            }], 'collection_history_invoice.amount')
            ->withSum(['statusFlags as tax_on_hand' => function ($query) use ($reportDate) {
                $query->where('name', 'Tax certificate on-hand')
                    ->where('date', '<=', $reportDate);
            }], 'invoices.ewt')
            ->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->where('inv_date', '<=', $reportDate->copy())
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when($invoiceCategory, function ($query, $invoiceCategory) {
                return $query->where('category', $invoiceCategory);
            })
            ->where(function ($query) use ($reportDate) {
                // Regular invoices with the allowed statuses
                $query->whereHas('statusFlags', function ($q) use($reportDate) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                // OR invoices with "Tax certificate on-hand" regardless of when that status was created
                ->orWhereHas('statusFlags', function ($q) use($reportDate) {
                    // $q->where('date', '<=', $reportDate);
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('id', function ($q) use($reportDate) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                // ->where('status_flags.date', '>=', $reportDate)
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                ;
            })
            ->orderBy('due_date')
            ->groupBy('invoices.id', 'invoices.code');

        $detailedService = new DetailedService();
        // $invoiceRep = $query
        //     ->get();
        $invoices = $detailedService->sortAndPaginate($query, $isPaginated, $reportDate, $sort, $direction);
        $invoiceRep = $detailedService->sortAndPaginate($query, false, $reportDate, $sort, $direction);

        $taxCredOnHand = $invoiceRep->sum('tax_on_hand');

        $taxCredReceivalble = $invoiceRep->filter(function ($invoice) {
            return $invoice->tax_code_id !== null && $invoice->tax_on_hand == 0;
        })->sum('ewt');
        $gross_amount = $invoiceRep->sum('adjusted_total');
        $total_collected_receivable = $invoiceRep->sum('paid_amount');
        $unpaid_amount = $gross_amount - $total_collected_receivable - $taxCredOnHand;
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        $total_cash_balance = $unpaid_amount - $taxCredReceivalble;

        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->startOfDay()->copy())
            ->map(function ($item) use ($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

            return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('date', '<=', $reportDate)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return compact(
            'organization',
            'breadcrumbs',
            'invoices',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'ninetyDaysAgo',
            'reportDate',
            'taxCredReceivalble',
            'total_collected_receivable',
            'total_cash_balance',
        );
    }

    public function detailedReport(Request $request)
    {
        $data = $this->prepareDetailedReportData($request);

        if ($request->ajax()) {
            return view('reports.aging-report.detailed.table', compact('invoices'));
        }

        return view('reports.aging-report.detailed.index', $data);
    }


    public function preparePerCustomerData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Per Customer Account Receivables Aging Report for '.$organization->name],
        ];

        $search = $request->get('search', '');
        $invoiceCategory = $request->get('select_invoices', '');
        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate);
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $sort = $request->get('sort', 'defaultSort');
        $direction = $request->get('direction', 'desc');

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory){
                    $query->organizationWide();
                    $query->withValidStatus($reportDate);
                    $query->where('inv_date', '<=', $reportDate->copy());
                    $query->orderBy('due_date');
                    $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                        return $query->where('category', $invoiceCategory);
                    });
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                    $query->with([
                        'statusFlags' => function ($query) use ($reportDate) {
                            $query->where('date', '<=', $reportDate)
                                ->orWhere('name', 'Tax certificate on-hand');
                        }
                    ]);
                    $query->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                        $query->where('date', '<=', $reportDate);
                    }], 'collection_history_invoice.amount');
                    $query->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                        $query->where('amount_type', 'decrease');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                    $query->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                        $query->where('amount_type', 'increase');
                        $query->where('date', '<=', $reportDate);
                        $query->whereHas('latestStatus', function ($query_status) {
                            $query_status->where('name', 'Approve');
                        });
                    }], 'debit_notes.total_amount');
                },
            ])
            ->whereHas('invoices', function ($query) use ($reportDate, $invoiceCategory) {
                $query->organizationWide();
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy());
                $query->orderBy('due_date');
            })
            ->withSum(['invoices as unpaidTotal' => function ($query) use ($reportDate, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->selectRaw('SUM(total - (SELECT COALESCE(SUM(ch.pivot_amount), 0)
                                    FROM collection_histories ch
                                    WHERE ch.invoice_id = invoices.id
                                    AND ch.date <= ?))', [$reportDate]);
            }], 'total')
            ->withSum(['invoices as taxOnHand' => function ($query) use ($reportDate, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->whereHas('statusFlags', function ($q) use ($reportDate) {
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('date', '<=', $reportDate);
                });
            }], 'ewt')
            ->withSum(['invoices as currentx' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->where('due_date', '>=', $reportDate->copy());
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ->withSum(['invoices as days30' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(30), $reportDate->copy()->subDays(1)]);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ->withSum(['invoices as days60' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(60), $reportDate->copy()->subDays(30)]);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ->withSum(['invoices as days90' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->whereBetween('due_date', [$reportDate->copy()->subDays(90), $reportDate->copy()->subDays(60)]);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ->withSum(['invoices as over90' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy())
                    ->where('due_date', '<', $reportDate->copy()->subDays(90));
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ->withSum(['invoices as grandTotal' => function ($query) use ($reportDate, $allCategoryIds, $invoiceCategory) {
                $query->when($invoiceCategory, function ($query, $invoiceCategory) {
                    return $query->where('category', $invoiceCategory);
                });
                $query->withValidStatus($reportDate);
                $query->where('inv_date', '<=', $reportDate->copy());
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'total')
            ;

        $perCustomerService = new PerCustomerService();
        $customers = $perCustomerService->sortAndPaginate($query, $isPaginated, $reportDate, $sort, $direction);

        $invoiceRep = Invoice::organizationWide()
            ->when($invoiceCategory, function ($query, $invoiceCategory) {
                return $query->where('category', $invoiceCategory);
            })
            ->withSum(['histories as paid_amount' => function ($query) use ($reportDate) {
                $query->where('date', '<=', $reportDate);
            }], 'collection_history_invoice.amount')
            ->withSum(['statusFlags as tax_on_hand' => function ($query) use ($reportDate) {
                $query->where('name', 'Tax certificate on-hand')
                    ->where('date', '<=', $reportDate);
            }], 'invoices.ewt')
            ->withSum(['debitNotes as total_decrease' => function($query) use($reportDate){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($reportDate){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $reportDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->search($search)
            ->withValidStatus($reportDate)
            ->groupBy('invoices.id', 'invoices.code')
            ->get()
            ->map(function($invoice){
                $invoice->adjusted_total = $invoice->total + $invoice->total_increase - $invoice->total_decrease;
                return $invoice;
            })
            ->filter(function($invoice) use($reportDate) {
                $unpaidAmount = $invoice->adjusted_total - $invoice->paid_amount - $invoice->tax_on_hand;
                return $unpaidAmount > 0;
            });
        $taxCred = $invoiceRep->sum('ewt');
        $gross_amount = $invoiceRep->sum('adjusted_total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->sum('paid_amount');
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                // return $item->adjusted_total - $item->paid_amount;
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })
            ->sum();

        $grand_total = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $allocatedAmount = $item->paid_amount;

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->tax_on_hand;

                return $remainingAmount - $taxOnHand;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return compact(
            'organization',
            'breadcrumbs',
            'reportDate',
            'customers',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'grand_total'
        );
    }

    public function perCustomer(Request $request)
    {
        $this->authorize('view-any', AgingReportPolicy::class);

        $data = $this->preparePerCustomerData($request);

        // if ($request->ajax()) {
        //     return view('reports.aging-report.per-customer.table', compact('customers'));
        // }

        return view('reports.aging-report.per-customer.index', $data);
    }

    public function prepareStatementData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Aging Report for '.$organization->name],
        ];

        $search = $request->get('search', '');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $queryCustomers = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) {
                    // $query->where('due_date', '<=', $reportDate);
                    // $query->where('due_date', '<=', Carbon::now());
                    $query->whereIn('collection_status', ['unpaid', 'partial']);
                },
            ])
            ->get();
        $customers = $queryCustomers->mapWithKeys(fn($c) => [$c->id => $c->entry])->toArray();
        $person = null;
        $request->session()->forget('customer');

        $startdate = Carbon::now()->subMonths(2);
        $enddate = Carbon::now()->addDays(5);
        $statement = null;
        $taxCred = null;
        $gross_amount = null;
        $unpaid_amount = null;
        $collected_amount = null;

        if ($request->has('datesx')) {
            $ranges = explode(' - ', $request->datesx);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

            if ($request->has('customer')) {
                $person = Customer::where('id', $request->customer)
                    ->with([
                        'invoices' => function ($query) use ($startdate, $enddate) {
                            // $query->whereIn('collection_status', ['unpaid', 'partial']);
                            $query->whereHas('statusFlags', function ($q) {
                                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                                    ->where('id', function ($q) {
                                        $q->selectRaw('MAX(id)')
                                            ->from('status_flags')
                                            ->whereColumn('flaggable_id', 'invoices.id')
                                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                    });
                            });
                            $query->where(function ($query) {
                                $query->whereHas('statusFlags', function ($q) {
                                    $q->where('name', 'Fully collected')
                                        ->whereNotNull('tax_code_id');
                                })
                                ->orWhereDoesntHave('statusFlags', function ($q) {
                                    $q->where('name', 'Fully collected');
                                });
                            });
                            $query->whereBetween('inv_date', [$startdate->startOfDay(), $enddate->endOfDay()]);

                            $query->withSum(['debitNotes as total_decrease' => function($query) use($enddate){
                                $query->where('amount_type', 'decrease');
                                $query->where('date', '<=', $enddate);
                                $query->whereHas('latestStatus', function ($query_status) {
                                    $query_status->where('name', 'Approve');
                                });
                            }], 'debit_notes.total_amount');
                            $query->withSum(['debitNotes as total_increase' => function($query) use($enddate){
                                $query->where('amount_type', 'increase');
                                $query->where('date', '<=', $enddate);
                                $query->whereHas('latestStatus', function ($query_status) {
                                    $query_status->where('name', 'Approve');
                                });
                            }], 'debit_notes.total_amount');
                        },
                    ])
                    ->firstOrFail();
                $person->invoices = $person->invoices->map(function ($invoice) {
                    $invoice->adjusted_total = $invoice->total + ($invoice->total_increase ?? 0) - ($invoice->total_decrease ?? 0);
                    $invoice->collected = $invoice->histories->pluck('pivot.amount')->sum();
                    $invoice->outstanding = $invoice->adjusted_total - $invoice->collected;
                    return $invoice;
                });
                $request->session()->put('customer', $person->id);

                $taxCred = $person->invoices->sum('ewt');
                $gross_amount = $person->invoices->sum('adjusted_total');
                $collected_amount = $person->invoices
                    ->flatMap(function ($invoice) use($reportDate){
                        return $invoice->histories->pluck('pivot.amount');
                    })->sum();
                $unpaid_amount = $gross_amount - $collected_amount;

            } else {
                throw ValidationException::withMessages([
                    'customer' => ['No customer selected.'], // The key should match your form field
                ]);
            }

            //check if SOA identifier exists
            $periodStart = date('Ymd', strtotime($startdate));
            $periodEnd = date('Ymd', strtotime($enddate));
            $identifier = $person->code.''.$periodStart.'-'.$periodEnd;
            $statement = AccountStatement::where('identifier', $identifier)->first();
            if (! $statement) {
                AccountStatement::create([
                    'organization_id' => auser()->active_organization_id,
                    'period_start' => $startdate,
                    'period_end' => $enddate,
                    'date_issued' => $reportDate,
                    'identifier' => $identifier,
                    'customer_id' => $request->customer,
                ]);
            }
        }

        return compact(
            'organization',
            'breadcrumbs',
            'customers',
            'person',
            'startdate',
            'enddate',
            'statement',
            'taxCred',
            'unpaid_amount',
            'gross_amount',
            'collected_amount',
        );
    }

    public function statement(Request $request)
    {
        $this->authorize('view-any', AgingReportPolicy::class);

        $data = $this->prepareStatementData($request, false);

        return view('reports.aging-report.statement.index', $data);
    }

    public function exportDetailed(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();
        $category = session()->get('category');
        $reportDate = session()->get('reportDate');
        $categories = $request->categories;
        $search = $request->get('search', '');

        ProcessExport::dispatch(
            new Detailed($organization->id, $category, $reportDate, $categories,
                $request->get('sort', 'defaultSort'),
                $request->get('direction', 'asc'),
                $search),
            $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.aging-reports.detailedReport', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportPerCustomer(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();
        $reportDate = session()->get('reportDate');
        $categories = $request->categories;
        $search = $request->get('search', '');
        $invoiceCategory = $request->get('select_invoices');

        ProcessExport::dispatch(
            new PerCustomer($organization->id, $reportDate, $categories,
                $request->get('sort', 'defaultSort'),
                $request->get('direction', 'desc'),
                $search, $invoiceCategory),
            $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.aging-reports.perCustomer', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparePdf($category = 'detailed')
    {
        $paperSize = 'A2';
        switch ($category) {
            case 'detailed':
                $data = $this->prepareDetailedReportData(request(), false);
                $documentView = "reports.aging-report.detailed.document-table";
                $reportTitle = "Account Receivables Aging Report (Detailed)";
                $filename = "{$data['organization']->name} Account Receivables Aging Report (Detailed)";
                $date = date('M d Y', strtotime($data['reportDate']));
                $view_option = ucfirst(request()->select_invoices) ?? 'All';
                $paperSize = 'A1';
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}",
                        // "period" => "({$period})",
                        "invoice view" => "View Invoice: {$view_option}",
                    ]
                ]);
                break;
            case 'perCustomer':
                $data = $this->preparePerCustomerData(request(), false);
                $documentView = "reports.aging-report.per-customer.document-table";
                $reportTitle = "Account Receivables Aging Report (Per Customer)";
                $filename = "{$data['organization']->name} Account Receivables Aging Report (Per Customer)";
                $date = date('M d Y', strtotime($data['reportDate']));
                $paperSize = 'A2';
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}"
                    ]
                ]);
                break;
            default:
                $data = $this->prepareDetailedReportData(request(), false);
                $documentView = "reports.aging-report.detailed.document-table";
                $reportTitle = "Account Receivables Aging Report (Detailed)";
                $filename = "{$data['organization']->name} Account Receivables Aging Report (Detailed)";
                $date = date('M d Y', strtotime($data['reportDate']));
                $view_option = ucfirst(request()->select_invoices) ?? 'All';
                $paperSize = 'A1';
                request()->merge([
                    'extra_details' => [
                        "date" => "As of {$date}",
                        // "period" => "({$period})",
                        "invoice view" => "View Invoice: {$view_option}",
                    ]
                ]);
                break;
        }



        // Render the main content
        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        // Render the footer content
        // $footerHtml = view('reports._partials.report-footer', ['organization' => $organization])->render();

        // Combine the main content and footer
        $fullHtml = $html;

        // Load the HTML into DOMPDF
        $pdf = Pdf::loadHTML($fullHtml);

        // Set paper size and orientation if needed
        $pdf->setPaper($paperSize, 'landscape');

        // Set margins (top, right, bottom, left)
        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 21,
            'margin-left' => 8,
            'isRemoteEnabled' => true
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request->category);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
