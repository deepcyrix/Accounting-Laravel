<?php

namespace App\Exports\Outflows;

use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PaymentRequestExport implements FromView, ShouldAutoSize, WithColumnFormatting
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
        $listedStatus = listStatuses('prf', null);
        $paymentRequests = PaymentRequest::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->with('paymentRequestItems', 'cashAdvance');
        if ($this->startDate && $this->endDate) {
            $paymentRequests = $paymentRequests->whereBetween('req_payment_date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $paymentRequests = $paymentRequests->whereBetween('req_payment_date', [$startdate, $enddate]);
        }
        $startDate = $this->startDate;
        $endDate = $this->endDate;

        $rows = collect();
        $paymentRequests->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        $prTypes = [
            'ca' => 'Cash Advance',
            'pca' => 'Project Cash Advance',
            'ip' => 'Invoice Payment',
            're' => 'Reimbursement',
        ];

        $mops = [
            'cav' => 'Cash Voucher',
            'chv' => 'Check Voucher',
            'pcv' => 'Petty Cash Voucher',
            'wt' => 'Disbursement Voucher',
            'txv' => 'Telex Voucher',
        ];

        return view('exports.outflows.payment-request', compact(
            'rows', 
            'prTypes', 
            'mops',
            'startDate',
            'endDate'
        ));
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Amount Requested Column e.g 12,000.00
            'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
            'V' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Breakdown Amount Column e.g 12,000.00
        ];
    }
}
