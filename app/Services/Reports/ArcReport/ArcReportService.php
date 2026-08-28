<?php

namespace App\Services\Reports\ArcReport;

use App\Helpers\CollectionHelper;
use App\Models\Project;

class ArcReportService 
{
    public function defaultSort($project)
    {
        return $project->contract_date; // Example default column
    }

    public function getEntry($project)
    {
        $customer = $project->customer;
        return $customer->entry;
    }

    public function getInvoiceExOfVat($project)
    {
        return $project->invoices->sum('subtotal_sales');
    }

    public function getInvoiceVat($project)
    {
        return $project->invoices->sum('vat');
    }

    public function getCollection($project)
    {
        return $project->invoices->sum('paid_cash');
    }

    public function getCwtOnHand($project)
    {
        return $project->invoices->sum('total_cwt');
    }

    public function getAmountCollected($project)
    {
        return $project->invoices->sum('paid_cash') + $project->invoices->sum('total_cwt');
    }

    public function getCwtReceivable($project)
    {
        return $project->total_tcr;
    }

    public function getArPerInvoice($project)
    {
        return $project->adjusted_invoice_total - ($project->invoices->sum('paid_cash') + $project->invoices->sum('total_cwt'));
    }

    public function getUnbilledAmount($project)
    {
        return max(0, $project->amount - $project->invoices->sum('total'));
    }

    /**
     * Sort rows in-memory without running the query or pagination pipeline.
     */
    public function sortRows($rows, $sort, $direction)
    {
        $sort = method_exists($this, $sort) || in_array($sort, ['code','name','customer_id','tax_type','contract_date','exvat','vat','amount','getInvoiceAmount','expected_date','percentage','remarks'], true)
            ? $sort : 'defaultSort';

        return $rows->sort(function ($a, $b) use ($sort, $direction) {
            $valueA = $this->sortValue($a, $sort);
            $valueB = $this->sortValue($b, $sort);

            if ($valueA === null && $valueB === null) return 0;
            if ($valueA === null) return 1;
            if ($valueB === null) return -1;

            $cmp = is_numeric($valueA) && is_numeric($valueB)
                ? $valueA <=> $valueB
                : strcasecmp((string) $valueA, (string) $valueB);

            return $direction === 'asc' ? $cmp : -$cmp;
        })->values();
    }

    protected function sortValue($project, $sort)
    {
        return match ($sort) {
            'code' => $project->code,
            'name' => $project->name,
            'customer_id' => $project->customer?->code,
            'tax_type' => $project->tax_type,
            'contract_date' => $project->contract_date,
            'exvat' => $project->exvat,
            'vat' => $project->vat,
            'amount' => $project->amount,
            'expected_date' => $project->arc?->expected_date,
            'remarks' => $project->arc?->remarks,
            'percentage' => $this->percentage($project),
            'getEntry' => $project->customer?->entry,
            'getInvoiceExOfVat' => $project->invoices->sum('subtotal_sales'),
            'getInvoiceVat' => $project->invoices->sum('vat'),
            'getInvoiceAmount' => $project->adjusted_invoice_total,
            'getCollection' => $project->invoices->sum('paid_cash'),
            'getCwtOnHand' => $project->invoices->sum('total_cwt'),
            'getAmountCollected' => $project->invoices->sum('paid_cash') + $project->invoices->sum('total_cwt'),
            'getCwtReceivable' => $project->total_tcr,
            'getArPerInvoice' => $project->adjusted_invoice_total - ($project->invoices->sum('paid_cash') + $project->invoices->sum('total_cwt')),
            'getUnbilledAmount' => max(0, $project->amount - $project->invoices->sum('total')),
            default => $project->contract_date,
        };
    }

    protected function percentage($project)
    {
        $denominator = $project->amount ?? 1;
        if ($project->invoices->isNotEmpty() && $denominator != 0) {
            return round(($project->invoices->sum('total') / $denominator) * 100);
        }
        return 0;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $project_status = null, $sort = 'defaultSort', $direction = 'desc')
    {
        $sorted = $query->get();

        $sorted = $sorted
            ->map(function ($project) {
                $invoices = $project->invoices;

                $invoice_increase = $invoices->sum('total_increase');
                $invoice_decrease = $invoices->sum('total_decrease');
                $invoice_total = $invoices->sum('total');

                //Adjusted based on Debit Notes
                $project->adjusted_invoice_total = $invoice_total + $invoice_increase - $invoice_decrease;
                return $project;
            });

        if ($project_status) {
            $sorted = $sorted->filter(function($project) use ($project_status) {
                $percentOfValue = $this->percentage($project);

                if ($project_status == 'ongoing') {
                    return $percentOfValue < 100;
                } else if ($project_status == 'completed') {
                    return $percentOfValue >= 99.99 && $percentOfValue <= 100.01; // Allow for floating point imprecision
                }
                
                return true; // If status isn't recognized, include the project
            });
        }

        $sorted = $this->sortRows($sorted, $sort, $direction);

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}
