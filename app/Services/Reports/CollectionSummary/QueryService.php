<?php

namespace App\Services\Reports\CollectionSummary;

use App\Helpers\CollectionHelper;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Models\Core\Category;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use App\Models\Project;
use App\Rules\DecryptAndCheckIfExists;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QueryService
{

    public function prepareDetailedData(
        $organization_id,
        $startDate,
        $endDate,
        $category, // Invoice category
        $allCategoryIds = null,
        $isPaginated = false,
        $selectedCategories = [],
        $sort = 'collection_date',
        $direction = 'asc',
    )
    {
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        // Reverse the approach: query invoices, eager-load only their collection histories
        $invoicesQuery = Invoice::select('id', 'code', 'category', 'inv_date', 'customer_id', 'project_id')
            ->where('organization_id', $organization_id)
            ->when($category, function ($q) use ($category) {
                $q->where('category', $category);
            })
            ->when($allCategoryIds, function ($q) use ($allCategoryIds) {
                $q->whereHas('categories', function ($c) use ($allCategoryIds) {
                    $c->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->with([
                'histories' => function ($q) use ($timeStampStart, $timeStampEnd) {
                    $q->select('collection_histories.id', 'collection_histories.date')
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                },
                'customer:id,company_name,first_name,middle_name,last_name',
                'project:id,name'
            ]);

        // Get invoice models with their filtered histories
        $invoiceModels = $invoicesQuery
            ->get()
            ->filter(fn($inv) => $inv->histories->isNotEmpty());

        // Flatten invoice -> history pairs into rows (one row per collection-history linked to an invoice)
        $invoiceRows = $invoiceModels->flatMap(function ($invoice) {
            return $invoice->histories->map(function ($history) use ($invoice) {
                return [
                    'collection' => $history,
                    'invoice' => $invoice,
                    'collection_amount' => $history->pivot->amount,
                    'collection_date' => $history->date,
                    'collection_id' => $history->id,
                ];
            });
        })->values();

        $invoiceRows = (new InvoiceRowSorter())->sort($invoiceRows, $sort, $direction);

        if ($isPaginated) {
            $invoices = CollectionHelper::paginate($invoiceRows, 25);
        } else {
            $invoices = $invoiceRows->values();
        }

        return [
            'invoices' => $invoices,
            'allInvoices' => $invoiceRows,
        ];
    }

    public function preparePerCustomerData(
        $organization_id,
        $startDate,
        $endDate,
        $customer, // Selected customer
        $allCategoryIds = null,
        $isPaginated = false,
        $sort = 'collection_date',
        $direction = 'asc',
    )
    {
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        // Query invoices for the specific customer
        $invoicesQuery = Invoice::select('id', 'code', 'category', 'inv_date', 'customer_id', 'project_id')
            ->where('organization_id', $organization_id)
            ->where('customer_id', $customer->id)
            ->when($allCategoryIds, function ($q) use ($allCategoryIds) {
                $q->whereHas('categories', function ($c) use ($allCategoryIds) {
                    $c->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->with([
                'histories' => function ($q) use ($timeStampStart, $timeStampEnd) {
                    $q->select('collection_histories.id', 'collection_histories.date')
                        ->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                },
                'customer:id,company_name,first_name,middle_name,last_name',
                'project:id,name'
            ]);

        // Get invoice models with their filtered histories
        $invoiceModels = $invoicesQuery
            ->get()
            ->filter(fn($inv) => $inv->histories->isNotEmpty());

        // Flatten invoice -> history pairs into rows (one row per collection-history linked to an invoice)
        $invoiceRows = $invoiceModels->flatMap(function ($invoice) {
            return $invoice->histories->map(function ($history) use ($invoice) {
                return [
                    'collection' => $history,
                    'invoice' => $invoice,
                    'collection_amount' => $history->pivot->amount,
                    'collection_date' => $history->date,
                    'collection_id' => $history->id,
                ];
            });
        })->values();

        $invoiceRows = (new InvoiceRowSorter())->sort($invoiceRows, $sort, $direction);

        if ($isPaginated) {
            $invoices = CollectionHelper::paginate($invoiceRows, 10);
        } else {
            $invoices = $invoiceRows->values();
        }

        return [
            'invoices' => $invoices,
            'allInvoices' => $invoiceRows,
        ];
    }

}
