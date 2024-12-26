<?php

namespace App\Exports\Reports\RollingCash\AllProjects;

use App\Models\Project;
use App\Models\Banking\BankAccount;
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

    public $dateRanges;


    public function __construct($organization_id, $startDate, $endDate, $dateRanges)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->dateRanges = $dateRanges;
    }

    public function title(): string
    {
        return "Projects Report";
    }


    public function view(): View
    {
        $projects = Project::where('organization_id', $this->organization_id)
            ->with([
                'invoices',
                'otherInflows',
                'paymentRequests',
                'budgetAllocations',
                'invoices.bankTransactions',
                'otherInflows.bankTransactions',
                'paymentRequests.bankTransactions',
            ])
            ->get();

        $actual_invoice_collection = [];
        $actual_other_inflow = [];
        $expectedInflows = [];
        $expectedOutflows = [];
        $totalCash = [];

        foreach ($projects as $project) {
            $invoices = $project->invoices()
                ->with(['histories', 'bankTransactions'])
                ->whereHas('bankTransactions', function ($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->get();

            $otherInflows = $project->otherInflows()
                ->with('bankTransactions')
                ->whereHas('bankTransactions', function ($query) {
                    $query->where('recon_status', 'reconciled');
                })
                ->whereNotNull('received_date')
                ->whereIn('received_date', $this->dateRanges)
                ->get();

            $forecastInvoices = $project->invoices()
                ->doesntHave('bankTransactions')
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected'])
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
                ->where('due_date', '<=', $this->endDate)
                ->get();

            $forecastOtherInflows = $project->otherInflows()
                ->where('status', 'active') // Scenario 2 based on document
                // ->doesntHave('bankTransactions') // Scenario 1 based on Bank Recon (all status)
                ->where('expected_date', '<=', $this->endDate)
                ->get();

            $forecastBudgetAllocations = $project->budgetAllocations()
                ->doesntHave('bankTransactions')
                ->where('approx_date', '<=', $this->endDate)
                ->whereIn('status', ['active'])
                ->get();

            //use voucher date
            $paymentRequests = $project->paymentRequests()
                // ->whereIn('req_payment_date', $dateRanges)
                ->with('bankTransactions')
                ->whereHas('bankTransactions', function($query){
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
                ->whereBetween('request_date', [$this->startDate, $this->endDate])
                ->get();


            $forecastPaymentRequests = $project->paymentRequests()
                // ->where('req_payment_date', '<=', $endDate)
                // ->whereIn('req_payment_date', $dateRanges)
                ->doesntHave('bankTransactions')
                ->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Uploaded PDF', 'Approved']) // include Closed status for Scenario 1
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'payment_requests.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                        });
                })
                ->whereBetween('request_date', [$this->startDate, $this->endDate])
                ->get();


            // Actuals
            $actual_invoice_collection[$project->id] = $project->invoices->flatMap(function ($invoice){
                return $invoice
                    ->bankTransactions
                    // ->whereBetween('date', [$startDate, $endDate])
                    ->pluck('pivot.allocated_amount');
            })->sum();
            // Scenario 1 based on bank recon
            $actual_collected = $invoices->flatMap(function ($invoice){
                return $invoice
                    ->bankTransactions
                    ->pluck('pivot.allocated_amount');
            })->sum();
            // Scenario 2 based on document
            $actual_collected_histories = $forecastInvoices->flatMap(function ($invoice){
                return $invoice
                    ->histories
                    ->pluck('pivot.amount');
            })->sum();
            $cwt = $forecastInvoices->sum('ewt');

            $outstanding_balance = $forecastInvoices->sum('total') - ($actual_collected_histories + $cwt);

            $actual_other_inflow[$project->id] = $otherInflows->flatMap(function ($inflow) {
                    return $inflow
                        ->bankTransactions
                        ->pluck('pivot.allocated_amount');
                })
                ->sum();
            $actual_cash_inflow[$project->id] = $actual_invoice_collection[$project->id] + $actual_other_inflow[$project->id];
            $disbursements[$project->id] = $paymentRequests->flatMap(function ($paymentRequest){
                    return $paymentRequest
                        ->bankTransactions
                        ->pluck('pivot.allocated_amount');
                })
                ->sum();

            // Net
            $net[$project->id] = $actual_cash_inflow[$project->id] - $disbursements[$project->id];

            // Expected computations
            $expectedInflows[$project->id] =
                // ($forecastOtherInflows->sum('total_expected_amt') - $actual_other_inflow[$project->id]) // Scenario 1 based on Bank recon
                $forecastOtherInflows->sum('total_expected_amt') // Scenario 2 based on document
                + $outstanding_balance
                ;
            $expectedOutflows[$project->id] = $forecastBudgetAllocations->sum('total_amt')
                + $forecastPaymentRequests->sum('total_amt')
                ;
            $cash_flow_forecast[$project->id] = ($net[$project->id] + $expectedInflows[$project->id]) - $expectedOutflows[$project->id];
        }

        $sumActualInvoiceCollection = array_sum($actual_invoice_collection);
        $sumOtherInflow = array_sum($actual_other_inflow);
        $sumExpectedInflows = array_sum($expectedInflows);
        $sumExpectedOutflows = array_sum($expectedOutflows);
        $sumCash = array_sum($actual_cash_inflow);
        $sumDisbursement = array_sum($disbursements);
        $sumNet = array_sum($net);
        $sum_cash_flow_forecast = array_sum($cash_flow_forecast);

        return view('exports.reports.rolling-cash.all-projects.projects-report', compact(
            'projects',
            'actual_invoice_collection',
            'actual_other_inflow',
            'expectedInflows',
            'expectedOutflows',
            'cash_flow_forecast',
            'actual_cash_inflow',
            'disbursements',
            'net',
            'sumActualInvoiceCollection',
            'sumOtherInflow',
            'sumExpectedInflows',
            'sumExpectedOutflows',
            'sumCash',
            'sumDisbursement',
            'sumNet',
            'sum_cash_flow_forecast'
        ));
    }

    public function columnFormats(): array
    {
        return [
            // 'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
