<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\OtherInflow;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class OtherInflowReconExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $startDate, 
        $endDate, 
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function title(): string
    {
        return "Bank Recons Entries";
    }

    public function view(): View
    {

        $listedStatus = listStatuses('other-inflows', null);
        $rows = collect();

        $invoices = OtherInflow::query()
            ->with('bankTransactions')
            ->whereHas('bankTransactions', function($query){
                $query->where('recon_status', 'reconciled');
            })
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ;

        // if ($this->startDate && $this->endDate) {
        //     $invoices = $invoices->whereBetween('expected_date', [$this->startDate, $this->endDate]);
        // } else {
        //     $startdate = Carbon::now()->startOfMonth()->toDateString();
        //     $enddate = Carbon::now()->endOfMonth()->toDateString();
        //     $invoices = $invoices->whereBetween('expected_date', [$startdate, $enddate]);
        // }
        $invoices->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        return view('exports.inflows.other-inflow-recons',[
            'rows' => $rows,
            'startdate' => $this->startDate,
            'enddate' => $this->endDate,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Allocated Amount Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Allocated to the Entry Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Outstanding Amount Column e.g 12,000.00
        ];
    }
}
