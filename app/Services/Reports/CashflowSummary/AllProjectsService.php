<?php

namespace App\Services\Reports\CashflowSummary;

use App\Helpers\CollectionHelper;

class AllProjectsService
{
    public function defaultSort($project)
    {
        return $project->name;
    }

    public function getActualInvoiceCollection($project)
    {
        $invoices = collect([]);
        $projectInvoices = $project->invoices;
        foreach ($projectInvoices as $key => $invoice) {
            $transactions = $invoice->bankTransactions;
            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    $invoices->push($transaction);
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
                    $receipts->push($transaction);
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
                    $otherInflows->push($transaction);
                }
            }
        }
        return $otherInflows->sum('pivot.allocated_amount');
    }

    public function getActualCashInflow($project)
    {
        $collectionInvoice = $this->getActualInvoiceCollection($project);
        $otherInflowTotal = $this->getActualOtherInflow($project);
        return $collectionInvoice + $otherInflowTotal;
    }

    public function getActualDisbursement($project)
    {
        $paymentRequests = collect([]);
        $projectPaymentRequests = $project->paymentRequests;
        foreach ($projectPaymentRequests as $key => $paymentRequest) {
            $transactions = $paymentRequest->bankTransactions;
            if ($transactions->count() > 0) {
                foreach ($transactions as $transaction) {
                    $paymentRequests->push($transaction);
                }
            }
        }
        return $paymentRequests->sum('pivot.allocated_amount');
    }

    public function getNetCashFlow($project)
    {
        return $this->getActualCashInflow($project) - $this->getActualDisbursement($project);
    }

    public function sortRows($rows, $sort, $direction)
    {
        $sort = in_array($sort, $this->sortKeys(), true) ? $sort : 'defaultSort';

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

    protected function sortKeys(): array
    {
        return ['name', 'code', 'getActualInvoiceCollection', 'getActualOtherInflow',
                'getActualCashInflow', 'getActualDisbursement', 'getNetCashFlow'];
    }

    protected function sortValue($project, $sort)
    {
        return match ($sort) {
            'name' => $project->name,
            'code' => $project->code,
            'getActualInvoiceCollection' => $this->getActualInvoiceCollection($project),
            'getActualOtherInflow' => $this->getActualOtherInflow($project),
            'getActualCashInflow' => $this->getActualCashInflow($project),
            'getActualDisbursement' => $this->getActualDisbursement($project),
            'getNetCashFlow' => $this->getNetCashFlow($project),
            default => $this->defaultSort($project),
        };
    }

    public function sortAndPaginate($query, bool $isPaginated, $sort = 'defaultSort', $direction = 'asc')
    {
        $rows = $query instanceof \Illuminate\Support\Collection ? $query : $query->get();
        $sorted = $this->sortRows($rows, $sort, $direction);

        if ($isPaginated) {
            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}