<?php

namespace App\Exports\Reports\RollingCash\AllProjects;

use App\Models\Project;
use App\Services\Reports\RollingForecast\AllProjectsService;
use App\Models\Banking\BankAccount;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ProjectsReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $categories;

    public $search;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $search, $categories, $sort = 'defaultSort', $direction = 'desc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Projects Report";
    }


    public function view(): View
    {
        // $startDate = $this->startDate;
        // $endDate = $this->endDate;
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $search = $this->search;

        $projects = Project::where('organization_id', $this->organization_id)
            ->with([
                'invoices',
                'acknowledgementReceipts',
                'otherInflows',
                'paymentRequests',
                'budgetAllocations',
                'invoices.bankTransactions',
                'invoices.histories',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ])
            ->search($search)
            //ACTUAL SUM
            ->withSum(['invoices as total_invoice_actuals' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('invoices.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', Invoice::class);
                });
                $query->whereHas('bankTransactions', function ($query) use($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            ->withSum(['otherInflows as total_other_inflow_actuals' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('other_inflows.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', OtherInflow::class);
                });
                $query->whereHas('bankTransactions', function ($query) use($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            ->withSum(['paymentRequests as total_payment_request_actuals' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('payment_requests.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', PaymentRequest::class);
                });
                $query->whereHas('bankTransactions', function ($query) use($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Closed'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
                // $query->whereBetween('request_date', [$startDate, $endDate]);
            }], 'transactables.allocated_amount')
            ->withSum(['budgetAllocations as total_budget_allocation_actuals' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->join('transactables', function ($join) {
                    $join->on('budget_allocations.id', '=', 'transactables.transactable_id')
                        ->where('transactables.transactable_type', '=', BudgetAllocation::class);
                });
                $query->whereHas('bankTransactions', function ($query) use($startDate, $endDate) {
                    $query->where('recon_status', 'reconciled');
                    $query->whereBetween('date', [$startDate, $endDate]);
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'transactables.allocated_amount')
            //FORECAST SUM
            //Invoice Start
            ->withSum(['invoices as total_amount_invoice_forecast' => fn($q) => $this->invoiceForecastQuery($q, 'total', $dateRanges, $allCategoryIds)], 'invoices.total')
            ->withSum(['invoices as total_ewt_invoice_forecast' => fn($q) => $this->invoiceForecastQuery($q, 'ewt', $dateRanges, $allCategoryIds)], 'invoices.ewt')
            ->withSum(['invoices as total_paid_invoice_forecast' => fn($q) => $this->invoiceForecastQuery($q, 'amount', $dateRanges, $allCategoryIds)], 'collection_history_invoice.amount')
            // Invoice End
            ->withSum(['otherInflows as total_other_inflow_forecast' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                });
                $query->where('expected_date', '<=', $endDate);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'other_inflows.total_expected_amt')
            ->withSum(['paymentRequests as total_payment_request_forecast' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->doesntHave('bankTransactions');
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Uploaded PDF', 'Approved']) // include Closed status for Scenario 1
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                });
                $query->whereBetween('request_date', [$startDate, $endDate]);
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'payment_requests.total_amt')
            ->withSum(['budgetAllocations as total_budget_allocation_forecast' => function ($query) use($startDate, $endDate, $allCategoryIds) {
                $query->doesntHave('bankTransactions');
                $query->where('approx_date', '<=', $endDate);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                });
                $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                    $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                        $q->whereIn('categories.id', $allCategoryIds);
                    });
                });
            }], 'budget_allocations.total_amt')
            ->get()
            //Invoice Mapping Outstanding Balance
            ->map(function($project){
                $outstanding_balance = $project->total_amount_invoice_forecast - ($project->total_paid_invoice_forecast + $project->total_ewt_invoice_forecast);
                $project->total_invoice_forecast = $outstanding_balance;
                $project->actual_cash_inflows = $project->total_invoice_actuals + $project->total_other_inflow_actuals;
                $project->actual_disbursements = $project->total_budget_allocation_actuals + $project->total_payment_request_actuals;
                $project->net_flow = $project->actual_cash_inflows - $project->actual_disbursements;
                $project->expected_inflows = $project->total_invoice_forecast + $project->total_other_inflow_forecast;
                $project->expected_outflows = $project->total_budget_allocation_forecast + $project->total_payment_request_forecast;
                $project->cash_flow_forecast = ($project->net_flow + $project->expected_inflows) - $project->expected_outflows;

                return $project;
            })
            ;

        $allProjectsService = new AllProjectsService();
        $projects = $allProjectsService->sortAndPaginate($projects, false, $this->sort, $this->direction);

        // Footer Totals Here
        $grand_total_invoice_actuals = $projects->sum('total_invoice_actuals');
        $grand_total_other_inflow_actuals = $projects->sum('total_other_inflow_actuals');
        $grand_actual_cash_inflows = $projects->sum('actual_cash_inflows');
        $grand_total_payment_request_actuals = $projects->sum('actual_disbursements');
        $grand_net_flow = $projects->sum('net_flow');
        $grand_expected_inflows = $projects->sum('expected_inflows');
        $grand_expected_outflows = $projects->sum('expected_outflows');
        $grand_cash_flow_forecast = $projects->sum('cash_flow_forecast');

        return view('exports.reports.rolling-cash.all-projects.projects-report', compact(
            'projects',
            'grand_total_invoice_actuals',
            'grand_total_other_inflow_actuals',
            'grand_actual_cash_inflows',
            'grand_total_payment_request_actuals',
            'grand_net_flow',
            'grand_expected_inflows',
            'grand_expected_outflows',
            'grand_cash_flow_forecast',
        ));
    }

    public function columnFormats(): array
    {
        return [
            // 'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }

    /**
     * Reusable query for invoice forecast calculations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $column
     * @return void
     */
    protected function invoiceForecastQuery($query, $column, $dateRanges, $allCategoryIds)
    {
        // $dateRanges = $this->dateRanges; // Assuming you have $dateRanges available

        $query->doesntHave('bankTransactions')
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        })
                            ->whereHas('statusFlags', function ($q) {
                                $q->where('name', 'Partially collected');
                            })
                            ->whereDoesntHave('statusFlags', function ($q) {
                                $q->where('name', 'Fully collected');
                            });
                    });
            })
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->whereHas('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected');
                    })
                        ->whereNotNull('invoices.tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->where('due_date', '<=', end($dateRanges));

        $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
            $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                $q->whereIn('categories.id', $allCategoryIds);
            });
        });

        // If summing the `amount`, join the collection history
        if ($column === 'amount') {
            $query->join('collection_history_invoice', 'invoices.id', '=', 'collection_history_invoice.invoice_id');
        }
    }
}
