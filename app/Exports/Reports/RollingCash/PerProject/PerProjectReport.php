<?php

namespace App\Exports\Reports\RollingCash\PerProject;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerProjectReport implements WithMultipleSheets
{
    use Exportable;

    public $organization_id;

    public $reportDate;

    public $period;

    public $projectCode;

    public function __construct($organization_id, $reportDate, $period, $projectCode)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->projectCode = $projectCode;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Forecast Report'] = new ForecastReport(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode
        );

        $sheets['Expected Invoice'] = new ExpectedInvoiceCollection(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode
        );

        $sheets['Expected Other Inflows'] = new ExpectedOtherInflow(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode
        );

        $sheets['Anticipated Disbursements'] = new AnticipatedDisbursement(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode
        );

        $sheets['Anticipated Budget Allocation'] = new AnticipatedBudgetAllocation(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode
        );


        return $sheets;
    }

}
