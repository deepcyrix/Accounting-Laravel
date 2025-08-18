<?php

namespace App\Exports\Banking;

use App\Models\Banking\BankRecon;
use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BankTransactionPerRecon implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $bank_account_id;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $transaction_type;

    public $trans_amt_max;

    public $trans_amt_min;

    public $recon_status;

    public $with_remarks;

    public $with_sourceDoc;

    public function __construct(
        int $bank_account_id,
        $organization_id,
        $search,
        string $transaction_type,
        $startDate,
        $endDate,
        $trans_amt_max,
        $trans_amt_min,
        $recon_status,
        $with_remarks,
        $with_sourceDoc
    )
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->transaction_type = $transaction_type;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->trans_amt_max = $trans_amt_max;
        $this->trans_amt_min = $trans_amt_min;
        $this->recon_status = $recon_status;
        $this->with_remarks = $with_remarks;
        $this->with_sourceDoc = $with_sourceDoc;
    }

    public function title(): string
    {
        return "Bank Recons Entries";
    }

    public function view(): View
    {
        $rows = collect();

        $query = BankTransaction::query()
            ->with([
                'paymentRequests', 
                'budgetAllocations', 
                'invoices', 
                'otherInflows',
                'cashVouchers',
                'checkVouchers',
                'telexVouchers',
                'disbursementVouchers',
                'bankAccount',
                'bankRecon',
            ])
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            //Date Range Filter
            ->when($this->startDate && $this->endDate, function ($q) {
                $startDate = Carbon::parse($this->startDate)->format('Y-m-d');
                $endDate = Carbon::parse($this->endDate)->format('Y-m-d');
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            // Transaction type Filter
            ->when($this->transaction_type, function ($query){
                if ($this->transaction_type == 'withdrawal') {
                    $query->where('withdrawal', '!=', null);
                } else if ($this->transaction_type == 'deposit'){
                    $query->where('deposit', '!=', null);
                }
            })
            // Transaction Min and Max
            ->when($this->trans_amt_min || $this->trans_amt_max, function ($query) {
                $min = $this->parseMoney($this->trans_amt_min);
                $max = $this->parseMoney($this->trans_amt_max);

                if ($min && $max) {
                    $query->whereBetween('balance', [$min, $max]);
                } elseif ($min) {
                    $query->where('balance', '>=', $min);
                } elseif ($max) {
                    $query->where('balance', '<=', $max);
                }
            })
            // With Remarks Filter
            ->when($this->with_remarks, function($query) {
                $query->where('remarks', '!=', null);
            })
            // ->when($this->with_conversion, function($query) {
            //     $query->where('conversion_rate', '!=', null);
            // })
            ->when($this->with_sourceDoc, function($query) {
                $query->whereHas('bankStatements');
            })
            ->search($this->search)
            ->where('recon_status', '=','reconciled')
            ->orderBy('date', 'asc')
            ->orderBy('level', 'asc');
        
        $query->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });


        return view('exports.banking.recons', [
            'rows' => $rows,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Allocated Amount Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Allocated to the Entry Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Outstanding Amount Column e.g 12,000.00
        ];
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }
}
