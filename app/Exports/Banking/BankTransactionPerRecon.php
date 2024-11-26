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

    public $xyear;

    public function __construct(int $bank_account_id, $organization_id, $xyear = null)
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->xyear = $xyear ?? Carbon::now()->year;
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
            ->whereYear('date', $this->xyear)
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
}
