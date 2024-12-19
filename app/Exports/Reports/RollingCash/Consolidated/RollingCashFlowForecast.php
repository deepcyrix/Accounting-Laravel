<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RollingCashFlowForecast implements WithMultipleSheets
{

    use Exportable;

    public function __construct()
    {

    }

    public function sheets(): array
    {
        $sheets = [];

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
