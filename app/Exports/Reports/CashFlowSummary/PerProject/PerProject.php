<?php

namespace App\Exports\Reports\CashFlowSummary\PerProject;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerProject implements WithMultipleSheets
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $project;

    public $categories;

    public function __construct($organization_id, $startDate, $endDate, $period, $project, $categories)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->project = $project;
        $this->categories = $categories;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Cashflow Summary'] = new CashflowSummary(
            $this->organization_id,
            $this->startDate,
            $this->endDate,
            $this->period,
            $this->project
        );

        $sheets['Actual Invoice Collection'] = new ActualInvoiceCollection(
            $this->organization_id,
            $this->startDate,
            $this->endDate,
            $this->period,
            $this->project
        );

        $sheets['Actual Other Inflow'] = new ActualOtherInflow(
            $this->organization_id,
            $this->startDate,
            $this->endDate,
            $this->period,
            $this->project
        );

        $sheets['Actual Disbursement'] = new ActualDisbursement(
            $this->organization_id,
            $this->startDate,
            $this->endDate,
            $this->period,
            $this->project
        );

        return $sheets;
    }
}
