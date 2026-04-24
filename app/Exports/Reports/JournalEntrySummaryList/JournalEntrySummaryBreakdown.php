<?php

namespace App\Exports\Reports\JournalEntrySummaryList;

use App\Services\Reports\JournalEntrySummaryList\QueryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class JournalEntrySummaryBreakdown implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return "Journal Entry Breakdown";
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================

        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);
            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Year
            $start = now()->startOfYear();
            $end   = now()->endOfYear();
        }

        $search = $this->search;
        $status = $this->status;
        $module = $this->module;

        // ==========================================================
        // Build Query
        // ==========================================================
        $queryService = new QueryService();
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

        // Load with lines and related data
        $query->with([
            'lines' => function ($q) {
                $q->with(['chartOfAccount', 'customer', 'vendor']);
            }
        ]);

        // ==========================================================
        // Results
        // ==========================================================
        $journals = $query->get();

        return view('exports.reports.journal-entry-summary-list.journal-entry-summary-breakdown', [
            'journals' => $journals
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Debit Amount
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Credit Amount
        ];
    }
}
