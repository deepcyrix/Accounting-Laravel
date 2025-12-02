<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\JournalEntryFormRequest;
use App\Models\Activity;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\StatusFlag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalEntryController extends Controller
{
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
    public function create(Request $request, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $this->authorize('create', JournalEntry::class);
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
            ['name' => 'Create Journal Entry']
        ];
        $action_url = route('portal.journal-entries.store', ['model' => encrypt($modelClass), 'id' => $cipher]);
        $form_type = 'create';

        $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
        $hasVendor =
            (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
            (method_exists($model, 'payee')  && $model->payee()->exists());

        return view('accounting.journal-entries.create', [
            'breadcrumbs' => $breadcrumbs,
            'modelClass' => $modelClass,
            'model' => $model,
            'action_url' => $action_url,
            'form_type' => $form_type,
            'cipher' => $cipher,
            'hasCustomer' => $hasCustomer,
            'hasVendor' => $hasVendor,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JournalEntryFormRequest $request, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('create', JournalEntry::class);

        DB::beginTransaction();
        try {
            $entry = new JournalEntry();
            if ($model->project) {
                $entry->project_id = $model->project->id;
            }
            $entry->organization_id = $organization->id;
            $entry->description = $request->description;
            $entry->journal_date = $request->journal_date;
            $entry->debit_amount = $request->total_debit;
            $entry->credit_amount = $request->total_credit;
            $entry->creator_id = auser()->id;

            // $entry->save();
            $model->journalEntries()->save($entry);
            $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
            $hasVendor =
                (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
                (method_exists($model, 'payee')  && $model->payee()->exists());

            foreach ($request->journal_lines as $item) {
                $line_entry = new JournalEntryLine();
                $line_entry->organization_id = $organization->id;
                $line_entry->journal_entry_id = $entry->id;
                $line_entry->chart_of_account_id = $item['account_id']; // change this
                if ($hasCustomer) {
                    $line_entry->customer_id = $item['relate_id'];
                }
                if ($hasVendor) {
                    $line_entry->vendor_id = $item['relate_id'];
                }
                $line_entry->debit = $item['debit'] ?? 0;
                $line_entry->credit = $item['credit'] ?? 0;
                $line_entry->save();
            }
            $this->setFlags($entry, $request, 'created');
            DB::commit();

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully created Journal Entry");
        } catch(\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $this->authorize('view', $journalEntry, JournalEntry::class);
        $journalEntry->mirrorSourceDocCategory();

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

        $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
        $hasVendor =
            (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
            (method_exists($model, 'payee')  && $model->payee()->exists());

        return view('accounting.journal-entries.show', [
            'breadcrumbs' => $breadcrumbs,
            'organization' => $organization,
            'statuses' => $statuses,
            'model' => $model,
            'modelClass' => $modelClass,
            'activities' => $activities,
            'journalEntry' => $journalEntry,
            'reviewers' => $reviewers,
            'hasCustomer' => $hasCustomer,
            'hasVendor' => $hasVendor,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $this->authorize('update', $journalEntry, JournalEntry::class);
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
            ['name' => 'Create Journal Entry']
        ];
        $action_url = route('portal.journal-entries.update', ['journal_entry' => $journalEntry,'model' => encrypt($modelClass), 'id' => $cipher]);
        $form_type = 'edit';

        $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
        $hasVendor =
            (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
            (method_exists($model, 'payee')  && $model->payee()->exists());

        return view('accounting.journal-entries.create', [
            'breadcrumbs' => $breadcrumbs,
            'modelClass' => $modelClass,
            'model' => $model,
            'action_url' => $action_url,
            'form_type' => $form_type,
            'cipher' => $cipher,
            'journalEntry' => $journalEntry,
            'hasCustomer' => $hasCustomer,
            'hasVendor' => $hasVendor,
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JournalEntryFormRequest $request, JournalEntry $journalEntry,  $model, $cipher)
    {

        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('update', $journalEntry, JournalEntry::class);
        DB::beginTransaction();
        try {
            $journalEntry->organization_id = $organization->id;
            if ($model->project) {
                $journalEntry->project_id = $model->project->id;
            }
            $journalEntry->description = $request->description;
            $journalEntry->journal_date = $request->journal_date;
            $journalEntry->debit_amount = $request->total_debit;
            $journalEntry->credit_amount = $request->total_credit;

            $journalEntry->save();

            $hasCustomer = method_exists($model, 'customer') && $model->customer()->exists();
            $hasVendor =
                (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
                (method_exists($model, 'payee')  && $model->payee()->exists());

            $count = $request->journal_lines ? count($request->journal_lines) : 0;

            if ($count > 0) {
                $existingIds = [];
                foreach ($request->journal_lines as $item) {
                    $customer_id = null;
                    $vendor_id = null;
                    if ($hasCustomer) {
                        $customer_id = $item['relate_id'];
                    }
                    if ($hasVendor) {
                        $vendor_id = $item['relate_id'];
                    }
                    $line_entry = JournalEntryLine::updateOrCreate(
                        ['id' => $item['particular_id'] ?? ''],
                        [
                            'organization_id' => $journalEntry->organization->id,
                            'journal_entry_id' => $journalEntry->id,
                            'chart_of_account_id' => $item['account_id'],
                            // 'remakrs' => $item['remarks'],
                            'customer_id' => $customer_id ?? null,
                            'vendor_id' => $vendor_id ?? null,
                            'debit' => $item['debit'] ?? 0,
                            'credit' => $item['credit'] ?? 0,
                        ]
                    );
                    $existingIds[] = $line_entry->id;
                }
                
                JournalEntryLine::where('journal_entry_id', $journalEntry->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
            }

            $this->setFlags($journalEntry, $request, 'updated');
            DB::commit();

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
            
        } catch(\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('portal.journal-entries.documentIndex', [
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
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

    public function forReview(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('update', $journalEntry, JournalEntry::class);

        $this->setFlags($journalEntry, $request, '');

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
    }

    public function forPosting(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('review', $journalEntry, JournalEntry::class);

        if (!$journalEntry->allReviewersApproved()) {
            throw ValidationException::withMessages(['error' => 'All Reviewers of this document must approved']);
        }

        $this->setFlags($journalEntry, $request, '');

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
    }

    public function posting(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        $this->setFlags($journalEntry, $request, '');
        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
    }

    public function revertStatus(Request $request, JournalEntry $journalEntry, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $this->authorize('approve', $journalEntry, JournalEntry::class);

        while ($journalEntry->latestStatus && $journalEntry->latestStatus->name !== 'For Review') {
            $journalEntry->latestStatus->delete();

            // Refresh the relation to get the next latest
            $journalEntry->unsetRelation('latestStatus');
            $journalEntry->load('latestStatus');
        }
        tracelog($journalEntry, "Journal Entry has been unposted");

        return redirect()
                ->route('portal.journal-entries.show', [
                    'journal_entry' => $journalEntry,
                    'model' => encrypt($modelClass),
                    'id' => $cipher
                ])
                ->withSuccess("Successfully updated Journal Entry");
    }

    protected function setFlags($module, $request, $action = "")
    {
        switch ($request->submit_status) {
            case "draft":
                if(!$module->statusFlags->contains(fn($status) => $status->name === 'Draft')){
                    $status = new StatusFlag([
                        'name' => 'Draft',
                        'remarks' => "Journal Entry draft {$action}",
                    ]);
                    $module->statusFlags()->save($status);
                }
                tracelog($module, "draft $action");
                break;
            case 'For Review':
                $status = new StatusFlag([
                    'name' => 'For Review',
                    'remarks' => "Journal Entry for review {$action}",
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry set as for review $action");
                break;
            case 'For Posting':
                $status = new StatusFlag([
                    'name' => 'For Posting',
                    'remarks' => "Journal Entry for posting {$action}",
                    'creator_id' => auser()->id,
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry set as for posting $action");
                break;
            case 'Posting':
                $status = new StatusFlag([
                    'name' => 'Posted',
                    'remarks' => "Journal Entry for review {$action}",
                    'creator_id' => auser()->id,
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry posted $action");
                break;
            default:
                throw ValidationException::withMessages(['submit_status' => 'Invalid Status']);
        }
    }
}
