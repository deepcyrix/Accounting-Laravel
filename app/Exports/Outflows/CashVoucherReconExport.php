<?php

namespace App\Exports\Outflows;

use App\Models\Outflows\CashVoucher;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CashVoucherReconExport  implements FromView, ShouldAutoSize, WithColumnFormatting
{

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
        $advances = CashVoucher::query()
            ->with('bank_transactions')
            ->whereHas('bankTransactions', function($query){
                $query->where('recon_status', 'reconciled');
            })
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->with('cashItems');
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

        return view('exports.outflows.cash-voucher-recons', compact(
            'rows',
            'startDate',
            'endDate',
        ));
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
