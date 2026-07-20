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

class PaymentRequestReconExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $status;

    public function __construct($organization_id, $search, $startDate, $endDate, $status = null)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('prf', null);
        $paymentRequests = PaymentRequest::query()
            ->with('bankTransactions')
            ->whereHas('bankTransactions', function($query){
                $query->where('recon_status', 'reconciled');
            })
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->search($this->search)
            ->with('paymentRequestItems', 'cashAdvance');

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
            'dr' => 'Disbursement Request',
            'tp' => 'Telex Payment',
        ];

        $mops = [
            'cav' => 'Cash Voucher',
            'chv' => 'Check Voucher',
            'pcv' => 'Petty Cash Voucher',
            'wt' => 'Disbursement Voucher',
            'txv' => 'Telex Voucher',
        ];

        return view('exports.outflows.payment-request-recons', [
            'rows' => $rows, 
            'prTypes' => $prTypes, 
            'mops' => $mops,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Allocated Amount Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Allocated to the Entry Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Outstanding Amount Column e.g 12,000.00
        ];
    }
}
