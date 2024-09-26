<?php

namespace App\Exports\Outflows;

use App\Models\Outflows\PettyCashVoucher;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PettyCashVoucherExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $startDate;

    public $endDate;

    public $status;

    public function __construct($organization_id, $startDate, $endDate, $status = null)
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('cash-vouchers', null);
        $advances = PettyCashVoucher::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->with('pettyCashItems');
        if ($this->startDate && $this->endDate) {
            $advances = $advances->whereBetween('date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $advances = $advances->whereBetween('date', [$startdate, $enddate]);
        }
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $rows = collect();
        $advances->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.outflows.petty-cash-vouchers', compact(
            'rows',
            'startDate',
            'endDate',
        ));
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Amount Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // PCV Item Amount Column e.g 12,000.00
        ];
    }
}
