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
    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;

    public $recon_status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate, 
        $category,
        $status = null,
        $has_journal_entry,
        $selectedApprover,
        $selectedReviewer,
        $recon_status = null
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;
        $this->status = $status;
        $this->has_journal_entry = $has_journal_entry;
        $this->selectedApprover = $selectedApprover;
        $this->selectedReviewer = $selectedReviewer;
        $this->recon_status = $recon_status;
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
            $this->status,
            $this->has_journal_entry,
            $this->selectedApprover,
            $this->selectedReviewer,
            $this->recon_status,
        );

        $sheets['Invoice Collection'] = new InvoicePerCollection(
            $this->organization_id,
            $this->search,
            $this->startDate,
            $this->endDate,
            $this->category,
            $this->status,
            $this->recon_status
        );

        return $sheets;
    }
}
