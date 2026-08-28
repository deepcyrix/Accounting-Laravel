<?php

namespace App\Services\Reports\RollingForecast;

use App\Helpers\CollectionHelper;

class AllProjectsService
{
    public function defaultSort($project)
    {
        return $project->cash_flow_forecast;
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
        return $project->actual_disbursements;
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
                'getActualCashInflow', 'getActualDisbursement', 'getNetCashFlow',
                'getExpectedInflow', 'getExpectedOutflow', 'getCashFlowForecast'];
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
            'getExpectedInflow' => $this->getExpectedInflow($project),
            'getExpectedOutflow' => $this->getExpectedOutflow($project),
            'getCashFlowForecast' => $this->getCashFlowForecast($project),
            default => $this->defaultSort($project),
        };
    }

    public function sortAndPaginate($query, bool $isPaginated, $sort = 'defaultSort', $direction = 'desc')
    {
        $rows = $query instanceof \Illuminate\Support\Collection ? $query : $query->get();
        $sorted = $this->sortRows($rows, $sort, $direction);

        if ($isPaginated) {
            return CollectionHelper::paginate($sorted, 50);
        }

        return $sorted;
    }
}