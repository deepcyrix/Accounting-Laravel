<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\Aging\Detailed;
use App\Exports\Reports\Aging\PerCustomer;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Models\Inflows\AccountStatement;
use App\Models\Inflows\Invoice;
use App\Policies\AgingReportPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;

class AgingReportController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', AgingReportPolicy::class);

        return redirect()->route(userside().'.aging-reports.detailedReport');
    }

    // public function detailedReport(Request $request)
    // {
    //     $this->authorize('view-any', AgingReportPolicy::class);
    //     $organization = auser()->organization;
    //     $breadcrumbs = [
    //         ['link' => '/', 'name' => 'Home'],
    //         ['name' => 'Reports'],
    //         ['name' => 'Detailed Account Receivables Aging Report for '.$organization->name],
    //     ];

    //     session()->forget('reportDate');
    //     $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
    //     session()->put('reportDate', $reportDate);
    //     $reportDate = Carbon::parse($reportDate);

    //     $search = $request->get('search', '');
    //     session()->forget('category');
    //     $category = $request->get('select_invoices', '');
    //     session()->put('category', $category);
    //     $invoices = Invoice::organizationWide()
    //         ->search($search)
    //         ->with('customer')
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->when($category, function ($query, $category) {
    //             return $query->where('category', $category);
    //         })
    //         ->sortable()
    //         // ->whereIn('collection_status', ['unpaid', 'partial'])
    //         ->whereHas('statusFlags', function ($q) {
    //             $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
    //                 ->where('id', function ($q) {
    //                     $q->selectRaw('MAX(id)')
    //                         ->from('status_flags')
    //                         ->whereColumn('flaggable_id', 'invoices.id')
    //                         ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
    //                 });
    //         })
    //         ->where(function ($query) {
    //             $query->whereHas('statusFlags', function ($q) {
    //                 $q->where('name', 'Fully collected')
    //                     ->whereNotNull('tax_code_id');
    //             })
    //             ->orWhereDoesntHave('statusFlags', function ($q) {
    //                 $q->where('name', 'Fully collected');
    //             });
    //         })        
    //         ->orderBy('due_date')
    //         ->paginate(150)
    //         ->withQueryString();

    //     $invoiceRep = Invoice::organizationWide()
    //         // ->whereIn('collection_status', ['unpaid', 'partial'])
    //         ->with('histories')
    //         ->whereHas('statusFlags', function ($q) {
    //             $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
    //                 ->where('id', function ($q) {
    //                     $q->selectRaw('MAX(id)')
    //                         ->from('status_flags')
    //                         ->whereColumn('flaggable_id', 'invoices.id')
    //                         ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
    //                 });
    //         })
    //         ->where(function ($query) {
    //             $query->whereHas('statusFlags', function ($q) {
    //                 $q->where('name', 'Fully collected')
    //                     ->whereNotNull('tax_code_id');
    //             })
    //             ->orWhereDoesntHave('statusFlags', function ($q) {
    //                 $q->where('name', 'Fully collected');
    //             });
    //         })        
    //         ->when($category, function ($query, $category) {
    //             return $query->where('category', $category);
    //         })
    //         ->search($search)
    //         ->get();

    //     $taxCred = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('ewt');
    //     $gross_amount = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('total');
    //     // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
    //     $unpaid_amount = $gross_amount - $invoiceRep->where('inv_date', '<=', $reportDate->copy())
    //     ->flatMap(function ($invoice) use($reportDate){
    //         return $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount');
    //     })->sum();
    //     $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

    //     // Clone the $reportDate to ensure it is not modified for each calculation
    //     $oneDayAgo = $reportDate->copy()->subDays(1);
    //     $thirtyDaysAgo = $reportDate->copy()->subDays(30);
    //     $sixtyDaysAgo = $reportDate->copy()->subDays(60);
    //     $ninetyDaysAgo = $reportDate->copy()->subDays(90);

    //     $current = $invoiceRep
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->where('due_date', '>=', $reportDate->copy())
    //         ->map(function ($item) use($reportDate) {
    //             return $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
    //         })
    //         ->sum();
    //     $less_thirty = $invoiceRep
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->where('due_date', '<=', $oneDayAgo)
    //         ->where('due_date', '>=', $thirtyDaysAgo)
    //         ->map(function ($item) use($reportDate) {
    //             $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

    //             return $amount;
    //         })
    //         ->sum();
    //     $thirty_sixty = $invoiceRep
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->where('due_date', '<', $thirtyDaysAgo)
    //         ->where('due_date', '>=', $sixtyDaysAgo)
    //         ->map(function ($item) use($reportDate) {
    //             $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

    //             return $amount;
    //         })
    //         ->sum();
    //     $sixty_ninety = $invoiceRep
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->where('due_date', '<', $sixtyDaysAgo)
    //         ->where('due_date', '>=', $ninetyDaysAgo)
    //         ->map(function ($item) use($reportDate) {
    //             $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

    //             return $amount;
    //         })
    //         ->sum();
    //     $more_ninety = $invoiceRep
    //         ->where('inv_date', '<=', $reportDate->copy())
    //         ->where('due_date', '<', $ninetyDaysAgo)
    //         ->map(function ($item) use($reportDate) {
    //             $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

    //             return $amount;
    //         })
    //         ->sum();

    //     if ($request->ajax()) {
    //         return view('reports.aging-report.detailed.table', compact('invoices'));
    //     }

    //     return view('reports.aging-report.detailed.index', compact(
    //         'organization',
    //         'breadcrumbs',
    //         'invoices',
    //         'gross_amount',
    //         'unpaid_amount',
    //         'current',
    //         'less_thirty',
    //         'thirty_sixty',
    //         'sixty_ninety',
    //         'more_ninety',
    //         'ninetyDaysAgo',
    //         'reportDate',
    //         'taxCred'
    //     ));
    // }

    protected function prepareDetailedReportData(Request $request)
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
        $category = $request->get('select_invoices', '');
        session()->put('category', $category);

        $invoices = Invoice::organizationWide()
            ->search($search)
            ->with('customer')
            ->where('inv_date', '<=', $reportDate->copy())
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->sortable()
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->orderBy('due_date')
            ->paginate(150)
            ->withQueryString();

        $invoiceRep = Invoice::organizationWide()
            ->with('histories')
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->search($search)
            ->get();

        $taxCred = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('ewt');
        $gross_amount = $invoiceRep->where('inv_date', '<=', $reportDate->copy())->sum('total');
        $unpaid_amount = $gross_amount - $invoiceRep->where('inv_date', '<=', $reportDate->copy())
            ->flatMap(function ($invoice) use ($reportDate) {
                return $invoice->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount');
            })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '>=', $reportDate->copy())
            ->map(function ($item) use ($reportDate) {
                return $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
                return $amount;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
                return $amount;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
                return $amount;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();
                return $amount;
            })
            ->sum();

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
            'taxCred'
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

    public function perCustomer(Request $request)
    {
        $this->authorize('view-any', AgingReportPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Per Customer Account Receivables Aging Report for '.$organization->name],
        ];

        $search = $request->get('search', '');
        session()->forget('reportDate');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        session()->put('reportDate', $reportDate);
        $reportDate = Carbon::parse($reportDate);
        $customers = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) use ($reportDate){
                    $query->organizationWide();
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
                    $query->where('inv_date', '<=', $reportDate->copy());
                    $query->orderBy('due_date');
                },
            ])
            ->whereHas('invoices', function ($query) use ($reportDate) {
                $query->organizationWide();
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
                $query->where('inv_date', '<=', $reportDate->copy());
                $query->orderBy('due_date');
            })
            ->paginate(25)
            ->withQueryString();
        
        $invoiceRep = Invoice::organizationWide()
            // ->where('due_date', '<=', $reportDate)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->search($search)
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->get();
        $taxCred = $invoiceRep->sum('ewt');
        $gross_amount = $invoiceRep->sum('total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->flatMap(function ($invoice){
            return $invoice->histories->pluck('pivot.amount');
        })->sum();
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
                return $item->total - $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount')
                    ->sum();
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

        $grand_total = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use($reportDate) {
                $amount = $item->total - $item->histories->where('date', '<=', $reportDate->copy())->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;

        if ($request->ajax()) {
            return view('reports.aging-report.per-customer.table', compact('customers'));
        }

        return view('reports.aging-report.per-customer.index', compact(
            'organization',
            'breadcrumbs',
            'customers',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'grand_total'
        ));
    }

    public function statement(Request $request)
    {
        $this->authorize('view-any', AgingReportPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Aging Report for '.$organization->name],
        ];

        $search = $request->get('search', '');
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $customers = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) {
                    // $query->where('due_date', '<=', $reportDate);
                    // $query->where('due_date', '<=', Carbon::now());
                    $query->whereIn('collection_status', ['unpaid', 'partial']);
                },
            ])
            ->get();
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
                        },
                    ])
                    ->first();
                $request->session()->put('customer', $person->id);

                $taxCred = $person->invoices->sum('ewt');
                $gross_amount = $person->invoices->sum('total');
                $unpaid_amount = $gross_amount - $person->invoices
                    ->flatMap(function ($invoice) use($reportDate){
                        return $invoice->histories->pluck('pivot.amount');
                    })->sum();
                $collected_amount = $person->invoices
                    ->flatMap(function ($invoice) use($reportDate){
                        return $invoice->histories->pluck('pivot.amount');
                    })->sum();
            } else {
                return redirect()->back()
                    ->withDanger('No customer selected..');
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

        return view('reports.aging-report.statement.index', compact(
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
        ));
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

        ProcessExport::dispatch(new Detailed($organization->id, $category, $reportDate), $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()->route('portal.aging-reports.detailedReport')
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

        ProcessExport::dispatch(new PerCustomer($organization->id, $reportDate), $request->file_name, $user, 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()->route('portal.aging-reports.perCustomer')
            ->withInfo('Your Export has begun and will processed in background.');
    }


    // protected function preparePdf($cipher)
    // {
    //     $organization = auser()->organization;

    //     $documentView = "reports.aging-report.detailed.table";

    //     $html = view('_partials.displays.pdf-generation-template', compact('organization', 'order', 'documentView'))->render();

    //     $pdfContent = Browsershot::html($html)
    //         ->format('Legal')
    //         ->setOption('landscape', true)
    //         ->showBackground()
    //         ->margins(10, 10, 10, 10)
    //         ->noSandbox()
    //         ->timeout(30)
    //         ->disableJavascript()
    //         ->pdf();

    //     return [
    //         'order' => $order,
    //         'pdfContent' => $pdfContent,
    //     ];
    // }

protected function preparePdf()
{
    $data = $this->prepareDetailedReportData(request());

    $documentView = "reports.aging-report.detailed.table";

    $data['documentView'] = $documentView;
    $organization = $data['organization'];

    $html = view('reports._partials.report-layout', array_merge($data, [
        'documentView' => $documentView,
    ]))->render();

    $footerHtml = view('reports._partials.report-footer', ['organization' => $organization])->render();


    $pdfContent = Browsershot::html($html)
        ->setOption('width', '25in')
        ->setOption('height', '14in')
        ->showBackground()
        ->showBrowserHeaderAndFooter()->hideHeader()
        ->footerHtml($footerHtml)
        ->margins(8, 8, 21, 8)
        ->noSandbox()
        ->timeout(30)
        ->disableJavascript()
        ->pdf();

    return [
        'pdfContent' => $pdfContent,
    ];
}
    // public function viewPdf(Request $request, $cipher)
    // {
    //     $data = $this->preparePdf($cipher);

    //     return response($data['pdfContent'], 200, [
    //         'Content-Type' => 'application/pdf',
    //         'Content-Disposition' => "inline; filename=Sales_Order-{$data['order']->code}.pdf",
    //     ]);

    // }

public function viewPdf(Request $request)
{
    // Assuming that you will need some other data to generate the PDF
    $data = $this->preparePdf();

    return response($data['pdfContent'], 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => "inline; filename=AgingReport.pdf",
    ]);
}



    // public function printPdf($cipher)
    // {
    //     $data = $this->preparePdf($cipher);

    //     $pdfPath = storage_path("app/public/{$data['order']->code}.pdf");

    //     file_put_contents($pdfPath, $data['pdfContent']); 
        
    //     $pdfUrl = asset("storage/{$data['order']->code}.pdf");

    //     return view('_partials.functions.pdf-print', compact('pdfUrl'));
    // }
}
