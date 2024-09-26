<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\AcknowledgementReceipt;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ReceiptExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $startDate;

    public $endDate;
    // public string $category;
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

    public function view(): View
    {
        $listedStatus = listStatuses('acknowledgement-receipts', '');
        $receipts = AcknowledgementReceipt::query()
            ->statusSort($this->status, $listedStatus)
            ->where('organization_id', $this->organization_id);
        if ($this->startDate && $this->endDate) {
            $receipts = $receipts->whereBetween('received_date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $receipts = $receipts->whereBetween('received_date', [$startdate, $enddate]);
        }
        $rows = collect();
        $receipts->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.inflows.acknowledgement-receipts', compact('rows'));
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
        ];
    }
}
