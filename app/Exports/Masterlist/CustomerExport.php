<?php

namespace App\Exports\Masterlist;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CustomerExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public function __construct($organization_id)
    {
        $this->organization_id = $organization_id;
    }
    
    public function view(): View
    {
        $rows = collect();
        $query = Customer::query()
            ->where('organization_id', $this->organization_id)
            ->with('addresses');

        $query->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.masterlist.customers', ['rows' => $rows]);
    }

    public function columnFormats(): array
    {
        return [
            // 'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Withdrawal Column e.g 12,000.00
        ];
    }
}
