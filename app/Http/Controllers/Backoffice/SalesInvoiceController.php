<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Approvable;
use App\Models\Inflows\Invoice;
use Illuminate\Http\Request;

class SalesInvoiceController extends Controller
{
    private array $statusOrder = [
        'Draft'          => 1,
        'For Review'     => 2,
        'For Approval'   => 3,
        'Approved'       => 4,
        'Sent to client' => 5,
    ];

    private array $signatoryTypes = [
        'preparer' => 'Prepared By',
        'reviewer' => 'Reviewed By',
        'approver' => 'Approved By',
        'receiver' => 'Received By',
    ];

    private function allowedStatusesFor(?string $current): array
    {
        if (!$current || !isset($this->statusOrder[$current])) {
            return array_keys($this->statusOrder);
        }

        $curOrder = $this->statusOrder[$current];
        $allowed  = [];

        foreach ($this->statusOrder as $name => $order) {
            if ($order <= $curOrder) {
                $allowed[] = $name;
            }
        }

        return $allowed;
    }

    private function statusesUpTo(string $target): array
    {
        if (!isset($this->statusOrder[$target])) {
            return array_keys($this->statusOrder);
        }

        $maxOrder = $this->statusOrder[$target];
        $result   = [];

        foreach ($this->statusOrder as $name => $order) {
            if ($order <= $maxOrder) {
                $result[] = $name;
            }
        }

        return $result;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $visibleStatuses = $this->statusesUpTo('Sent to client');

        $invoices = Invoice::organizationWide()
            ->with(['moneyable.currency', 'customer', 'statusFlags', 'creator'])
            ->categoryWide(moduleCategory('sales-invoices'))
            ->search($search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $invoices->setCollection(
            $invoices->getCollection()->filter(function ($invoice) use ($visibleStatuses) {
                $current = $invoice->currentStatus()?->name;
                return $current && in_array($current, $visibleStatuses, true);
            })
        );

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Sales Invoices for $organization->name"],
        ];

        return view('backoffice.sales-invoices.index', compact('invoices', 'breadcrumbs'));
    }

    public function update(\App\Http\Requests\Invoices\InvoiceStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Inflows\SalesInvoiceController();
        $portal->update($request, $cipher);

        return redirect()->route('portal.backoffice.sales-invoices.index');
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $reviewerUserIds = array_filter($request->input('reviewer', []));
        $approverUserIds = array_filter($request->input('approver', []));

        if ($conflicts = array_intersect($reviewerUserIds, $approverUserIds)) {
            $names = $invoice->organization->users
                ->whereIn('id', $conflicts)
                ->pluck('full_name')
                ->implode(', ');

            return redirect()
                ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
                ->withError("The same user cannot be assigned as both Reviewer and Approver: {$names}.");
        }

        foreach (['reviewer', 'approver'] as $type) {
            $userIds   = $request->input("{$type}", []);
            $notifieds = $request->input("{$type}_notified_on", []);
            $assigneeIds = $request->input("{$type}_assignee_id", []);

            $keptAssigneeIds = [];

            foreach ($userIds as $i => $userId) {
                if (empty($userId)) {
                    continue;
                }

                $notifiedOn = $notifieds[$i] ?? null;
                $assigneeId = $assigneeIds[$i] ?? null;

                $assignee = $assigneeId
                    ? \App\Models\Core\Assignee::where('id', $assigneeId)->where('assigneable_id', $invoice->id)->first()
                    : null;

                if (! $assignee) {
                    $assignee = \App\Models\Core\Assignee::where('assigneable_type', Invoice::class)
                        ->where('assigneable_id', $invoice->id)
                        ->where('assignee_id', $userId)
                        ->where('type', $type)
                        ->first();
                }

                if ($assignee) {
                    $assignee->assignee_id = $userId;
                    $assignee->assigned_date = $notifiedOn ? date('Y-m-d H:i:s', strtotime($notifiedOn)) : $assignee->assigned_date;
                    $assignee->save();
                } else {
                    $assignee = new \App\Models\Core\Assignee();
                    $assignee->organization_id = $invoice->organization_id ?? $organization->id;
                    $assignee->assignee_id = $userId;
                    $assignee->creator_id = auser()->id;
                    $assignee->assigned_date = $notifiedOn ? date('Y-m-d H:i:s', strtotime($notifiedOn)) : now();
                    $assignee->type = $type;
                    $invoice->assignees()->save($assignee);
                }

                $keptAssigneeIds[] = $assignee->id;
            }

            $invoice->assignees()
                ->where('type', $type)
                ->whereNotIn('id', $keptAssigneeIds)
                ->get()
                ->each(function ($assignee) {
                    if (! $assignee->latestReview) {
                        $assignee->delete();
                    }
                });
        }

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $historyIds       = $request->input('history_id', []);
        $historyReviewers = $request->input('history_reviewer', []);
        $historyReviewed  = $request->input('history_reviewed_on', []);
        $historyDecisions = $request->input('history_decision', []);
        $historyNotes     = $request->input('history_description', []);

        $keptReviewIds = [];

        foreach ($historyReviewers as $i => $reviewerId) {
            if (empty($reviewerId)) {
                continue;
            }

            $reviewId = $historyIds[$i] ?? null;
            $review = $reviewId
                ? \App\Models\Core\Review::where('id', $reviewId)->where('reviewable_id', $invoice->id)->first()
                : null;

            if (! $review) {
                $review = new \App\Models\Core\Review();
                $review->organization_id = $organization->id;
                $review->creator_id = $reviewerId;
                $review->reviewer_id = $reviewerId;
                $review->decision = $historyDecisions[$i] ?? 'pending';
                $invoice->reviews()->save($review);
            }

            $review->reviewer_id = $reviewerId;
            $review->decision = $historyDecisions[$i] ?? $review->decision;
            $review->description = $historyNotes[$i] ?? null;
            $review->reviewed_at = ! empty($historyReviewed[$i]) ? date('Y-m-d H:i:s', strtotime($historyReviewed[$i])) : $review->reviewed_at;
            $review->save();

            $keptReviewIds[] = $review->id;
        }

        $invoice->reviews()->whereNotIn('id', $keptReviewIds)->delete();

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $orgUserIds = $invoice->organization->users->pluck('id')->map(fn ($id) => (int) $id)->all();

        $ids          = $request->input('activity_id', []);
        $createdAts   = $request->input('activity_created_at', []);
        $causerIds    = $request->input('activity_causer_id', []);
        $descriptions = $request->input('activity_description', []);

        $keptIds = [];

        foreach ($descriptions as $i => $description) {
            $activityId = $ids[$i] ?? null;
            $createdAt  = $createdAts[$i] ?? null;
            $causerId   = $causerIds[$i] ?? null;

            if ($causerId !== null && ! in_array((int) $causerId, $orgUserIds, true)) {
                $causerId = null;
            }

            if ($activityId) {
                $activity = \App\Models\Activity::where('subject_type', Invoice::class)
                    ->where('subject_id', $invoice->id)
                    ->where('id', $activityId)
                    ->first();

                if (! $activity) {
                    continue;
                }

                if ($createdAt) {
                    $activity->created_at = date('Y-m-d H:i:s', strtotime($createdAt));
                }
                if ($causerId) {
                    $activity->causer_type = \App\Models\User::class;
                    $activity->causer_id   = $causerId;
                }
                $activity->description = $description ?? $activity->description;
                $activity->save();

                $keptIds[] = $activity->id;
                continue;
            }

            if (trim((string) $description) === '') {
                continue;
            }

            $activity = new \App\Models\Activity();
            $activity->subject_type = Invoice::class;
            $activity->subject_id   = $invoice->id;
            $activity->causer_type  = \App\Models\User::class;
            $activity->causer_id    = $causerId ?: auser()->id;
            $activity->description  = $description;
            $activity->created_at   = $createdAt
                ? date('Y-m-d H:i:s', strtotime($createdAt))
                : now();
            $activity->save();

            $keptIds[] = $activity->id;
        }

        \App\Models\Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id)
            ->whereNotIn('id', $keptIds)
            ->delete();

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Activity trail updated.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $allowed = $this->allowedStatusesFor($invoice->currentStatus()?->name);

        $validated = $request->validate([
            'status'  => 'required|string|in:' . implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $status = new \App\Models\StatusFlag([
            'name'       => $validated['status'],
            'remarks' => '',
            'creator_id' => auser()->id,
        ]);
        $invoice->statusFlags()->save($status);

        $this->syncTrails($invoice, $validated['status']);

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    private function syncTrails(Invoice $invoice, string $target): void
    {
        $activityQuery = \App\Models\Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id);

        if ($target !== 'Sent to client') {
            (clone $activityQuery)->where('description', 'sent to client for review')->delete();
        }

        if (in_array($target, ['Draft', 'For Review', 'For Approval'])) {
            (clone $activityQuery)->where('description', 'marked approved')->delete();
            $invoice->approvers()->where('type', 'approver')->delete();
            $invoice->assignees()->where('type', 'approver')->delete();
            $invoice->signatories()
                ->whereRaw("LOWER(title) LIKE ?", ['%approved by%'])
                ->delete();
            $invoice->reviews()->where('decision', 'approved')->delete();
        }

        if (in_array($target, ['Draft', 'For Review'])) {
            (clone $activityQuery)->where('description', 'marked reviewed')->delete();
            $invoice->reviews()->delete();
            $invoice->approvers()->where('type', 'reviewer')->delete();
            $invoice->assignees()->where('type', 'reviewer')->delete();
            $invoice->signatories()
                ->whereRaw("LOWER(title) LIKE ?", ['%reviewed by%'])
                ->delete();
        }

        if ($target === 'Draft') {
            (clone $activityQuery)
                ->whereIn('description', ['updated for review', 'updated for approval'])
                ->delete();
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::with([
            'invoiceItems.itemBreakdowns',
            'invoiceItems.discountItems',
        ])
            ->where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $projects = \App\Models\Project::organizationWide()->get();
        $orders   = \App\Models\Inflows\SalesOrder::organizationWide()->get();
        $taxcodes = \App\Models\TaxCode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/sales-invoices', 'name' => 'Sales Invoices'],
            ['name' => "Alter Sales Invoice for $organization->name"],
        ];

        $activities = \App\Models\Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id)
            ->get();

        $allowedStatuses = $this->allowedStatusesFor($invoice->currentStatus()?->name);

        return view('backoffice.sales-invoices.alter', compact(
            'breadcrumbs',
            'organization',
            'orders',
            'taxcodes',
            'projects',
            'invoice',
            'activities',
            'allowedStatuses'
        ));
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;

        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $ids   = $request->input('signatory_id', []);
        $types = $request->input('signatory_type', []);
        $users = $request->input('signatory_user_id', []);
        $dates = $request->input('signatory_date_approved', []);

        $keptIds = [];

        foreach ($users as $i => $userId) {
            if (empty($userId)) {
                continue;
            }

            $signatoryId = $ids[$i] ?? null;

            $approvable = $signatoryId
                ? $invoice->approvers()->where('id', $signatoryId)->first()
                : null;

            if (! $approvable) {
                $approvable = new Approvable();
                $approvable->organization_id = $organization->id;
            }

            $approvable->type          = $types[$i] ?? $approvable->type;
            $approvable->creator_id    = $userId;
            $approvable->date_approved = ! empty($dates[$i])
                ? date('Y-m-d H:i:s', strtotime($dates[$i]))
                : ($approvable->date_approved ?? now());

            $invoice->approvers()->save($approvable);

            $keptIds[] = $approvable->id;
        }

        $invoice->approvers()->whereNotIn('id', $keptIds)->delete();

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Signatories saved.');
    }
}
