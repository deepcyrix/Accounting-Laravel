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

    public $search;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public $recon_status;

    public function __construct(
        $organization_id,
        $search,
        $startDate,
        $endDate,
        $category,
        $status = null,
        $recon_status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;
        $this->status = $status;
        $this->recon_status = $recon_status;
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
            ->search($this->search)
            ->statusSort($this->status, $listedStatus)
            ->bankReconStatus($this->recon_status, 'total')
            ->where('category', $this->category)
            ->latest();
        if ($this->startDate && $this->endDate) {
            $invoices = $invoices->whereBetween('inv_date', [$this->startDate, $this->endDate]);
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
            'H' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Unit Cost Column e.g 12,000.00
        ];
    }


}
