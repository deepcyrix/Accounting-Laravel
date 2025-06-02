<?php

namespace App\Exports\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BankTransactionPerEntry implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return "Bank Transactions";
    }


    public function view(): View
    {
        $rows = collect();
        $bankAcct = BankAccount::where('organization_id', $this->organization_id)->find($this->bank_account_id);
        $query = BankTransaction::query()
            ->with([
                'paymentRequests', 
                'budgetAllocations', 
                'invoices', 
                'otherInflows',
                'cashVouchers',
                'checkVouchers',
                'telexVouchers',
                'disbursementVouchers'
            ])
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            ->whereYear('date', $this->xyear)
            ->orderBy('date', 'asc')
            ->orderBy('level', 'asc')
            ->with('bankAccount');

        $query->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        $iso_code = $bankAcct->currency->iso_code;

        return view('exports.banking.transactions', [
            'rows' => $rows,
            'iso_code' => $iso_code
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Withdrawal Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Deposit Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Balance Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Variance Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Exchange Rates Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // PHP Withdrawal Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // PHP Deposit Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // PHP Balance Column e.g 12,000.00
        ];
    }
}
