<?php

namespace App\Services\Reports\SalesDetailReport;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use Carbon\Carbon;

class PrepareDataService
{
    private const STATUS_ORDER = [
        'Draft' => 0,
        'For Review' => 1,
        'For Approval' => 2,
        'Approved' => 3,
        'Sent to client' => 4,
        'Partially collected' => 5,
        'Fully collected' => 6,
        'Tax certificate receivable' => 7,
        'Tax certificate on-hand' => 8,
    ];

    public function calculateIndexData(
        $organization_id,
        $search,
        $startDate,
        $endDate,
        $category = null,
        $customer = null,
        $project = null,
        $isPaginated = false,
        $sort = 'inv_date',
        $direction = 'asc',
    )
    {
        $query = Invoice::where('organization_id', $organization_id)
            ->search($search)
            ->with('customer')
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when(!empty($customer), function ($query) use ($customer){
                $query->whereHas('customer', function ($q) use($customer){
                    $q->where('customers.id', $customer->id);
                });
            })
            ->when(!empty($project), function ($query) use ($project){
                $query->whereHas('project', function ($q) use($project){
                    $q->where('projects.id', $project->id);
                });
            })
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->orderBy('inv_date', 'asc')
            ;

            $queryGet = $query->get();

            $queryGet = $this->sortInvoices($queryGet, $sort, $direction);

            $totalSubtotal = $query->sum('subtotal');
            $totalVat = $queryGet->sum('vat');
            $totalVatSales = $queryGet->sum('vatable');
            $totalVatZeroRated = $queryGet->sum('vatz');
            $totalVatExempt = $queryGet->sum('vatx');
            $totalNonVat = $queryGet->sum('total_non_vat');
            $totalSubtotalSales = $query->sum('subtotal_sales');

            if($isPaginated == true) {
                $invoices = CollectionHelper::paginate($queryGet, 25);
            }
            else{
                $invoices = $queryGet;
            }

        return [
            'invoices' => $invoices,
            'totalSubtotal' => $totalSubtotal,
            'totalVat' => $totalVat,
            'totalVatSales' => $totalVatSales,
            'totalVatZeroRated' => $totalVatZeroRated,
            'totalVatExempt' => $totalVatExempt,
            'totalNonVat' => $totalNonVat,
            'totalSubtotalSales' => $totalSubtotalSales
        ];
    }

    protected function sortInvoices($invoices, $sort, $direction)
    {
        return $invoices
            ->sort(function ($a, $b) use ($sort, $direction) {
                $valueA = $this->sortValue($a, $sort);
                $valueB = $this->sortValue($b, $sort);

                if ($valueA === null && $valueB === null) return 0;
                if ($valueA === null) return 1;
                if ($valueB === null) return -1;

                if ($sort === 'status') {
                    $orderA = self::STATUS_ORDER[$valueA] ?? 5;
                    $orderB = self::STATUS_ORDER[$valueB] ?? 5;
                    $cmp = $orderA <=> $orderB;
                } else {
                    $cmp = is_numeric($valueA) && is_numeric($valueB)
                        ? $valueA <=> $valueB
                        : strcasecmp((string) $valueA, (string) $valueB);
                }

                return $direction === 'asc' ? $cmp : -$cmp;
            })
            ->values();
    }

    private function sortValue($invoice, string $sort): mixed
    {
        if ($invoice->tax_code_id && $sort === 'status' && $invoice->currentStatus()?->name === 'Fully collected') {
            return 'Tax certificate receivable';
        }

        return match ($sort) {
            'code' => $invoice->code,
            'inv_date' => $invoice->inv_date,
            'customer' => $invoice->customer?->entry,
            'project' => $invoice->project?->name,
            'status' => $invoice->currentStatus()?->name,
            'subtotal' => $invoice->subtotal,
            'total_non_vat' => $invoice->total_non_vat,
            'vatx' => $invoice->vatx,
            'vatz' => $invoice->vatz,
            'vatable' => $invoice->vatable,
            'vat' => $invoice->vat,
            default => $invoice->subtotal_sales,
        };
    }
}
