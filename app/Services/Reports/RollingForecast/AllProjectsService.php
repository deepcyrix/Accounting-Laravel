<?php

namespace App\Services\Reports\RollingForecast;

use App\Helpers\CollectionHelper;
use App\Models\Project;

class AllProjectsService 
{

    public function defaultSort($project)
    {
        return $project->cash_flow_forecast; // Example default column
    }
    public function getActualInvoiceCollection($project)
    {
        return $project->total_invoice_actuals;
    }

    public function getActualOtherInflow($project)
    {
        return $project->total_other_inflow_actuals;
    }

    public function getActualCashInflow($project)
    {
        return $project->actual_cash_inflows;
    }

    public function getActualDisbursement($project)
    {
        return $project->total_payment_request_actual;
    }

    public function getNetCashFlow($project)
    {
        return $project->net_flow;
    }

    public function getExpectedInflow($project)
    {
        return $project->expected_inflows;
    }

    public function getExpectedOutflow($project)
    {
        return $project->expected_outflows;
    }

    public function getCashFlowForecast($project)
    {
        return $project->cash_flow_forecast;
    }

    /**
     * Handle sorting and pagination.
     */
    public function sortAndPaginate($query, bool $isPaginated)
    {
        $sort = request()->get('sort', 'defaultSort');
        $direction = request()->get('direction', 'desc');


        // Fetch data as a collection and sort
        $sorted = $query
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