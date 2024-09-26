<?php

namespace App\Exports\Outflows;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CashAdvanceExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $startDate;

    public $endDate;

    public $moduleClass;

    public $status;

    public function __construct($organization_id, $startDate, $endDate, $moduleClass, $status = null)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->moduleClass = $moduleClass;
        $this->status = $status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('cash-advances', null);
        $advances = $this->moduleClass::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->with('liquidations');
        if ($this->startDate && $this->endDate) {
            $advances = $advances->whereBetween('request_date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $advances = $advances->whereBetween('request_date', [$startdate, $enddate]);
        }
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $rows = collect();
        $advances->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        $project = false;
        if ($this->moduleClass == "App\Models\Outflows\ProjectCashAdvance") {
            $project = true;
        }

        return view('exports.outflows.advances', compact(
            'rows', 
            'project',
            'startDate',
            'endDate',
        ));
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // CA Budget Amount Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // CA Actual Amount Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Variance Value Column e.g 12,000.00
            'S' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Budget Amount Column e.g 12,000.00
            'T' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Actual Amount Column e.g 12,000.00
            'V' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Input Tax Column e.g 12,000.00
        ];
    }
}
