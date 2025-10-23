<?php

namespace App\Services\Reports\CashflowSummary;

use App\Helpers\CollectionHelper;
use App\Models\Project;

class AllProjectsService 
{

    public function defaultSort($project)
    {
        return $project->name; // Example default column
    }
    public function getActualInvoiceCollection($project)
    {
        $invoices = collect([]);
        $projectInvoices = $project->invoices;
        foreach ($projectInvoices as $key => $invoice) {
            $transactions = $invoice->bankTransactions;

            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    // if ($transaction->date->between($startDate, $endDate)) {
                        $invoices->push($transaction);
                    // }
                }
            }
        }

        return $invoices->sum('pivot.allocated_amount');
    }

    public function getActualAdvanceCollections($project)
    {
        $receipts = collect([]);
        $projectReceipts = $project->acknowledgementReceipts;
        foreach ($projectReceipts as $key => $receipt) {
            $transactions = $receipt->bankTransactions;

            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    // if ($transaction->date->between($startDate, $endDate)) {
                        $receipt->push($transaction);
                    // }
                }
            }
        }

        return $receipts->sum('pivot.allocated_amount');
    }

    public function getActualOtherInflow($project)
    {
        $otherInflows = collect([]);
        $projectOtherInflows = $project->otherInflows;
        foreach ($projectOtherInflows as $key => $other_inflow) {
            $transactions = $other_inflow->bankTransactions;

            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    // if ($transaction->date->between($startDate, $endDate)) {
                        $other_inflow->push($transaction);
                    // }
                }
            }
        }

        return $otherInflows->sum('pivot.allocated_amount');
    }

    public function getActualCashInflow($project)
    {
        $collectionInvoice = $this->getActualInvoiceCollection($project);
        $otherInflowTotal = $this->getActualOtherInflow($project);

        $totalActualCashInflow = $collectionInvoice + $otherInflowTotal;

        return $totalActualCashInflow;
    }

    public function getActualDisbursement($project)
    {
        $paymentRequests = collect([]);
        $projectPaymentRequests = $project->paymentRequests;
        foreach ($projectPaymentRequests as $key => $paymentRequest) {
            $transactions = $paymentRequest->bankTransactions;

            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    // if ($transaction->date->between($startDate, $endDate)) {
                        $paymentRequests->push($transaction);
                    // }
                }
            }
        }

        return $paymentRequests->sum('pivot.allocated_amount');
    }

    public function getNetCashFlow($project)
    {
        $totalActualCashInflow = $this->getActualCashInflow($project);
        $totalActualDisbursement = $this->getActualDisbursement($project);

        $totalNetCashFlow = $totalActualCashInflow - $totalActualDisbursement;

        return $totalNetCashFlow;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'asc');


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

        // Handle pagination if required
        if ($isPaginated) {

            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}