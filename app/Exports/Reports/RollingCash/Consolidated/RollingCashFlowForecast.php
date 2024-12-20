<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RollingCashFlowForecast implements WithMultipleSheets
{

    use Exportable;

    public $organization_id;

    public $reportDate;

    public function __construct($organization_id, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->reportDate;
    }

    public function sheets(): array
    {
        $sheets = [];

        return $sheets;
    }
}
