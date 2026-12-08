<?php

namespace App\Exports\Reports\JournalEntrySummaryList;

use App\Models\Core\Category;
use App\Services\Reports\JournalEntrySummaryList\QueryService;
use App\Services\Reports\JournalEntrySummaryList\SupportingDocumentLinkService;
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

    public $allCategoryIds;

    public function __construct($organization_id, $period_range, $search, $status, $module, $allCategoryIds)
    {
        $this->organization_id = $organization_id;
        $this->period_range = $period_range;
        $this->search = $search;
        $this->status = $status;
        $this->module = $module;
        $this->allCategoryIds = $allCategoryIds;
    }

    public function title(): string
    {
        return 'Journal Entry Breakdown';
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
        $allCategoryIds = $this->allCategoryIds;

        // ==========================================================
        // Build Query
        // ==========================================================
        $queryService = new QueryService;
        $query = $queryService->getJournalEntries(
            $this->organization_id,
            $start,
            $end,
            $search,
            $module,
            ! empty($allCategoryIds) ? $allCategoryIds : null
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
            'project',
            'lines' => function ($q) {
                $q->with([
                    'chartOfAccount',
                    'customer.addresses',
                    'vendor.addresses',
                ]);
            },
        $linkService = new SupportingDocumentLinkService;
        $linkService->preload($journals);

        foreach ($journals as $journal) {
            $journal->supporting_document_docs = $linkService->resolveDocs($journal->journable);
            $journal->supporting_document_links = $linkService->resolveLinks($journal->journable);
        }

        // Process category hierarchies
        $parentColumns = $this->getParentCategoryColumns();
        $processedJournals = $this->mapJournalCategories($journals, $parentColumns);

        return view('exports.reports.journal-entry-summary-list.journal-entry-summary-breakdown', [
            'journals' => $processedJournals,
            'parentColumns' => $parentColumns,
        ]);
    }

    private function getParentCategoryColumns()
    {
        $parents = Category::query()
            ->defaultOrder()
            ->get()
            ->toTree();

        $columns = collect();

        foreach ($parents as $node) {
            if ($node->children->isNotEmpty()) {
                $columns->put($node->id, $node->name);
            }

            $this->collectParentChildren($node, $columns);
        }

        return $columns->toArray();
    }

    private function collectParentChildren($node, &$columns)
    {
        foreach ($node->children as $child) {
            if ($child->children->isNotEmpty()) {
                $columns->put($child->id, $child->name);
            }

            $this->collectParentChildren($child, $columns);
        }
    }

    private function mapJournalCategories($journals, $parentColumns)
    {
        foreach ($journals as $journal) {

            // Initialize all parent columns with dash
            $mapped = [];

            foreach ($parentColumns as $parentId => $parentName) {
                $mapped[$parentId] = '-';
            }

            // For every ancestor in lineage that is also a parent column,
            foreach ($journal->categories as $category) {

                // Full lineage from root to current category
                $lineage = $category->ancestors
                    ->push($category)
                    ->values();

                foreach ($lineage as $index => $node) {

                    if (! array_key_exists($node->id, $mapped)) {
                        continue;
                    }

                    // Get ONLY the immediate child under this parent
                    $child = $lineage->get($index + 1);

                    if (! $child) {
                        continue;
                    }

                    $value = $child->name;

                    if ($mapped[$node->id] === '-') {
                        $mapped[$node->id] = $value;
                    }
                }
            }

            $journal->categoryColumns = $mapped;
        }

        return $journals;
    }

    /**
     * Calculate the maximum depth of any category tree. Level approach
     */
    private function getMaxCategoryDepth($journals)
    {
        $maxDepth = 0;

        foreach ($journals as $journal) {
            foreach ($journal->categories as $category) {
                $depth = $category->ancestors->count();
                $maxDepth = max($maxDepth, $depth);
            }
        }

        return $maxDepth;
    }

    public function columnFormats(): array
    {
        return [
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Debit
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Credit
        ];
    }

}
