<?php

namespace App\Exports\Inflows;

use App\Helpers\CategoryHelper;
use App\Models\Inflows\Invoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class InvoicePerTransaction implements FromView, ShouldAutoSize, WithColumnFormatting
{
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
    
    public function query(): Builder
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
        $selectedApprover = $this->selectedApprover;
        $selectedReviewer = $this->selectedReviewer;

        $invoices = Invoice::query()
            ->where('organization_id', $this->organization_id)
            ->with(['invoiceItems', 'organizationBranch'])
            ->search($this->search)
            ->when($this->status === 'Partially collected', function ($query) use ($listedStatus) {
                $query->where(function ($query) use ($listedStatus) {
                    $query->statusSort('Partially collected', $listedStatus)
                        ->orWhere(function ($query) {
                            $query->whereHas('statusFlags', function ($query) {
                                $query->where('name', 'Tax certificate on-hand')
                                    ->where('id', function ($query) {
                                        $query->selectRaw('MAX(id)')
                                            ->from('status_flags')
                                            ->whereColumn('flaggable_id', 'invoices.id')
                                            ->where('status_flags.flaggable_type', (new Invoice())->getMorphClass());
                                    });
                            })
                                ->whereDoesntHave('statusFlags', function ($query) {
                                    $query->where('name', 'Fully collected');
                                })
                                ->whereHas('statusFlags', function ($query) {
                                    $query->where('name', 'Partially collected');
                                });
                        });
                });
            }, function ($query) use ($listedStatus) {
                $query->statusSort($this->status, $listedStatus);

                if ($this->status === 'Tax certificate on-hand') {
                    $query->whereHas('statusFlags', function ($query) {
                        $query->where('name', 'Fully collected');
                    });
                }
            })
            ->journalEntryFilter($this->has_journal_entry, 'total')
            ->bankReconStatus($this->recon_status, 'total')
            ->when($selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->where('category', $this->category)
            ->latest();
        if ($this->startDate && $this->endDate) {
            $invoices = $invoices->whereBetween('inv_date', [$this->startDate, $this->endDate]);
        }

        return $invoices;
    }

    public function view(): View
    {
        $invoices = $this->query();

        $rows = collect();
        $invoices->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        $header = 'Quantity';
        if ($this->category == 'progress-billing') {
            $header = 'Percentage';
        }

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.inflows.invoices', [
            'rows' => $processedRows,
            'header' => $header,
            'startdate' => $this->startDate,
            'enddate' => $this->endDate,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Quantity/Percentage
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Unit Cost Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Subtotal Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // VAT Sales Column e.g 12,000.00
            'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // VAT Zero Rated Column e.g 12,000.00
            'Q' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // VAT Exempt Column e.g 12,000.00
            'R' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Subtotal Sales Column e.g 12,000.00
            'S' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // VAT Column e.g 12,000.00
            'T' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
        ];
    }
}
