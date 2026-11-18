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
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('prf');

        $paymentRequestsQuery = PaymentRequest::organizationWide()
            ->with(['moneyable.currency', 'payee', 'statusFlags', 'creator', 'project'])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $paymentRequests = setSessionDateRangePaginate($request, 'paymentRequests', $paymentRequestsQuery, 'req_payment_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Payment Requests for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.payment-requests.table', compact('paymentRequests'));
        }

        return view('backoffice.payment-requests.index', compact('paymentRequests', 'breadcrumbs'));
    }

    public function update(PrfStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Outflows\PaymentRequestController;
        $portal->update($request, $cipher, false);

        return redirect()->route('portal.backoffice.payment-requests.index');
    }

    private function resolvePaymentRequest($cipher): PaymentRequest
    {
        return PaymentRequest::where('organization_id', auser()->organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
    }

    private function assigneeConflictMessage(PaymentRequest $pr, Request $request): ?string
    {
        $reviewerUserIds = array_filter($request->input('reviewer', []));
        $approverUserIds = array_filter($request->input('approver', []));

        if ($conflicts = array_intersect($reviewerUserIds, $approverUserIds)) {
            $names = $pr->organization->users
                ->whereIn('id', $conflicts)
                ->pluck('full_name')
                ->implode(', ');

            return "The same user cannot be assigned as both Reviewer and Approver: {$names}.";
        }

        return null;
    }

    /**
     * Single save for the combined audit-trail card (document-audit-trail.blade.php).
     * Wraps every section in one DB transaction so either everything lands
     * or nothing does — backoffice-only via the `type:backoffice` route group.
     */
    public function updateAuditTrail(Request $request, $cipher)
    {
        $pr = $this->resolvePaymentRequest($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = $this->assigneeConflictMessage($pr, $request)) {
            return redirect()
                ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($pr->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        DB::beginTransaction();
        try {
                if ($request->filled('status')) {
                    $this->syncStatus($pr, $request->input('status'));
                }

                $this->syncAssignees($pr, $request);
                $this->syncReviews($pr, $request);
                // Signatories before activities: an "approved" activity stamp is
                // created/updated from approvers(), so activities sync last.
                $this->syncSignatories($pr, $request);
                $this->syncActivities($pr, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Audit trail saved.');
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $pr = $this->resolvePaymentRequest($cipher);

        if ($message = $this->assigneeConflictMessage($pr, $request)) {
            return redirect()
                ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
                ->withDanger($message);
        }

        $this->syncAssignees($pr, $request);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Assignees saved.');
    }

    private function syncAssignees(PaymentRequest $pr, Request $request): void
    {
        $organization = $pr->organization ?? auser()->organization;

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
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $pr = $this->resolvePaymentRequest($cipher);

        $this->syncReviews($pr, $request);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Trail history saved.');
    }

    private function syncReviews(PaymentRequest $pr, Request $request): void
    {
        $organization = $pr->organization ?? auser()->organization;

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
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $pr = $this->resolvePaymentRequest($cipher);

        $this->syncActivities($pr, $request);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Activity trail updated.');
    }

    private function syncActivities(PaymentRequest $pr, Request $request): void
    {
        AuditTrailSync::syncActivities($pr, $request);
    }

    public function setStatus(Request $request, $cipher)
    {
        $pr = $this->resolvePaymentRequest($cipher);

        $allowed = $this->allowedStatusesFor($pr->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $this->syncStatus($pr, $validated['status']);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    private function syncStatus(PaymentRequest $pr, string $status): void
    {
        $statusFlag = new StatusFlag([
            'name' => $status,
            'remarks' => '',
            'creator_id' => auser()->id,
        ]);
        $pr->statusFlags()->save($statusFlag);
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
        $pr = $this->resolvePaymentRequest($cipher);

        $this->syncSignatories($pr, $request);

        return redirect()
            ->route('portal.backoffice.payment-requests.alter', encrypt($pr->code))
            ->withSuccess('Signatories saved.');
    }

    private function syncSignatories(PaymentRequest $pr, Request $request): void
    {
        $organization = $pr->organization ?? auser()->organization;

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
    }
}
