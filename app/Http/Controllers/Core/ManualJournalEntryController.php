<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\JournalEntryFormRequest;
use App\Models\Activity;
use App\Models\Core\Category;
use App\Models\Core\JournalEntry;
use App\Services\Core\JournalEntry\JournalEntryService;
use App\Services\Reports\JournalReport\QueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ManualJournalEntryController extends Controller
{
    public function __construct(
        protected JournalEntryService $formService
    ) {}

    public function create(Request $request)
    {
        $this->authorize('create', JournalEntry::class);
        $organization = auser()->organization;

        return view('accounting.manual-journal-entries.create', [
            'breadcrumbs' => [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['link' => route('portal.journal-reports.manual'), 'name' => 'Manual Journal for '.$organization->name],
                ['name' => 'Manual Journal Entry'],
            ],
            'modelClass'  => null,
            'model'       => null,
            'action_url'  => route('portal.manual-journals.store', [
                'hasCustomer' => request()->get('hasCustomer', false),
                'hasVendor'   => request()->get('hasVendor', false),
            ]),
            'form_type'   => 'create',
            'cipher'      => null,
            'hasCustomer' => request()->get('hasCustomer', false),
            'hasVendor'   => request()->get('hasVendor', false),
        ]);
    }

    public function store(JournalEntryFormRequest $request)
    {
        $this->authorize('create', JournalEntry::class);

        try {
            $entry = $this->formService->store(array_merge($request->all(), [
                'hasCustomer' => request()->get('hasCustomer', false), // set based on UI/feature flags
                'hasVendor' => request()->get('hasVendor', false),
            ]));

            return redirect()
                ->route('portal.manual-journals.show', array_merge(['journal_entry' => $entry], request()->all()))
                ->withSuccess('Manual Journal Entry created successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->route('portal.journal-reports.manual')
                ->withDanger('Something went wrong: ' . $e->getMessage());
        }
    }

    public function edit(Request $request, JournalEntry $journalEntry, $type = 'manual-journal')
    {
        $organization = auser()->organization;

        if ($type == 'manual-journal') {
            $breakcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['link' => route('portal.journal-reports.manual', array_merge(request()->all())), 'name' => 'Manual Journal for '.$organization->name],
                ['name' => 'Edit Manual Journal Entry'],
            ];

            $action_url = route('portal.manual-journals.update', [
                'journal_entry' => $journalEntry,
                'hasCustomer' => $journalEntry->has_customer,
                'hasVendor'   => $journalEntry->has_vendor,
            ]);
        } elseif ($type == 'journal-entry-summary') {
            $breakcrumbs = [ 
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['name' => 'Accounting'],
                ['link' => route('portal.journal-entry-summaries.index'), 'name' => "Journal Entry Summary List"],
                ['link' => route('portal.journal-entry-summaries.show', array_filter([
                    'journal_entry' => encrypt($journalEntry->id),
                    'model' => $journalEntry->journable ? encrypt($journalEntry->journable_type) : null,
                    'id' => $journalEntry->journable ? encrypt($journalEntry->journable->code) : null,
                    'type' => 'journal-entry-summary',
                ])), 'name' => "Journal Entry #{$journalEntry->code}"],
                ['name' => "Edit Journal Entry"]
            ];

            $action_url = route('portal.manual-journals.update', [
                'journal_entry' => $journalEntry,
                'hasCustomer' => $journalEntry->has_customer,
                'hasVendor'   => $journalEntry->has_vendor,
                'type' => 'journal-entry-summary'
            ]);
        }

        return view('accounting.manual-journal-entries.create', [
            'breadcrumbs' => $breakcrumbs,
            'modelClass'  => null,
            'model'       => null,
            'action_url'  => $action_url,
            'form_type'   => 'edit',
            'cipher'      => null,
            'journalEntry' => $journalEntry,
            'hasCustomer' => $journalEntry->has_customer,
            'hasVendor'   => $journalEntry->has_vendor,
        ]);
    }

    public function update(JournalEntryFormRequest $request, JournalEntry $journalEntry, $type = 'manual-journal')
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        try {
            $this->formService->update($journalEntry, array_merge($request->all(), [
                'hasCustomer' => $journalEntry->has_customer,
                'hasVendor'   => $journalEntry->has_vendor,
            ]));


            if ($type == 'manual-journal') {
                return redirect()
                    ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
                    ->withSuccess('Manual Journal Entry updated successfully.');
            } elseif ($type == 'journal-entry-summary') {
                return redirect()
                    ->route('portal.journal-entry-summaries.show', [
                        'journal_entry' => encrypt($journalEntry->id),
                    ])
                    ->withSuccess("Successfully updated Journal Entry");
            }
            return redirect()
                ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
                ->withSuccess('Manual Journal Entry updated successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->route('portal.journal-reports.manual', array_merge(request()->all()))
                ->withDanger('Something went wrong: ' . $e->getMessage());
        }
    }

    public function show(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('view', $journalEntry, JournalEntry::class);

        $organization = auser()->organization;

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
            
        return view('accounting.manual-journal-entries.show', [
            'breadcrumbs' => [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['link' => route('portal.journal-reports.manual', array_merge(request()->all())), 'name' => 'Manual Journal for '.$organization->name],
                ['link' => route('portal.manual-journals.show', ['journal_entry' => $journalEntry]), 'name' => 'Journal Entry #'.$journalEntry->code],
            ],
            'organization' => $organization,
            'statuses' => $statuses,
            'model' => null,
            'modelClass' => null,
            'activities' => $activities,
            'journalEntry' => $journalEntry,
            'reviewers' => $reviewers,
            'hasCustomer' => $journalEntry->has_customer,
            'hasVendor'   => $journalEntry->has_vendor,
        ]);
    }

    public function destroy(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('delete', $journalEntry, JournalEntry::class);

        if ($journalEntry->latestStatus->name == 'Posted') {
            throw ValidationException::withMessages([
                'model' => "Journal Entry cannot be archived if posted."
            ]);
        }

        try {
            $journalEntry->delete();

            return redirect()
                ->route('portal.journal-reports.manual', array_merge( request()->all()))
                ->withSuccess('Manual Journal Entry deleted successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->route('portal.journal-reports.manual', array_merge( request()->all()))
                ->withDanger('Something went wrong: ' . $e->getMessage());
        }
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', JournalEntry::class);

        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::find($bulkids);

        $deleteCount = 0;
        $invalidStatusCount = 0;
        $user = auser();

        foreach ($journalEntries as $journalEntry) {

            // Check if document status is "Draft"
            if ($journalEntry->latestStatus->name === 'Posted') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            $journalEntry->delete();

            $deleteCount++;
        }

        $message = "Journal entries deleted: $deleteCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route('portal.journal-reports.manual', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Archives Manual Journal for '.$organization->name],
        ];

        $type = 'manual-journal';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================

        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);

            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();

            // pre-fill a default set range
            $request->merge([
                'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
            ]);
        }

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryService = new QueryService();
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            !empty($allCategoryIds) ? $allCategoryIds : null,
            true,
        );

        return view('accounting.manual-journal-entries.archives', [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
        ]);
    }

    public function restore(Request $request, $journalEntry)
    {
        $journalEntry = JournalEntry::withTrashed()->findOrFail($journalEntry);
        $this->authorize('restore', $journalEntry, JournalEntry::class);

        $journalEntry->restore();

        return redirect()
                ->route('portal.manual-journals.archives', array_merge( request()->all()))
                ->withSuccess('Manual Journal Entry restored successfully.');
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
            ->route('portal.manual-journals.archives', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function forReview(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->formService->forReviewing(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
            ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
            ->withSuccess('Journal Entry submitted for review successfully.');

    }

    public function forPosting(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->formService->forPosting(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
            ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
            ->withSuccess('Journal Entry submitted for posting successfully.');

    }

    public function batchForPosting(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);
        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::find($bulkids);

        $forPostingCount = 0;
        $invalidStatusCount = 0;
        $invalidReviewCount = 0;
        $user = auser();

        $request->merge([
            'submit_status' => 'For Posting'
        ]);

        foreach ($journalEntries as $journalEntry) {

            // Check if document status is "For Review"
            if ($journalEntry->latestStatus->name !== 'For Review') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            // Check if all reviewers have approved the document
            if (!$journalEntry->allReviewersApproved()) {
                $invalidReviewCount++;
                continue; // Skip this document
            }

            $this->formService->forPosting(
                array_merge($request->all(), []),
                $journalEntry
            );

            $forPostingCount++;
        }

        $message = "Journal entries posted: $forPostingCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if ($invalidReviewCount > 0) {
            $skippedDetails[] = "$invalidReviewCount (not all reviewers approved)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route('portal.journal-reports.manual', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function posting(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        $this->formService->posting(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
            ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
            ->withSuccess('Journal Entry posted successfully.');

    }

    public function batchPost(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);
        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::find($bulkids);

        $postedCount = 0;
        $invalidStatusCount = 0;
        $user = auser();

        $request->merge([
            'submit_status' => 'Posting'
        ]);

        foreach ($journalEntries as $journalEntry) {

            // Check if document status is "For Posting"
            if ($journalEntry->latestStatus->name !== 'For Posting') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            $this->formService->posting(
                array_merge($request->all(), []),
                $journalEntry
            );

            $postedCount++;
        }

        $message = "Journal entries posted: $postedCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route('portal.journal-reports.manual', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function revertStatus(Request $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->formService->revertStatus(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
            ->route('portal.manual-journals.show', array_merge(['journal_entry' => $journalEntry], request()->all()))
            ->withSuccess('Journal Entry status reverted successfully.');

    }

    public function batchUnpost(BulkActionsRequest $request)
    {
        $this->authorize('approve-any', JournalEntry::class);
        $bulkids = explode(',', $request->bulkids);
        $journalEntries = JournalEntry::find($bulkids);

        $unPostedCount = 0;
        $invalidStatusCount = 0;
        $user = auser();

        foreach ($journalEntries as $journalEntry) {

            // Check if document status is "Draft"
            if ($journalEntry->latestStatus->name === 'Draft' || $journalEntry->latestStatus->name === 'For Review') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            $this->formService->revertStatus(
                array_merge($request->all(), []),
                $journalEntry
            );

            $unPostedCount++;
        }

        $message = "Journal entries unposted: $unPostedCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route('portal.journal-reports.manual', array_merge(request()->all()))
            ->withInfo($message);
    }
}
