<?php

namespace App\Http\Controllers\Backoffice\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\InvoiceStoreRequest;
use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Support\AuditTrailChecklist;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SalesInvoiceController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'For Review' => 2,
        'For Approval' => 3,
        'Approved' => 4,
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
        return array_keys($this->statusOrder);
    }

    private function statusesUpTo(string $target): array
    {
        if (! isset($this->statusOrder[$target])) {
            return array_keys($this->statusOrder);
        }

        $maxOrder = $this->statusOrder[$target];
        $result = [];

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

    public function update(InvoiceStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Inflows\SalesInvoiceController;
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
            $userIds = $request->input("{$type}", []);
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
                    ? Assignee::where('id', $assigneeId)->where('assigneable_id', $invoice->id)->first()
                    : null;

                if (! $assignee) {
                    $assignee = Assignee::where('assigneable_type', Invoice::class)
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
                    $assignee = new Assignee;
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

        $historyIds = $request->input('history_id', []);
        $historyReviewers = $request->input('history_reviewer', []);
        $historyReviewed = $request->input('history_reviewed_on', []);
        $historyDecisions = $request->input('history_decision', []);
        $historyNotes = $request->input('history_description', []);

        $keptReviewIds = [];

        foreach ($historyReviewers as $i => $reviewerId) {
            if (empty($reviewerId)) {
                continue;
            }

            $reviewId = $historyIds[$i] ?? null;
            $review = $reviewId
                ? Review::where('id', $reviewId)->where('reviewable_id', $invoice->id)->first()
                : null;

            if (! $review) {
                $review = new Review;
                $review->organization_id = $organization->id;
                $review->creator_id = $reviewerId;
                $review->reviewer_id = $reviewerId;
                $review->decision = $historyDecisions[$i] ?? 'comment';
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

        $ids = $request->input('activity_id', []);
        $createdAts = $request->input('activity_created_at', []);
        $causerIds = $request->input('activity_causer_id', []);
        $descriptions = $request->input('activity_description', []);

        $keptIds = [];

        foreach ($descriptions as $i => $description) {
            $activityId = $ids[$i] ?? null;
            $createdAt = $createdAts[$i] ?? null;
            $causerId = $causerIds[$i] ?? null;

            if ($causerId !== null && ! in_array((int) $causerId, $orgUserIds, true)) {
                $causerId = null;
            }

            if ($activityId) {
                $activity = Activity::where('subject_type', Invoice::class)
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
                    $activity->causer_type = User::class;
                    $activity->causer_id = $causerId;
                }
                $activity->description = $description ?? $activity->description;
                if ($this->isApprovalActivity($activity->description)) {
                    $activity->properties = $this->withApprovalId(
                        $invoice,
                        $activity,
                        $causerId ?: $activity->causer_id ?: auser()->id
                    );
                }
                $activity->save();

                $keptIds[] = $activity->id;

                continue;
            }

            if (trim((string) $description) === '') {
                continue;
            }

            $activity = new Activity;
            $activity->subject_type = Invoice::class;
            $activity->subject_id = $invoice->id;
            $activity->causer_type = User::class;
            $activity->causer_id = $causerId ?: auser()->id;
            $activity->description = $description;
            $activity->created_at = $createdAt
                ? date('Y-m-d H:i:s', strtotime($createdAt))
                : now();
            if ($this->isApprovalActivity($description)) {
                $activity->properties = $this->withApprovalId(
                    $invoice,
                    $activity,
                    $causerId ?: auser()->id
                );
            }
            $activity->save();

            $keptIds[] = $activity->id;
        }

        Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id)
            ->whereNotIn('id', $keptIds)
            ->delete();

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Activity trail updated.');
    }

    private function isApprovalActivity(?string $description): bool
    {
        $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $description ?? '')));

        return (bool) preg_match('/\bapproved\b/', $normalized);
    }

    private function withApprovalId(Invoice $invoice, Activity $activity, ?int $actorId): Collection
    {
        $properties = $activity->properties instanceof Collection
            ? $activity->properties
            : collect($activity->properties ?? []);

        $creatorId = $actorId ?: auser()->id;
        $creator = User::find($creatorId);
        $position = $creator?->userPosition?->select('position')
            ->where('organization_id', $invoice->organization_id)
            ->first()?->position;

        $date = $activity->created_at ? Carbon::parse($activity->created_at) : now();
        $existingApprovalId = $properties->get('approval_id');

        if ($existingApprovalId) {
            $approvable = $invoice->approvers()
                ->where('type', 'approver')
                ->where('code', $existingApprovalId)
                ->first();

            if ($approvable) {
                $changed = false;

                if ((int) $approvable->creator_id !== (int) $creatorId) {
                    $approvable->creator_id = $creatorId;
                    $changed = true;
                }

                $existingDate = $approvable->date_approved ? Carbon::parse($approvable->date_approved) : null;

                if ($existingDate?->format('Y-m-d H:i:s') !== $date->format('Y-m-d H:i:s')) {
                    $approvable->date_approved = $date;
                    $changed = true;
                }

                if ($changed) {
                    $approvable->organization_id = $invoice->organization_id;
                    $approvable->position = $position;
                    $approvable->code = Approvable::generateCode($approvable);
                    $approvable->save();

                    return $properties->merge([
                        'organization_id' => $invoice->organization_id,
                        'approval_id' => $approvable->code,
                    ]);
                }

                return $properties;
            }
        }

        $approver = $invoice->approvers()->create([
            'organization_id' => $invoice->organization_id,
            'creator_id' => $creatorId,
            'date_approved' => $date,
            'position' => $position,
            'type' => 'approver',
        ]);

        return $properties->merge([
            'organization_id' => $invoice->organization_id,
            'approval_id' => $approver->code,
        ]);
    }

    public function setStatus(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $allowed = $this->allowedStatusesFor($invoice->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $status = new StatusFlag([
            'name' => $validated['status'],
            'remarks' => '',
            'creator_id' => auser()->id,
        ]);
        $invoice->statusFlags()->save($status);

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess("Status moved to {$validated['status']}.");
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

        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = TaxCode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/sales-invoices', 'name' => 'Sales Invoices'],
            ['name' => "Alter Sales Invoice for $organization->name"],
        ];

        $activities = Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id)
            ->get();

        $allowedStatuses = $this->allowedStatusesFor($invoice->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($invoice);

        return view('backoffice.sales-invoices.alter', compact(
            'breadcrumbs',
            'organization',
            'orders',
            'taxcodes',
            'projects',
            'invoice',
            'activities',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;

        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $ids = $request->input('signatory_id', []);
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
                $approvable = new Approvable;
                $approvable->organization_id = $organization->id;
            }

            $approvable->type = $types[$i] ?? $approvable->type;
            $approvable->creator_id = $userId;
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
