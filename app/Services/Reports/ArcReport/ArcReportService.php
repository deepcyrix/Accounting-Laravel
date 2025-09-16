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

    public function getInvoiceAmount($project)
    {
        return $project->invoices->sum('total');
    }

    public function getCollection($project)
    {
        $totalCash = $project->invoices->flatMap(function ($invoice) {
            return $invoice->histories->pluck('pivot.amount');
        })->sum();

        return $totalCash;
    }

    public function getCwtOnHand($project)
    {
        $totalCwt = $project->invoices->filter(function ($invoice) {
            return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');

        return $totalCwt;
    }

    public function getAmountCollected($project)
    {
        $totalCash = $project->invoices->flatMap(function ($invoice) {
            return $invoice->histories->pluck('pivot.amount');
        })->sum();

        $totalCwt = $project->invoices->filter(function ($invoice) {
            return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');

        return floatval($totalCash) + floatval($totalCwt);
    }

    public function getCwtReceivable($project)
    {
        $totalTcr = $project->invoices->filter(function ($invoice) {
            return $invoice->tax_code_id !== null
                && ! $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');

        return $totalTcr;
    }

    public function getArPerInvoice($project)
    {
        $total = $project->invoices->sum('total');
        $paid_to_date = $project->invoices->sum('ptd');
        $totalCwt = $project->invoices->filter(function ($invoice) {
            return $invoice->statusFlags->contains('name', 'Tax certificate on-hand');
        })->sum('ewt');

        $computation = floatval($total - (floatval($paid_to_date + $totalCwt)));
        return $computation;
    }

    public function getUnbilledAmount($project)
    {
        $total = $project->amount - $project->invoices->sum('total');

        return $total;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated, $project_status = null)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'desc');

        // Fetch data as a collection and sort
        $sorted = $query->get()
            ->sort(function ($a, $b) use ($sort, $direction) {
                $method = method_exists($this, $sort) ? $sort : 'defaultSort';

                $valueA = $this->$method($a);
                $valueB = $this->$method($b);

                return $direction === 'asc'
                    ? $valueA <=> $valueB
                    : $valueB <=> $valueA;
            });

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
                $percentOfValue = 0;
                $denominator = $project->amount ?? 1;

                if ($project->invoices->isNotEmpty() && $denominator != 0) {
                    $percentOfValue = round(($project->invoices->sum('total') / $denominator) * 100);
                }
                
                if ($project_status == 'ongoing') {
                    return $percentOfValue < 100;
                } else if ($project_status == 'completed') {
                    return $percentOfValue >= 99.99 && $percentOfValue <= 100.01; // Allow for floating point imprecision
                }
                
                return true; // If status isn't recognized, include the project
            });
        }

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}