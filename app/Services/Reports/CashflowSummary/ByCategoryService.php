<?php

namespace App\Services\Reports\CashflowSummary;

use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;

class ByCategoryService
{
    public static function calculate(int $organization_id, $categories, $reportDate)
    {
        $date = Carbon::parse($reportDate);

        // Preload
        $preloadPaymentRequests = PaymentRequest::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->whereHas('latestStatus', fn($q) => $q->where('name', 'Closed'))
            ->where('request_date', '<=', $date)
            ->get();

        $invoicesQuery = Invoice::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();

        $receiptsQuery = AcknowledgementReceipt::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();

        $otherInflowsQuery = OtherInflow::where('organization_id', $organization_id)
            ->with(['categories', 'bankTransactions'])
            ->whereNotNull('received_date')
            ->whereHas('bankTransactions', fn($q) => $q->where('recon_status', 'reconciled'))
            ->get();

        // Init arrays
        $actual_invoice_collections = [];
        $actual_receipts = [];
        $actual_other_inflows = [];
        $actual_cash_inflows = [];
        $actual_disbursements = [];
        $net_cash_flow = [];

        foreach ($categories as $category) {
            $allCategoryIds = $category->descendants->pluck('id')->prepend($category->id);
            // Payment Requests
            $paymentRequests = $preloadPaymentRequests->filter(fn($pr) =>
                $pr->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty()
            )->flatMap(fn($pr) => $pr->bankTransactions->where('date', '<=', $date));

            // Invoices
            $invoices = $invoicesQuery->filter(fn($inv) =>
                $inv->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty()
            )->flatMap(fn($inv) => $inv->bankTransactions->where('date', '<=', $date));

            // Acknowledgement Receipts
            $receipts = $receiptsQuery->filter(fn($receipt) =>
                $receipt->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty()
            )->flatMap(fn($receipt) => $receipt->bankTransactions->where('date', '<=', $date));

            // Other Inflows
            $otherInflows = $otherInflowsQuery->filter(fn($oi) =>
                $oi->categories->pluck('id')->intersect($allCategoryIds)->isNotEmpty()
            )->flatMap(fn($oi) => $oi->bankTransactions->where('date', '<=', $date));

            // Totals
            $actual_invoice_collections[$category->id] = $invoices->sum('pivot.allocated_amount');
            $actual_receipts[$category->id] = $receipts->sum('pivot.allocated_amount');
            $actual_other_inflows[$category->id] = $otherInflows->sum('pivot.allocated_amount');
            $actual_cash_inflows[$category->id] = $actual_invoice_collections[$category->id] + $actual_receipts[$category->id] + $actual_other_inflows[$category->id];
            $actual_disbursements[$category->id] = $paymentRequests->sum('pivot.allocated_amount');
            $net_cash_flow[$category->id] = $actual_cash_inflows[$category->id] - $actual_disbursements[$category->id];
        }

        return [
            'actual_invoice_collections' => $actual_invoice_collections,
            'actual_receipts' => $actual_receipts,
            'actual_other_inflows' => $actual_other_inflows,
            'actual_cash_inflows' => $actual_cash_inflows,
            'actual_disbursements' => $actual_disbursements,
            'net_cash_flow' => $net_cash_flow,
            'sumActualInvoiceCollections' => array_sum($actual_invoice_collections),
            'sumActualReceipts' => array_sum($actual_receipts),
            'sumActualOtherInflow' => array_sum($actual_other_inflows),
            'sumActualCashInflow' => array_sum($actual_cash_inflows),
            'sumActualDisbursements' => array_sum($actual_disbursements),
            'sumNetCashFlow' => array_sum($net_cash_flow),
        ];
    }
}
