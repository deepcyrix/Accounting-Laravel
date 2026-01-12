<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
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

    public function edit(Request $request, JournalEntry $journalEntry)
    {
        $organization = auser()->organization;

        return view('accounting.manual-journal-entries.create', [
            'breadcrumbs' => [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['link' => route('portal.journal-reports.manual', array_merge(request()->all())), 'name' => 'Manual Journal for '.$organization->name],
                ['name' => 'Edit Manual Journal Entry'],
            ],
            'modelClass'  => null,
            'model'       => null,
            'action_url'  => route('portal.manual-journals.update', [
                'journal_entry' => $journalEntry,
                'hasCustomer' => $journalEntry->has_customer,
                'hasVendor'   => $journalEntry->has_vendor,
            ]),
            'form_type'   => 'edit',
            'cipher'      => null,
            'journalEntry' => $journalEntry,
            'hasCustomer' => $journalEntry->has_customer,
            'hasVendor'   => $journalEntry->has_vendor,
        ]);
    }

    public function update(JournalEntryFormRequest $request, JournalEntry $journalEntry)
    {
        $this->authorize('update', $journalEntry, JournalEntry::class);

        try {
            $this->formService->update($journalEntry, array_merge($request->all(), [
                'hasCustomer' => $journalEntry->has_customer,
                'hasVendor'   => $journalEntry->has_vendor,
            ]));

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
}
