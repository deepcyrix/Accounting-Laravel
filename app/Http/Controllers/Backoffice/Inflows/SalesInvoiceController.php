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
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesInvoiceController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'For Review' => 2,
        'For Approval' => 3,
        'Approved' => 4,
        'Sent to client' => 5,
        'Partially collected' => 6,
        'Fully collected' => 7,
        'Tax certificate on-hand' => 8,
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
        $listedStatus = listModuleStatuses('sales-invoices');

        $invoicesQuery = Invoice::organizationWide()
            ->with(['moneyable.currency', 'customer', 'statusFlags', 'creator'])
            ->categoryWide(moduleCategory('sales-invoices'))
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoicesQuery, 'inv_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Sales Invoices for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.sales-invoices.table', compact('invoices'));
        }

        return view('backoffice.sales-invoices.index', compact('invoices', 'breadcrumbs'));
    }

    public function update(InvoiceStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Inflows\SalesInvoiceController;
        $portal->update($request, $cipher);

        return redirect()->route('portal.backoffice.sales-invoices.index');
    }

    /**
     * Single save for the combined audit-trail card (document-audit-trail.blade.php).
     * Wraps every section in one DB transaction so either everything lands
     * or nothing does — backoffice-only via the `type:backoffice` route group.
     */
    public function updateAuditTrail(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($invoice, $request)) {
            return redirect()
                ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($invoice->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        $currentStatus = $invoice->currentStatus()?->name;
        $requestedStatus = $request->filled('status') ? $request->input('status') : null;
        $statusBlocked = $requestedStatus
            && $requestedStatus !== $currentStatus
            && in_array($currentStatus, ['Partially collected', 'Fully collected', 'Tax certificate on-hand'], true)
            && in_array($requestedStatus, ['Draft', 'For Review', 'For Approval', 'Approved', 'Sent to client'], true)
            && $invoice->histories()->exists();

        DB::beginTransaction();
        try {
                if ($requestedStatus && ! $statusBlocked) {
                    AuditTrailSync::syncStatus($invoice, $requestedStatus);
                }

                AuditTrailSync::syncAssignees($invoice, $request);
                AuditTrailSync::syncReviews($invoice, $request);
                // Signatories before activities: an "approved" activity stamp is
                // created/updated from approvers(), so activities sync last.
                AuditTrailSync::syncSignatories($invoice, $request);
                AuditTrailSync::syncActivities($invoice, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        $redirect = redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code));

        if ($statusBlocked) {
            return $redirect->withDanger('Related collection entries should be deleted first before moving that status back.');
        }

        return $redirect->withSuccess('Audit trail saved.');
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

        AuditTrailSync::syncActivities($invoice, $request);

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
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $currentStatus = $invoice->currentStatus()?->name;
        $requestedStatus = $validated['status'];

        if ($requestedStatus !== $currentStatus
            && in_array($currentStatus, ['Partially collected', 'Fully collected', 'Tax certificate on-hand'], true)
            && in_array($requestedStatus, ['Draft', 'For Review', 'For Approval', 'Approved', 'Sent to client'], true)
            && $invoice->histories()->exists()
        ) {
            return redirect()
                ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
                ->withDanger('Related collection entries should be deleted first before moving that status back.');
        }

        AuditTrailSync::syncStatus($invoice, $requestedStatus);

        return redirect()
            ->route('portal.backoffice.sales-invoices.alter', encrypt($invoice->code))
            ->withSuccess("Status moved to {$requestedStatus}.");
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
