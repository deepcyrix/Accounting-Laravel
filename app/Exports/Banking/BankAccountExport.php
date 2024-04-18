<?php

namespace App\Exports\Banking;

use App\Models\Banking\BankAccount;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BankAccountExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public function __construct($organization_id)
    {
        $this->organization_id = $organization_id;
    }
    
    public function view(): View
    {
        $accounts = BankAccount::query()
            ->where('organization_id',$this->organization_id);
        $rows = collect();
        $accounts->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });
        return view('exports.banking.bank-accounts', compact('rows'));
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Balance Column e.g 12,000.00
            // 'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // TV Item Amount Column e.g 12,000.00
        ];
    }
}
