<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\JournalEntrySummaryList\JournalEntrySummary;
use App\Exports\Reports\JournalEntrySummaryList\JournalEntrySummaryBreakdown;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\Core\Category;
use App\Models\Core\JournalEntry;
use App\Services\Core\JournalEntry\JournalEntryService;
use App\Services\Reports\JournalEntrySummaryList\QueryService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class JournalEntrySummaryListController extends Controller
{
    public function __construct(
        protected JournalEntryService $formService
    ) {}

    /**
     * Display the journal entry summary list
     */
    public function index(Request $request)
    {
        $organization = auser()->organization;

        $this->authorize('view-any', JournalEntry::class);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Accounting'],
            ['name' => 'Journal Entry Summary List'],
        ];

        // ==========================================================
        // Filter Request
        // ==========================================================

        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);
            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Year
            $start = now()->startOfYear();
            $end   = now()->endOfYear();

            $request->merge([
                'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
            ]);
        }

        $search = $request->get('search', '');
        $status = $request->get('status', 'all');
        $module = $request->get('module', '');

        $encryptedIds = $request->get('categories', []);
        $categories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();

        $allCategoryIds = $categories
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $categoryLabels = $categories->pluck('name', 'code')->toArray();

        // ==========================================================
        // Build Query
        // ==========================================================
        $queryService = new QueryService();
        $query = $queryService->getJournalEntries(
            $organization->id,
            $start,
            $end,
            $search,
            $module,
            !empty($allCategoryIds) ? $allCategoryIds : null
        );

        // ==========================================================
        // Count the Results for each status before filtering by status
        // ==========================================================
        $statusCounts = [
            'Draft' => (clone $query)->whereHas('latestStatus', function ($q) {
                $q->where('name', 'Draft');
            })->count(),
            'For Review' => (clone $query)->whereHas('latestStatus', function ($q) {
                $q->where('name', 'For Review');
            })->count(),
            'For Posting' => (clone $query)->whereHas('latestStatus', function ($q) {
                $q->where('name', 'For Posting');
            })->count(),
            'Posted' => (clone $query)->whereHas('latestStatus', function ($q) {
                $q->where('name', 'Posted');
            })->count(),
        ];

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

        // ==========================================================
        // Paginate Results
        // ==========================================================

        $journals = $query->paginate(50);

        return view('reports.accounting.journal-entry-summary.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'status_filter' => $status,
            'module_filter' => $module,
            'search_filter' => $search,
            'statusCounts' => $statusCounts,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function show(Request $request, $journal_entry, $modelClass = null, $cipher = null)
    {
        $journalEntry = JournalEntry::where('id', decrypt($journal_entry))
                        ->with(['journable'])
                        ->firstOrFail();
        $organization = auser()->organization;
        $document = $this->formService->resolveDocument(
            $organization->id,
            $modelClass,
            $cipher
        );

        $this->authorize('view', $journalEntry, JournalEntry::class);
        $journalEntry->mirrorSourceDocCategory();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Accounting'],
            ['link' => route('portal.journal-entry-summaries.index'), 'name' => "Journal Entry Summary List"],
            ['name' => "Journal Entry #{$journalEntry->code}"]
        ];

        $statuses = [
            'Draft' => 'Draft',
            'For Review' => 'For Review',
            'For Posting' => 'For Posting',
            'Posted' => 'Posted',
        ];

        $activities = Activity::where('subject_type', get_class($journalEntry))
                ->where('subject_id', $journalEntry->id)
                ->get();

        // Get the Reviewers of the journal entry
        $reviewers = $journalEntry->reviews;

        return view('reports.accounting.journal-entry-summary.show', [
            'breadcrumbs' => $breadcrumbs,
            'organization' => $organization,
            'statuses' => $statuses,
            'activities' => $activities,
            'journalEntry' => $journalEntry,
            'model' => $document,
            'modelClass' => $modelClass,
            'reviewers' => $reviewers,
            'hasCustomer' => $journalEntry->has_customer,
            'hasVendor'   => $journalEntry->has_vendor,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        // If journal entry has a linked document, redirect to journal-entry edit
        if ($journalEntry->journable) {
            return redirect()->route('portal.journal-entries.edit', [
                'journal_entry' => $journalEntry,
                'model' => encrypt(get_class($journalEntry->journable)),
                'id' => encrypt($journalEntry->journable->code),
                'type' => 'journal-entry-summary',
            ]);
        }

        // Otherwise, redirect to manual-journal edit
        return redirect()->route('portal.manual-journals.edit', [
            'journal_entry' => $journalEntry,
            'type' => 'journal-entry-summary',
        ]);
    }

    /**
     * Submit journal entry for review.
     */
    public function forReview(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->formService->forReviewing(
            array_merge($request->all(), []),
            $journalEntry
        );

        return redirect()
            ->route('portal.journal-entry-summaries.show',
                array_merge([
                        'journal_entry' => encrypt($journalEntry->id),
                        'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
                        'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null
                    ],
                    request()->all(),
                ))
            ->withSuccess('Journal Entry submitted for review successfully.');
    }

    /**
     * Submit journal entry for posting.
     */
    public function forPosting(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('review', $journalEntry, JournalEntry::class);

        $this->formService->forPosting(
            array_merge($request->all(), []),
            $journalEntry
        );

        return redirect()
            ->route('portal.journal-entry-summaries.show',
                array_merge([
                        'journal_entry' => encrypt($journalEntry->id),
                        'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
                        'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null
                    ],
                    request()->all(),
                ))
            ->withSuccess('Journal Entry submitted for posting successfully.');
    }

    public function batchForPosting(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);

        $result = $this->formService->batchForPosting($request->bulkids);

        $message = "Journal entries moved to posting: {$result['forPostingCount']}";
        if (!empty($result['skippedDetails'])) {
            $message .= ", skipped: " . implode(", ", $result['skippedDetails']);
        }

        return redirect()
            ->route('portal.journal-entry-summaries.index', array_merge(request()->all()))
            ->withInfo($message);
    }

    /**
     * Post the journal entry to ledger.
     */
    public function posting(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        $this->formService->posting(
            array_merge($request->all(), []),
            $journalEntry
        );

        return redirect()
            ->route('portal.journal-entry-summaries.show',
                array_merge([
                        'journal_entry' => encrypt($journalEntry->id),
                        'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
                        'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null
                    ],
                    request()->all(),
                ))
            ->withSuccess('Journal Entry posted successfully.');
    }

    public function batchPost(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);

        $result = $this->formService->batchPost($request->bulkids);

        $message = "Journal entries posted: {$result['postedCount']}";
        if (!empty($result['skippedDetails'])) {
            $message .= ", skipped: " . implode(", ", $result['skippedDetails']);
        }

        return redirect()
            ->route('portal.journal-entry-summaries.index', array_merge(request()->all()))
            ->withInfo($message);
    }

    /**
     * Revert journal entry status.
     */
    public function revertStatus(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        $this->formService->revertStatus(
            array_merge($request->all(), []),
            $journalEntry
        );

        return redirect()
            ->route('portal.journal-entry-summaries.show',
                array_merge([
                        'journal_entry' => encrypt($journalEntry->id),
                        'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
                        'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null
                    ],
                    request()->all(),
                ))
            ->withSuccess('Journal Entry status reverted successfully.');
    }

    public function batchUnpost(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);

        $result = $this->formService->batchUnpost($request->bulkids);

        $message = "Journal entries unposted: {$result['unPostedCount']}";
        if (!empty($result['skippedDetails'])) {
            $message .= ", skipped: " . implode(", ", $result['skippedDetails']);
        }

        return redirect()
            ->route('portal.journal-entry-summaries.index', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Accounting'],
            ['link' => route('portal.journal-entry-summaries.index'), 'name' => "Journal Entry Summary List"],
            ['name' => "Archives Journal Summary List for {$organization->name}"]
        ];

        // ==========================================================
        // Filter Request
        // ==========================================================

        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);
            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Year
            $start = now()->startOfYear();
            $end   = now()->endOfYear();

            $request->merge([
                'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
            ]);
        }

        $search = $request->get('search', '');
        $status = $request->get('status', 'all');
        $module = $request->get('module', '');

        $encryptedIds = $request->get('categories', []);
        $categories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();

        $allCategoryIds = $categories
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $categoryLabels = $categories->pluck('name', 'code')->toArray();

        // ==========================================================
        // Build Query
        // ==========================================================
        $queryService = new QueryService();
        $query = $queryService->getJournalEntries(
            $organization->id,
            $start,
            $end,
            $search,
            $module,
            !empty($allCategoryIds) ? $allCategoryIds : null,
            true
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

        // ==========================================================
        // Paginate Results
        // ==========================================================
        $journals = $query->paginate(50);

        return view('reports.accounting.journal-entry-summary.archive', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'status_filter' => $status,
            'module_filter' => $module,
            'search_filter' => $search,
            'categoryLabels' => $categoryLabels,
        ]));

    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', JournalEntry::class);

        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::find($bulkids);

        $deleteCount = 0;
        $postedCount = 0;
        $user = auser();

        foreach ($journalEntries as $journalEntry) {

            // Posted journal entries cannot be archived (soft-deleted); they must be unposted first.
            if ($journalEntry->latestStatus->name === 'Posted') {
                $postedCount++;
                continue; // Skip this document
            }

            $journalEntry->delete();

            $deleteCount++;
        }

        $message = "Journal entries archived: $deleteCount";
        $skippedDetails = [];
        if ($postedCount > 0) {
            $skippedDetails[] = "$postedCount (Posted entries cannot be archived — unpost them first)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route('portal.journal-entry-summaries.index', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', JournalEntry::class);

        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::withTrashed()->find($bulkids);

        $restoreCount = 0;
        foreach ($journalEntries as $journalEntry) {
            $journalEntry->restore();

            $restoreCount++;
        }

        $message = "Journal entries restored: $restoreCount";
        return redirect()
            ->route('portal.journal-entry-summaries.archives', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        // ==========================================================
        // Filter Request
        // ==========================================================

        $period_range = $request->get('period_range', '');
        $search = $request->get('search', '');
        $status = $request->get('status', 'all');
        $module = $request->get('module', '');

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        // ==========================================================
        // Option Request
        // ==========================================================
        $is_included = request()->get('include_coa_breakdowns', true);
        // request()->request->remove('include_coa_breakdowns');

        // Fixed Included
        if ($is_included) {
            $exportClass = new JournalEntrySummaryBreakdown(
                $organization->id,
                $period_range,
                $search,
                $status,
                $module,
                !empty($allCategoryIds) ? $allCategoryIds : null
            );
        }
        else {
            $exportClass = new JournalEntrySummary(
                $organization->id,
                $period_range,
                $search,
                $status,
                $module,
            );
        }


        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.journal-entry-summaries.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
