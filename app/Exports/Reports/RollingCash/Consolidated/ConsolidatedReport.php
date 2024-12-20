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

    public function __construct($organization_id, $reportDate, $period)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Cash Position Report'] = new CashPosition(
            $this->organization_id,
            $this->reportDate,
            $this->period,
        );

        // $sheets['Invoice Transaction'] = new InvoicePerTransaction(
        //     $this->organization_id,
        //     $this->startDate,
        //     $this->endDate,
        //     $this->category,
        //     $this->status
        // );

        // $sheets['Invoice Collection'] = new InvoicePerCollection(
        //     $this->organization_id,
        //     $this->startDate,
        //     $this->endDate,
        //     $this->category,
        //     $this->status
        // );

        return $sheets;
    }
}
