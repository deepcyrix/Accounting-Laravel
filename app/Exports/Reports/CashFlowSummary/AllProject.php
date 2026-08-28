<?php

namespace App\Exports\Reports\CashFlowSummary;

use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Project;
use App\Services\Reports\CashflowSummary\AllProjectsService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AllProject implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $categories;

    public $sort;

    public $direction;


    public function __construct($organization_id, $startDate, $endDate, $categories, $sort = 'defaultSort', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Cashflow Summary All Projects";
    }

    public function view(): View
    {

        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $projects = Project::where('organization_id', $this->organization_id)
            ->with([
                'invoices',
                'otherInflows',
                'paymentRequests',
                'invoices.bankTransactions',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ])
            ->get();
        $allProjectsService = new AllProjectsService();
        $projects = $allProjectsService->sortAndPaginate($projects, false, $this->sort, $this->direction);
        $preloadPaymentRequests = PaymentRequest::
            where('organization_id', $this->organization_id)
            ->whereHas('project')
            ->with([
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('bankTransactions', function ($query){
                $query->where('recon_status', 'reconciled');
            })
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Closed'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->whereBetween('request_date', [$startDate, $endDate])
            ->get()
            ;

        $invoicesQuery = Invoice::where('organization_id', $this->organization_id)
            ->with([
                'histories',
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('project')
            ->whereHas('bankTransactions', function ($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();
        
        $otherInflowsQuery = OtherInflow::where('organization_id', $this->organization_id)
            ->with([
                'bankTransactions'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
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


        return view('exports.reports.cashflow-summary.all-projects', [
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
        ]);

    }

    public function columnFormats(): array
    {
        return [];
    }
}
