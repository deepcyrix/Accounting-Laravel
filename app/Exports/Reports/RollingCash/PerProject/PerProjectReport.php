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

    public $categories;

    public function __construct($organization_id, $reportDate, $period, $projectCode, $categories)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->projectCode = $projectCode;
        $this->categories = $categories;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Forecast Report'] = new ForecastReport(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode,
            $this->categories,
        );

        $sheets['Expected Invoice'] = new ExpectedInvoiceCollection(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode,
            $this->categories,
        );

        $sheets['Expected Other Inflows'] = new ExpectedOtherInflow(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode,
            $this->categories,
        );

        $sheets['Anticipated Disbursements'] = new AnticipatedDisbursement(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode,
            $this->categories,
        );

        $sheets['Anticipated Budget Allocation'] = new AnticipatedBudgetAllocation(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->projectCode,
            $this->categories,
        );


        return $sheets;
    }

}
