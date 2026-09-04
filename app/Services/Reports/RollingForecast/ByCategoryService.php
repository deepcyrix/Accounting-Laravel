<?php

namespace App\Services\Reports\RollingForecast;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;

class ByCategoryService
{
    public function calculate(int $organization_id, $categories, $reportDate)
    {
        $date = Carbon::parse($reportDate);

        // Preload
        // Forecasted Amounts
        $forecastBudgetAllocationQuery = BudgetAllocation::where('organization_id', $organization_id)
            ->where('approx_date', '<=', $date)
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->get();

        $forecastPaymentRequestQuery = PaymentRequest::where('organization_id', $organization_id)
            ->with(['categories'])
            ->whereHas('latestStatus', fn($q) => $q->whereIn('name', ['Uploaded PDF', 'Approved']))
            ->where('request_date', '<=', $date)
            ->get();

        $forecastInvoicesQuery = Invoice::where('organization_id', $organization_id)
            ->with('categories')
            ->whereHas('categories')
            // ->join('collection_history_invoice', 'invoices.id', '=', 'collection_history_invoice.invoice_id')
            ;
        $forecastInvoiceTotalQuery = $this->invoiceForecastQuery($forecastInvoicesQuery, 'total', $date)->get();
        $forecastInvoiceEwtQuery = $this->invoiceForecastQuery($forecastInvoicesQuery, 'ewt', $date)->get();
        $forecastInvoicePaidQuery = $this->invoiceForecastQuery($forecastInvoicesQuery, 'amount', $date)->get();

        $forecastOtherInflowQuery = OtherInflow::where('organization_id', $organization_id)
            ->whereNotNull('received_date')
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->get();

        $forecastReceiptQuery = AcknowledgementReceipt::where('organization_id', $organization_id)
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Pending');
            })
            ->where('received_date', '<=', $date)
            ->get();

        // Actual Amounts
        $actualPaymentRequestQuery = PaymentRequest::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->whereHas('latestStatus', fn($q) => $q->where('name', 'Closed'))
            ->where('request_date', '<=', $date)
            ->get();

        $actualReceiptQuery = AcknowledgementReceipt::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();

        $actualInvoicesQuery = Invoice::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();

        $actualOtherInflowQuery = OtherInflow::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereNotNull('received_date')
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();


        // Init arrays
        // forecast
        $forecast_invoice_collections = [];
        $forecast_receipts = [];
        $forecast_other_inflows = [];
        $forecast_cash_inflows = [];
        $forecast_payment_request = [];
        $forecast_budget_allocation = [];
        $forecast_cash_outflows = [];
        $forecast_cash_flow = [];
        // actuals
        $actual_invoice_collections = [];
        $actual_receipts = [];
        $actual_other_inflows = [];
        $actual_cash_inflows = [];
        $actual_disbursements = [];
        $net_cash_flow = [];

        foreach ($categories as $category) {
            $categoryIds = $category->descendants->pluck('id')->push($category->id);

            // Payment Requests
            $actualPaymentRequests = $actualPaymentRequestQuery->filter(fn($pr) =>
                $pr->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            )->flatMap(fn($pr) => $pr->bankTransactions->where('date', '<=', $date));

            $forecastPaymentRequests = $forecastPaymentRequestQuery->filter(fn ($pr) => 
                $pr->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            // Budget Allocations
            // $actualBudgetAllocations = $actualPaymentRequestQuery->filter(fn($pr) =>
            //     $pr->categories->contains('id', $category->id)
            // )->flatMap(fn($pr) => $pr->bankTransactions->where('date', '<=', $date));

            $forecastBudgetAllocations = $forecastBudgetAllocationQuery->filter(fn ($pr) => 
                $pr->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            // Invoices
            $actualInvoices = $actualInvoicesQuery->filter(fn($inv) =>
                $inv->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            )->flatMap(fn($inv) => $inv->bankTransactions->where('date', '<=', $date));

            $forecastTotalInvoices = $forecastInvoiceTotalQuery->filter(fn ($inv) =>
                $inv->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            $forecastEwtInvoices = $forecastInvoiceEwtQuery->filter(fn ($inv) =>
                $inv->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );
            
            $forecastPaid = $forecastInvoicePaidQuery->filter(fn ($inv) =>
                $inv->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            // Acknowledgement Receipts
            $actualReceipts = $actualReceiptQuery->filter(fn($receipt) =>
                $receipt->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            )->flatMap(fn($receipt) => $receipt->bankTransactions->where('date', '<=', $date));

            $forecastReceipts = $forecastReceiptQuery->filter(fn ($receipt) =>
                $receipt->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            // Other Inflows
            $actualOtherInflows = $actualOtherInflowQuery->filter(fn($oi) =>
                $oi->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            )->flatMap(fn($oi) => $oi->bankTransactions->where('date', '<=', $date));

            $forecastOtherInflows = $forecastOtherInflowQuery->filter(fn ($oi) =>
                $oi->categories->pluck('id')->intersect($categoryIds)->isNotEmpty()
            );

            // Totals
            //Forecast
            $forecast_invoice_collections[$category->id] = $forecastTotalInvoices->sum('total') - ($forecastPaid->sum('collected_amount') + $forecastEwtInvoices->sum('ewt'));
            $forecast_receipts[$category->id] = $forecastReceipts->sum('amount');
            $forecast_other_inflows[$category->id] = $forecastOtherInflows->sum('total_expected_amt');
            $forecast_cash_inflows[$category->id] = $forecast_invoice_collections[$category->id] + $forecast_receipts[$category->id] + $forecast_other_inflows[$category->id];
            $forecast_payment_request[$category->id] = $forecastPaymentRequests->sum('total_amt');
            $forecast_budget_allocation[$category->id] = $forecastBudgetAllocations->sum('total_amt');
            $forecast_cash_outflows[$category->id] = $forecast_payment_request[$category->id] + $forecast_budget_allocation[$category->id];

            //Actual
            $actual_invoice_collections[$category->id] = $actualInvoices->sum('pivot.allocated_amount');
            $actual_receipts[$category->id] = $actualReceipts->sum('pivot.allocated_amount');
            $actual_other_inflows[$category->id] = $actualOtherInflows->sum('pivot.allocated_amount');
            $actual_cash_inflows[$category->id] = $actual_invoice_collections[$category->id] + $actual_receipts[$category->id] + $actual_other_inflows[$category->id];
            $actual_disbursements[$category->id] = $actualPaymentRequests->sum('pivot.allocated_amount');
            $net_cash_flow[$category->id] = $actual_cash_inflows[$category->id] - $actual_disbursements[$category->id];

            $forecast_cash_flow[$category->id] = ($net_cash_flow[$category->id] + $forecast_cash_inflows[$category->id]) - $forecast_cash_outflows[$category->id];
        }

        return [
            'forecast_invoice_collections' => $forecast_invoice_collections,
            'forecast_receipts' => $forecast_receipts,
            'forecast_other_inflows' => $forecast_other_inflows,
            'forecast_cash_inflows' => $forecast_cash_inflows,
            'forecast_payment_request' => $forecast_payment_request,
            'forecast_budget_allocation' => $forecast_budget_allocation,
            'forecast_cash_outflows' => $forecast_cash_outflows,
            'forecast_cash_flow' => $forecast_cash_flow,


            'actual_invoice_collections' => $actual_invoice_collections,
            'actual_receipts' => $actual_receipts,
            'actual_other_inflows' => $actual_other_inflows,
            'actual_cash_inflows' => $actual_cash_inflows,
            'actual_disbursements' => $actual_disbursements,
            'net_cash_flow' => $net_cash_flow,


            'grand_total_invoice_actuals' => array_sum($actual_invoice_collections),
            'grand_total_receipt_actuals' => array_sum($actual_receipts),
            'grand_total_other_inflow_actuals' => array_sum($actual_other_inflows),
            'grand_actual_cash_inflows' => array_sum($actual_cash_inflows),
            'grand_total_payment_request_actuals' => array_sum($actual_disbursements),
            'grand_net_flow' => array_sum($net_cash_flow),
            'grand_expected_inflows' => array_sum($forecast_cash_inflows),
            'grand_expected_outflows' => array_sum($forecast_cash_outflows),
            'grand_cash_flow_forecast' => array_sum($forecast_cash_flow),
        ];
    }

    protected function invoiceForecastQuery($query, $column, $date)
    {
        $query->doesntHave('bankTransactions')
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
            ->where('due_date', '<=', $date);

        if ($column === 'amount') {
            $query->join('collection_history_invoice', 'invoices.id', '=', 'collection_history_invoice.invoice_id')
                ->select('invoices.*', 'collection_history_invoice.amount as collected_amount');
        }

        return $query;
    }

}