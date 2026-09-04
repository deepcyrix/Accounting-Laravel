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

    public $sort;

    public $direction;

    public $invoiceSort;

    public $invoiceDirection;

    public $receiptSort;

    public $receiptDirection;

    public $otherInflowSort;

    public $otherInflowDirection;

    public $paymentRequestSort;

    public $paymentRequestDirection;

    public $budgetAllocationSort;

    public $budgetAllocationDirection;

    public function __construct(
        $organization_id,
        $reportDate,
        $period,
        $categories,
        $sort = null,
        $direction = 'asc',
        $invoiceSort = null,
        $invoiceDirection = 'asc',
        $receiptSort = null,
        $receiptDirection = 'asc',
        $otherInflowSort = null,
        $otherInflowDirection = 'asc',
        $paymentRequestSort = null,
        $paymentRequestDirection = 'asc',
        $budgetAllocationSort = null,
        $budgetAllocationDirection = 'asc'
    ) {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
        $this->invoiceSort = $invoiceSort;
        $this->invoiceDirection = $invoiceDirection;
        $this->receiptSort = $receiptSort;
        $this->receiptDirection = $receiptDirection;
        $this->otherInflowSort = $otherInflowSort;
        $this->otherInflowDirection = $otherInflowDirection;
        $this->paymentRequestSort = $paymentRequestSort;
        $this->paymentRequestDirection = $paymentRequestDirection;
        $this->budgetAllocationSort = $budgetAllocationSort;
        $this->budgetAllocationDirection = $budgetAllocationDirection;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Cash Position Report'] = new CashPosition(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->sort,
            $this->direction,
        );

        $sheets['Rolling Cash Flow Forecast'] = new RollingCashFlowForecast(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->sort,
            $this->direction,
        );

        $sheets['Expected Invoice Collections'] = new ExpectedInvoices(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->invoiceSort,
            $this->invoiceDirection,
        );

        $sheets['Expected Advance Collections'] = new ExpectedAdvanceCollections(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->receiptSort,
            $this->receiptDirection,
        );

        $sheets['Expected Other Inflows'] = new ExpectedOtherInflows(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->otherInflowSort,
            $this->otherInflowDirection,
        );

        $sheets['Anticipated Disbursement'] = new AnticipatedDisbursements(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->paymentRequestSort,
            $this->paymentRequestDirection,
        );

        $sheets['Anticipated Budget Allocation'] = new AnticipatedBudgetAllocation(
            $this->organization_id,
            $this->reportDate,
            $this->period,
            $this->categories,
            $this->budgetAllocationSort,
            $this->budgetAllocationDirection,
        );

        return $sheets;
    }
}
