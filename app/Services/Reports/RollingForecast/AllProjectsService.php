<?php

namespace App\Services\Reports\RollingForecast;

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

    public function getExpectedInflow($project)
    {
        $startDate = date('Y-m-d', strtotime(request()->start_date ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime(request()->end_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);
        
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
                ->where('due_date', '<=', end($dateRanges))
                ->get();

        $forecastOtherInflows = $project->otherInflows()
                ->where('status', 'active') // Scenario 2 based on document
                // ->doesntHave('bankTransactions') // Scenario 1 based on Bank Recon (all status)
                ->where('expected_date', '<=', $endDate)
                ->get();
        $actual_collected_histories = $forecastInvoices->flatMap(function ($invoice){
            return $invoice
                ->histories
                ->pluck('pivot.amount');
        })->sum();
        $cwt = $forecastInvoices->sum('ewt');

        $outstanding_balance = $forecastInvoices->sum('total') - ($actual_collected_histories + $cwt);
        
        $expectedInflows =
                // ($forecastOtherInflows->sum('total_expected_amt') - $actual_other_inflow[$project->id]) // Scenario 1 based on Bank recon
                $forecastOtherInflows->sum('total_expected_amt') // Scenario 2 based on document
                + $outstanding_balance
                ;

        return $expectedInflows;
    }

    public function getExpectedOutflow($project)
    {

        $startDate = date('Y-m-d', strtotime(request()->start_date ?? '-12 months'));
        $endDate = date('Y-m-d', strtotime(request()->end_date ?? 'now'));
        $dateRanges = generateDateRange($startDate, $endDate);

        $forecastBudgetAllocations = $project->budgetAllocations()
            ->doesntHave('bankTransactions')
            ->where('approx_date', '<=', $endDate)
            ->whereIn('status', ['active'])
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
            ->whereBetween('request_date', [$startDate, $endDate])
            ->get();
            
        $expectedOutflows = $forecastBudgetAllocations->sum('total_amt')
                + $forecastPaymentRequests->sum('total_amt')
                ;
        return $expectedOutflows;

    }

    public function getCashFlowForecast($project)
    {
        $totalExpectedInflows = $this->getExpectedInflow($project);
        $totalExpectedOutflows = $this->getExpectedOutflow($project);

        $total = $totalExpectedInflows - $totalExpectedOutflows;

        return $total;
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