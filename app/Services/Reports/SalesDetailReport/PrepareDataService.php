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
        $descending = $direction === 'desc';

        return $invoices
            ->sortBy(function ($item) use ($sort) {
                switch ($sort) {
                    case 'code':
                        return strtolower($item->code ?? '');
                    case 'inv_date':
                        return $item->inv_date;
                    case 'customer':
                        return strtolower($item->customer?->entry ?? '');
                    case 'project':
                        return strtolower($item->project?->name ?? '');
                    case 'status':
                        return strtolower($item->currentStatus()->name ?? '');
                    case 'subtotal':
                        return (float) $item->subtotal;
                    case 'total_non_vat':
                        return (float) $item->total_non_vat;
                    case 'vatx':
                        return (float) $item->vatx;
                    case 'vatz':
                        return (float) $item->vatz;
                    case 'vatable':
                        return (float) $item->vatable;
                    case 'vat':
                        return (float) $item->vat;
                    default:
                        return (float) $item->subtotal_sales;
                }
            }, SORT_REGULAR, $descending)
            ->values();
    }
}