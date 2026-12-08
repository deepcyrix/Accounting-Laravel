<?php

namespace App\Exports\Reports\JournalEntrySummaryList;

use App\Services\Reports\JournalEntrySummaryList\QueryService;
use App\Services\Reports\JournalEntrySummaryList\SupportingDocumentLinkService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class JournalEntrySummary implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $period_range;

    public $search;

    public $status;

    public $module;

    public function __construct($organization_id, $period_range, $search, $status, $module)
    {
        $this->organization_id = $organization_id;
        $this->period_range = $period_range;
        $this->search = $search;
        $this->status = $status;
        $this->module = $module;
    }

    public function title(): string
    {
        return 'Journal Entry Summary List';
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================

        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);
            $start = Carbon::parse($start);
            $end = Carbon::parse($end);
        } else {
            // Default = This Year
            $start = now()->startOfYear();
            $end = now()->endOfYear();
        }

        $search = $this->search;
        $status = $this->status;
        $module = $this->module;

        // ==========================================================
        // Build Query
        // ==========================================================
        $queryService = new QueryService;
        $query = $queryService->getJournalEntries(
            $this->organization_id,
            $start,
            $end,
            $search,
            $module
        );

        // Status filter
        $query->when($status, function ($q) use ($status) {
            if ($status !== 'all') {
                $q->statusSort($status, [
                    'For Review',
                    'For Posting',
                    'Posted',
                    'Draft',
                ]);
            }
        });

        $query->with([
            'project',
            'lines' => function ($q) {
                $q->with([
                    'chartOfAccount',
                    'customer.addresses',
                    'vendor.addresses',
                ]);
            },
        ]);

        // ==========================================================
        // Results
        // ==========================================================
        $journals = $query->get();

        $linkService = new SupportingDocumentLinkService;
        $linkService->preload($journals);

        foreach ($journals as $journal) {
            $journal->supporting_document_docs = $linkService->resolveDocs($journal->journable);
            $journal->supporting_document_links = $linkService->resolveLinks($journal->journable);
        }

        return view('exports.reports.journal-entry-summary-list.journal-entry-summary', [
            'journals' => $journals,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Debit
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Credit
        ];
    }
}
