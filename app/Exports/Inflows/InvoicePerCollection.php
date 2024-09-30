<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class InvoicePerCollection implements FromView, ShouldAutoSize, WithColumnFormatting
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $startDate, 
        $endDate, 
        $category,
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;
        $this->status = $status;
    }

    public function view(): View
    {
        if ($this->category == 'sales'){
            $module = 'sales-invoices';
        }
        else if ($this->category == 'service'){
            $module = 'service-invoices';
        }
        else {
            $module = 'progress-billing';
        }

        $listedStatus = listModuleStatuses($module);
        $invoices = Invoice::query()
            ->where('organization_id', $this->organization_id)
            ->with('histories')
            ->statusSort($this->status, $listedStatus)
            ->where('category', $this->category);
        if ($this->startDate && $this->endDate) {
            $invoices = $invoices->whereBetween('inv_date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $invoices = $invoices->whereBetween('inv_date', [$startdate, $enddate]);
        }
        $rows = collect();
        $invoices->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.inflows.collections', [
            'rows' => $rows,
            'startdate' => $this->startDate,
            'enddate' => $this->endDate,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Unit Cost Column e.g 12,000.00
        ];
    }


}
