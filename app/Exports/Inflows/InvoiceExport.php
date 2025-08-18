<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class InvoiceExport implements WithMultipleSheets
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate, 
        $category,
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;
        $this->status = $status;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        $sheets['Invoice Transaction'] = new InvoicePerTransaction(
            $this->organization_id,
            $this->search,
            $this->startDate,
            $this->endDate,
            $this->category,
            $this->status
        );

        $sheets['Invoice Collection'] = new InvoicePerCollection(
            $this->organization_id,
            $this->search,
            $this->startDate,
            $this->endDate,
            $this->category,
            $this->status
        );

        return $sheets;
    }
}
