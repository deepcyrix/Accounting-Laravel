<?php

namespace App\Http\Controllers\Backoffice\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest\PrfStoreRequest;
use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Support\AuditTrailChecklist;
use Illuminate\Http\Request;

class PaymentRequestController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'For Review' => 2,
        'For Approval' => 3,
        'Approved' => 4,
        'Closed' => 5,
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

        $visibleStatuses = $this->statusesUpTo('Closed');

        $paymentRequests = PaymentRequest::organizationWide()
            ->with(['moneyable.currency', 'payee', 'statusFlags', 'creator', 'project'])
            ->search($search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $paymentRequests->setCollection(
            $paymentRequests->getCollection()->filter(function ($pr) use ($visibleStatuses) {
                $current = $pr->currentStatus()?->name;

                return $current && in_array($current, $visibleStatuses, true);
            })
        );

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Payment Requests for $organization->name"],
        ];

        return view('backoffice.payment-requests.index', compact('paymentRequests', 'breadcrumbs'));
    }

    public function update(PrfStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Outflows\PaymentRequestController;
        $portal->update($request, $cipher, false);

        return redirect()->route('portal.backoffice.payment-requests.index');
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $reviewerUserIds = array_filter($request->input('reviewer', []));
        $approverUserIds = array_filter($request->input('approver', []));

        if ($conflicts = array_intersect($reviewerUserIds, $approverUserIds)) {
            $names = $pr->organization->users
                ->whereIn('id', $conflicts)
                ->pluck('full_name')
                ->implode(', ');

            return redirect()
                ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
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
                    ? Assignee::where('id', $assigneeId)->where('assigneable_id', $pr->id)->first()
                    : null;

                if (! $assignee) {
                    $assignee = Assignee::where('assigneable_type', PaymentRequest::class)
                        ->where('assigneable_id', $pr->id)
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
                    $assignee->organization_id = $pr->organization_id ?? $organization->id;
                    $assignee->assignee_id = $userId;
                    $assignee->creator_id = auser()->id;
                    $assignee->assigned_date = $notifiedOn ? date('Y-m-d H:i:s', strtotime($notifiedOn)) : now();
                    $assignee->type = $type;
                    $pr->assignees()->save($assignee);
                }

                $keptAssigneeIds[] = $assignee->id;
            }

            $pr->assignees()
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
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::where('organization_id', $organization->id)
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
                ? Review::where('id', $reviewId)->where('reviewable_id', $pr->id)->first()
                : null;

            if (! $review) {
                $review = new Review;
                $review->organization_id = $organization->id;
                $review->creator_id = $reviewerId;
                $review->reviewer_id = $reviewerId;
                $review->decision = $historyDecisions[$i] ?? 'comment';
                $pr->reviews()->save($review);
            }

            $review->reviewer_id = $reviewerId;
            $review->decision = $historyDecisions[$i] ?? $review->decision;
            $review->description = $historyNotes[$i] ?? null;
            $review->reviewed_at = ! empty($historyReviewed[$i]) ? date('Y-m-d H:i:s', strtotime($historyReviewed[$i])) : $review->reviewed_at;
            $review->save();

            $keptReviewIds[] = $review->id;
        }

        $pr->reviews()->whereNotIn('id', $keptReviewIds)->delete();

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $orgUserIds = $pr->organization->users->pluck('id')->map(fn ($id) => (int) $id)->all();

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
                $activity = Activity::where('subject_type', PaymentRequest::class)
                    ->where('subject_id', $pr->id)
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
                        $pr,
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
            $activity->subject_type = PaymentRequest::class;
            $activity->subject_id = $pr->id;
            $activity->causer_type = User::class;
            $activity->causer_id = $causerId ?: auser()->id;
            $activity->description = $description;
            $activity->created_at = $createdAt
                ? date('Y-m-d H:i:s', strtotime($createdAt))
                : now();
            if ($this->isApprovalActivity($description)) {
                $activity->properties = $this->withApprovalId(
                    $pr,
                    $activity,
                    $causerId ?: auser()->id
                );
            }
            $activity->save();

            $keptIds[] = $activity->id;
        }

        Activity::where('subject_type', PaymentRequest::class)
            ->where('subject_id', $pr->id)
            ->whereNotIn('id', $keptIds)
            ->delete();

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Activity trail updated.');
    }

    private function isApprovalActivity(?string $description): bool
    {
        $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $description ?? '')));

        return (bool) preg_match('/\bapproved\b/', $normalized);
    }

    private function withApprovalId(PaymentRequest $pr, Activity $activity, ?int $actorId): \Illuminate\Support\Collection
    {
        $properties = $activity->properties instanceof \Illuminate\Support\Collection
            ? $activity->properties
            : collect($activity->properties ?? []);

        $creatorId = $actorId ?: auser()->id;
        $creator = User::find($creatorId);
        $position = $creator?->userPosition?->select('position')
            ->where('organization_id', $pr->organization_id)
            ->first()?->position;

        $date = $activity->created_at ? \Carbon\Carbon::parse($activity->created_at) : now();
        $existingApprovalId = $properties->get('approval_id');

        if ($existingApprovalId) {
            $approver = $pr->approvers()
                ->where('type', 'approver')
                ->where('code', $existingApprovalId)
                ->first();

            if ($approver) {
                $changed = false;

                if ((int) $approver->creator_id !== (int) $creatorId) {
                    $approver->creator_id = $creatorId;
                    $changed = true;
                }

                $existingDate = $approver->date_approved ? \Carbon\Carbon::parse($approver->date_approved) : null;

                if ($existingDate?->format('Y-m-d H:i:s') !== $date->format('Y-m-d H:i:s')) {
                    $approver->date_approved = $date;
                    $changed = true;
                }

                if ($changed) {
                    $approver->organization_id = $pr->organization_id;
                    $approver->position = $position;
                    $approver->code = Approvable::generateCode($approver);
                    $approver->save();

                    return $properties->merge([
                        'organization_id' => $pr->organization_id,
                        'approval_id' => $approver->code,
                    ]);
                }

                return $properties;
            }
        }

        $approver = $pr->approvers()->create([
            'organization_id' => $pr->organization_id,
            'creator_id' => $creatorId,
            'date_approved' => $date,
            'position' => $position,
            'type' => 'approver',
        ]);

        return $properties->merge([
            'organization_id' => $pr->organization_id,
            'approval_id' => $approver->code,
        ]);
    }

    public function setStatus(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $allowed = $this->allowedStatusesFor($pr->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $status = new StatusFlag([
            'name' => $validated['status'],
            'remarks' => '',
            'creator_id' => auser()->id,
        ]);
        $pr->statusFlags()->save($status);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $pr = PaymentRequest::with(['paymentRequestItems', 'paymentBreakdown'])
            ->where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'uploaded');
            })
            ->get();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/payment-requests', 'name' => 'Payment Requests'],
            ['name' => "Alter Payment Request for $organization->name"],
        ];

        $activities = Activity::where('subject_type', PaymentRequest::class)
            ->where('subject_id', $pr->id)
            ->get();

        $allowedStatuses = $this->allowedStatusesFor($pr->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($pr);

        return view('backoffice.payment-requests.alter', compact(
            'breadcrumbs',
            'organization',
            'pr',
            'taxCodes',
            'cashAdvances',
            'projectCashAdvances',
            'activities',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;

        $pr = PaymentRequest::where('organization_id', $organization->id)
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
                ? $pr->approvers()->where('id', $signatoryId)->first()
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

            $pr->approvers()->save($approvable);

            $keptIds[] = $approvable->id;
        }

        $pr->approvers()->whereNotIn('id', $keptIds)->delete();

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Signatories saved.');
    }
}
