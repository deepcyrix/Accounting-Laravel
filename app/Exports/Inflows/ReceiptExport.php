<?php

namespace App\Exports\Inflows;

use App\Helpers\CategoryHelper;
use App\Models\Inflows\AcknowledgementReceipt;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ReceiptExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;
    // public string $category;
    public $status;

    public $recon_status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate,
        $status = null,
        $recon_status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->recon_status = $recon_status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('acknowledgement-receipts', '');
        $receipts = AcknowledgementReceipt::query()
            ->statusSort($this->status, $listedStatus)
            ->bankReconStatus($this->recon_status, 'amount')
            ->search($this->search)
            ->where('organization_id', $this->organization_id);
        if ($this->startDate && $this->endDate) {
            $receipts = $receipts->whereBetween('received_date', [$this->startDate, $this->endDate]);
        }

        $rows = collect();
        $receipts->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.inflows.acknowledgement-receipts', [
            'rows' => $processedRows,
            'startdate' => $this->startDate,
            'enddate' => $this->endDate,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
        ];
    }
}
