<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ConsolidatedReport implements WithMultipleSheets
{

    use Exportable;

    public $organization_id;

    public $reportDate;

    public $period;

    public $categories;

    public function __construct($organization_id, $reportDate, $period, $categories)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Cash Position Report'] = new CashPosition(
            $this->organization_id,
            $this->reportDate,
            $this->period,
        );

        $sheets['Rolling Cash Flow Forecast'] = new RollingCashFlowForecast(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        $sheets['Expected Invoice Collections'] = new ExpectedInvoices(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        $sheets['Expected Advance Collections'] = new ExpectedAdvanceCollections(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        $sheets['Expected Other Inflows'] = new ExpectedOtherInflows(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        $sheets['Anticipated Disbursement'] = new AnticipatedDisbursements(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        $sheets['Anticipated Budget Allocation'] = new AnticipatedBudgetAllocation(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
        );

        return $sheets;
    }
}
