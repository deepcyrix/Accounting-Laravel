<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class InvoiceReconExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public function __construct($organization_id)
    {  
        $this->organization_id = $organization_id;
    }

    public function title(): string
    {
        return "Bank Recons Entries";
    }

    public function view(): View
    {
        $rows = collect();

        $query = Invoice::query()
            ->with('bankTransactions')
            ->whereHas('bankTransactions', function($query){
                $query->where('recon_status', 'reconciled');
            })
            ->where('organization_id', $this->organization_id)
            ;

        return view('exports.banking.recons');
    }

    public function columnFormats(): array
    {
        return [
            
        ];
    }
}
