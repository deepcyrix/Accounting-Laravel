<?php

namespace App\Http\Controllers\Backoffice\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advances\ProjectCashAdvanceStoreRequest;
use App\Models\Outflows\ProjectCashAdvance;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ProjectCashAdvanceController extends Controller
{
    private array $statusOrder = [
        'draft' => 1,
        'review' => 2,
        'submitted' => 3,
        'uploaded' => 4,
        'post-liquidated' => 5,
        'liquidated' => 6,
        'approved' => 7,
    ];

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('project-cash-advances');

        $advancesQuery = ProjectCashAdvance::organizationWide()
            ->with(['moneyable.currency', 'creator', 'project'])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $advances = setSessionDateRangePaginate($request, 'advances', $advancesQuery, 'request_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Project Cash Advances for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.project-cash-advances.table', compact('advances'));
        }

        return view('backoffice.project-cash-advances.index', compact('advances', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $advanceEntry = ProjectCashAdvance::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.project-cash-advances.alter')) {
            return redirect()
                ->route('portal.backoffice.project-cash-advances.index')
                ->withInfo('Backoffice alter view for Project Cash Advances is not yet available.');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/project-cash-advances', 'name' => 'Project Cash Advances'],
            ['name' => "Alter Project Cash Advance for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($advanceEntry);
        $auditChecklists = AuditTrailChecklist::for($advanceEntry);

        return view('backoffice.project-cash-advances.alter', compact(
            'breadcrumbs',
            'organization',
            'advanceEntry',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    private function resolveAdvance($cipher): ProjectCashAdvance
    {
        return ProjectCashAdvance::where('organization_id', auser()->organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
    }

    private function allowedStatusesFor(ProjectCashAdvance $advanceEntry): array
    {
        $statuses = array_keys($this->statusOrder);

        if (! method_exists($advanceEntry, 'isApprovalPolicyEnabled') || ! $advanceEntry->isApprovalPolicyEnabled()) {
            $statuses = array_values(array_filter($statuses, fn ($status) => $status !== 'review'));
        }

        return $statuses;
    }

    /**
     * Single save for the combined audit-trail card (document-audit-trail.blade.php).
     * Wraps every section in one DB transaction so either everything lands
     * or nothing does — backoffice-only via the `type:backoffice` route group.
     */
    public function updateAuditTrail(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($advanceEntry, $request)) {
            return redirect()
                ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($advanceEntry);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        DB::beginTransaction();
        try {
            if ($request->filled('status')) {
                AuditTrailSync::syncStatus($advanceEntry, $request->input('status'));
            }

            AuditTrailSync::syncAssignees($advanceEntry, $request);
            AuditTrailSync::syncReviews($advanceEntry, $request);
            // Signatories before activities: an "approved" activity stamp is
            // created/updated from approvers(), so activities sync last.
            AuditTrailSync::syncSignatories($advanceEntry, $request);
            AuditTrailSync::syncActivities($advanceEntry, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess('Audit trail saved.');
    }

    public function update(ProjectCashAdvanceStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Outflows\ProjectCashAdvanceController;
        $portal->update($request, $cipher, false); // Backoffice Document Data Save creates no DOCUMENT ACTIVITY TRAIL entries

        return redirect()->route('portal.backoffice.project-cash-advances.index')
            ->withSuccess('Project cash advance updated successfully.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        $allowed = $this->allowedStatusesFor($advanceEntry);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        AuditTrailSync::syncStatus($advanceEntry, $validated['status']);

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($advanceEntry, $request)) {
            return redirect()
                ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($advanceEntry, $request);

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        AuditTrailSync::syncReviews($advanceEntry, $request);

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        AuditTrailSync::syncActivities($advanceEntry, $request);

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $advanceEntry = $this->resolveAdvance($cipher);

        AuditTrailSync::syncSignatories($advanceEntry, $request);

        return redirect()
            ->route('portal.backoffice.project-cash-advances.alter', encrypt($advanceEntry->code))
            ->withSuccess('Signatories saved.');
    }
}
