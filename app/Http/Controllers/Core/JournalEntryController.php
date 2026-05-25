<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\JournalEntryFormRequest;
use App\Models\Activity;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\StatusFlag;
use App\Services\Core\JournalEntry\JournalEntryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalEntryController extends Controller
{

    public function __construct(
        protected JournalEntryService $formService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
    }

    public function documentIndex(Request $request, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $this->authorize('view-any', JournalEntry::class);
        // $breadcrumbs = array_merge($request->breadcrumbs, [
        //     ['name' => 'Journal Entry'],
        // ]);
        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => "Module document does not exists."
            ]);
        }

        $model = $modelClass::where('organization_id', $organization->id)
            ->where('code', $decipher)
            ->firstOrFail();

        $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
        $hasVendor   = method_exists($model, 'payee')    && $model->payee()->exists();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Accounting'],
            ['name' => "#{$model->code} Journal Entries"],
        ];        

        $journalEntries = JournalEntry::where('organization_id', $organization->id)
            ->where('journable_type', $modelClass)
            ->where('journable_id', $model->id)
            ->get();

        return view('accounting.journal-entries.document-index', [
            'breadcrumbs' => $breadcrumbs,
            'model' => $model,
            'journalEntries' => $journalEntries,
            'modelClass' => $modelClass,
            'hasCustomer' => $hasCustomer,
            'hasVendor' => $hasVendor,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, $modelClass, $cipher)
    {
        $organization = auser()->organization;
        // $modelClass = decrypt($model);
        $this->authorize('create', JournalEntry::class);

        $document = $this->formService->resolveDocument(
            $organization->id,
            $modelClass,
            $cipher
        );

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Accounting'],
            ['link' => route('portal.journal-entries.documentIndex', ['model' => $modelClass, 'id' => encrypt($document->code)]), 'name' => "{$document->code} Journal Entries"],
            ['name' => 'Create Journal Entry']
        ];
        $action_url = route('portal.journal-entries.store', ['model' => $modelClass, 'id' => $cipher]);
        $form_type = 'create';

        $counterparties = $this->formService->resolveCounterparties($document);

        return view('accounting.journal-entries.create', [
            'breadcrumbs' => $breadcrumbs,
            'modelClass' => $modelClass,
            'model' => $document,
            'action_url' => $action_url,
            'form_type' => $form_type,
            'cipher' => $cipher,
            ...$counterparties,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JournalEntryFormRequest $request, $modelClass, $cipher)
    {
        $this->authorize('create', JournalEntry::class);

        $document = $this->formService->resolveDocument(
            auser()->organization->id,
            $modelClass,
            $cipher
        );

        DB::beginTransaction();

        try {
            $entry = $this->formService->store(array_merge($request->all(), [
                'hasCustomer' => method_exists($document, 'customer') && $document->customer()->exists(),
                'hasVendor' => (method_exists($document, 'vendor') && $document->vendor()->exists()) 
                    || (method_exists($document, 'payee') && $document->payee()->exists()),
            ]), $document);

            DB::commit();

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => $modelClass,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully created Journal Entry");

        } catch(\Exception $e) {

            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Creating Journal Entry {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => $modelClass,
                    'id' => $cipher
                ])
                ->withDanger('Something went wrong while creating the Journal Entry. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, JournalEntry $journalEntry, $modelClass, $cipher)
    {
        $organization = auser()->organization;
        $this->authorize('view', $journalEntry, JournalEntry::class);
        $journalEntry->mirrorSourceDocCategory();

        $document = $this->formService->resolveDocument(
            $organization->id,
            $modelClass,
            $cipher
        );

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Accounting'],
            ['link' => route('portal.journal-entries.documentIndex', ['model' => $modelClass, 'id' => encrypt($document->code)]), 'name' => "{$document->code} Journal Entries"],
            ['name' => "Journal Entry #{$journalEntry->code}"]
        ];

        $statuses = [
            'Draft' => 'Draft',
            'For Review' => 'For Review',
            'For Posting' => 'For Posting',
            'Posted' => 'Posted',
        ];


        $activities = Activity::where('subject_type', get_class($journalEntry))
                ->where('event', null)
                ->where('subject_id', $journalEntry->id)
                ->get();
                
        // Get the Reviewers of the journal entry
        $reviewers = $journalEntry->reviews;

        $counterparties = $this->formService->resolveCounterparties($document);

        return view('accounting.journal-entries.show', [
            'breadcrumbs' => $breadcrumbs,
            'organization' => $organization,
            'statuses' => $statuses,
            'model' => $document,
            'modelClass' => $modelClass,
            'activities' => $activities,
            'journalEntry' => $journalEntry,
            'reviewers' => $reviewers,
            ...$counterparties,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalEntry $journalEntry, $modelClass, $cipher, $type = 'journal-entry')
    {
        $organization = auser()->organization;
        // $modelClass = decrypt($model);
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $document = $this->formService->resolveDocument(
            $organization->id,
            $modelClass,
            $cipher
        );

        if ($type == 'journal-entry') {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Accounting'],
                ['link' => route('portal.journal-entries.documentIndex', ['model' => $modelClass, 'id' => encrypt($document->code)]), 'name' => "{$document->code} Journal Entries"],
                ['name' => 'Edit Journal Entry']
            ];

        } else if ($type == 'journal-entry-summary') {
            $breadcrumbs = [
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
        }        

        $action_url = route('portal.journal-entries.update', ['journal_entry' => $journalEntry,'model' => $modelClass, 'id' => $cipher, 'type' => $type]);
        $form_type = 'edit';

        $counterparties = $this->formService->resolveCounterparties($document);

        return view('accounting.journal-entries.create', [
            'breadcrumbs' => $breadcrumbs,
            'modelClass' => $modelClass,
            'model' => $document,
            'action_url' => $action_url,
            'form_type' => $form_type,
            'cipher' => $cipher,
            'journalEntry' => $journalEntry,
            ...$counterparties,
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JournalEntryFormRequest $request, JournalEntry $journalEntry,  $modelClass, $cipher, $type = 'journal-entry')
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $document = $this->formService->resolveDocument(
            auser()->organization->id,
            $modelClass,
            $cipher
        );
        

        try {
            $this->formService->update(
                $journalEntry,
                array_merge($request->all(), [
                    'hasCustomer' => method_exists($document, 'customer') && $document->customer()->exists(),
                    'hasVendor'   =>
                        (method_exists($document, 'vendor') && $document->vendor()->exists()) ||
                        (method_exists($document, 'payee') && $document->payee()->exists()),
                ]),
                $document
            );

            if ($type == 'journal-entry') {
                return redirect()
                    ->route('portal.journal-entries.documentIndex', [
                        'model' => $modelClass,
                        'id' => $cipher
                    ])
                    ->withSuccess("Successfully updated Journal Entry");
            } elseif ($type == 'journal-entry-summary') {
                return redirect()
                    ->route('portal.journal-entry-summaries.show', [
                        'journal_entry' => encrypt($journalEntry->id),
                        'model' => $modelClass,
                        'id' => $cipher
                    ])
                    ->withSuccess("Successfully updated Journal Entry");
            }
            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => $modelClass,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
            
        } catch(\Exception $e) {

            \Illuminate\Support\Facades\Log::error(
                "Error Updating Journal Entry {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            report($e);

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => $modelClass,
                    'id' => $cipher
                ])
                ->withDanger('Something went wrong while updating the Journal Entry. Please try again.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('delete', $journalEntry, JournalEntry::class);

        if ($journalEntry->latestStatus->name == 'Posted') {
            throw ValidationException::withMessages([
                'model' => "Journal Entry cannot be archived if posted."
            ]);
        }

        $journalEntry->delete();

        return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully deleted Journal Entry");
    }

    public function batchDelete(BulkActionsRequest $request, $model, $cipher)
    {
        $this->authorize('delete-any', JournalEntry::class);

        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);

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
            ->route('portal.journal-entries.documentIndex', [
                'model' => encrypt($modelClass),
                'id' => $cipher
            ])
            ->withInfo($message);
    }

    public function archives(Request $request, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $this->authorize('delete-any', JournalEntry::class);
        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => "Module document does not exists."
            ]);
        }

        $model = $modelClass::where('organization_id', $organization->id)
            ->where('code', $decipher)
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Accounting'],
            ['link' => route('portal.journal-entries.documentIndex', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]), 'name' => "{$model->code} Journal Entries"],
            ['name' => 'Archives Journal Entry']
        ];

        $journalEntries = JournalEntry::where('organization_id', $organization->id)
            ->onlyTrashed()
            ->where('journable_type', $modelClass)
            ->where('journable_id', $model->id)
            ->get();


        return view('accounting.journal-entries.archives', [
            'breadcrumbs' => $breadcrumbs,
            'modelClass' => $modelClass,
            'model' => $model,
            'journalEntries' => $journalEntries
        ]);
    }

    public function restore(Request $request, $journalEntry, $model, $cipher)
    {
        $journalEntry = JournalEntry::withTrashed()->findOrFail($journalEntry);
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->withTrashed()
            ->firstOrFail();
        $this->authorize('restore', $journalEntry, JournalEntry::class);

        $journalEntry->restore();

        return redirect()
                ->route('portal.journal-entries.archives', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully restored Journal Entry");
    }

    public function batchRestore(BulkActionsRequest $request, $model, $cipher)
    {
        $this->authorize('restore-any', JournalEntry::class);

        $bulkids = explode(',', $request->bulkids);
        $modelClass = decrypt($model);
        $journalEntries = JournalEntry::withTrashed()->find($bulkids);

        $restoreCount = 0;
        foreach ($journalEntries as $journalEntry) {
            $journalEntry->restore();

            $restoreCount++;
        }

        $message = "Journal entries restored: $restoreCount";
        return redirect()
            ->route('portal.journal-entries.archives', array_merge(request()->all(), [
                'model' => encrypt($modelClass),
                'id' => $cipher
            ]))
            ->withInfo($message);
    }

    public function forReview(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $modelClass = decrypt($model);
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->formService->forReviewing(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => $model,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
    }

    public function forPosting(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $this->authorize('review', $journalEntry, JournalEntry::class);

        
        $this->formService->forPosting(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => $model,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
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
            ->route('portal.journal-entries.documentIndex', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function posting(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        $this->formService->posting(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );
        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => $model,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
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
            ->route('portal.journal-entries.documentIndex', array_merge(request()->all()))
            ->withInfo($message);
    }

    public function revertStatus(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {

        $this->authorize('approve', $journalEntry, JournalEntry::class);
        $this->formService->revertStatus(
            array_merge($request->all(), [
                //
            ]), 
            $journalEntry
        );

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => $model,
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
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
            ->route('portal.journal-entries.documentIndex', array_merge(request()->all()))
            ->withInfo($message);
    }
}
