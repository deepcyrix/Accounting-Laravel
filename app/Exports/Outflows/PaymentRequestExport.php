<?php

namespace App\Exports\Outflows;

use App\Helpers\CategoryHelper;
use App\Models\Outflows\PaymentRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PaymentRequestExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $status;
    public $has_journal_entry;
    public $selectedApprover;
    public $selectedReviewer;
    public $has_voucher;
    public $has_tax_code;
    public $requirements_satisfied;
    public $recon_status;

    public function __construct($organization_id, $search, $startDate, $endDate, $status, $has_journal_entry, $selectedApprover, $selectedReviewer, $has_voucher = null, $has_tax_code = null, $requirements_satisfied = null, $recon_status = null)
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->has_journal_entry = $has_journal_entry;
        $this->selectedApprover = $selectedApprover;
        $this->selectedReviewer = $selectedReviewer;
        $this->has_voucher = $has_voucher;
        $this->has_tax_code = $has_tax_code;
        $this->requirements_satisfied = $requirements_satisfied;
        $this->recon_status = $recon_status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('prf', null);
        $selectedApprover = $this->selectedApprover;
        $selectedReviewer = $this->selectedReviewer;
        $has_voucher = $this->has_voucher;
        $has_tax_code = $this->has_tax_code;

        $paymentRequests = PaymentRequest::query()
            ->where('organization_id', $this->organization_id)
            ->when($this->requirements_satisfied === 'true', function ($query) {
                $query->requirementsSatisfied();
            })
            ->when($this->requirements_satisfied === 'false', function ($query) {
                $query->requirementsNotSatisfied();
            })
            ->when($has_voucher, function ($query) use ($has_voucher) {
                if ($has_voucher === 'with voucher') {
                    $query->hasRelatedVoucher();
                } else {
                    $query->doesntHaveRelatedVoucher();
                }
            })
            ->statusSort($this->status, $listedStatus)
            ->journalEntryFilter($this->has_journal_entry, 'total_amt')
            ->bankReconStatus($this->recon_status, 'total_amt')
            ->when($this->selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->when($has_tax_code, function ($query) use ($has_tax_code) {
                $has_tax_code === 'with tax code'
                    ? $query->whereNotNull('tax_code_id')
                    : $query->whereNull('tax_code_id');
            })
            ->search($this->search)
            ->with('paymentRequestItems', 'cashAdvance')
            ->latest();

        if ($this->startDate && $this->endDate) {
            $paymentRequests = $paymentRequests->whereBetween('req_payment_date', [$this->startDate, $this->endDate]);
        }

        $startDate = $this->startDate;
        $endDate = $this->endDate;

        $rows = collect();
        $paymentRequests->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        $prTypes = [
            'ca' => 'Cash Advance',
            'pca' => 'Project Cash Advance',
            'ip' => 'Invoice Payment',
            're' => 'Reimbursement',
            'dr' => 'Disbursement Request',
            'tp' => 'Telex Payment',
        ];

        $mops = [
            'cav' => 'Cash Voucher',
            'chv' => 'Check Voucher',
            'pcv' => 'Petty Cash Voucher',
            'wt' => 'Disbursement Voucher',
            'txv' => 'Telex Voucher',
        ];

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.outflows.payment-request',[
            'rows' => $processedRows, 
            'prTypes' => $prTypes, 
            'mops' => $mops,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER, // Prevent E+11 Value
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Amount Requested Column e.g 12,000.00
            'Q' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Amount Column e.g 12,000.00
            'W' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Breakdown Amount Column e.g 12,000.00
        ];
    }
}
