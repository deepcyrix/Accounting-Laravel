<?php

namespace App\Http\Controllers\Backoffice\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\OtherInflowStoreRequest;
use App\Models\Inflows\OtherInflowPeriod;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class OtherInflowController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'Active' => 2,
        'Received' => 3,
    ];

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('other-inflows');

        $otherinflowsQuery = OtherInflowPeriod::organizationWide()
            ->with(['project', 'customer', 'creator'])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $otherinflows = setSessionDateRangePaginate($request, 'otherinflows', $otherinflowsQuery, 'start_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Other Inflows for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.other-inflows.table', compact('otherinflows'));
        }

        return view('backoffice.other-inflows.index', compact('otherinflows', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $otherinflow = OtherInflowPeriod::with([
            'otherInflows',
            'otherInflows.items',
        ])
            ->where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.other-inflows.alter')) {
            return redirect()
                ->route('portal.backoffice.other-inflows.index')
                ->withInfo('Backoffice alter view for Other Inflows is not yet available.');
        }

        request()->merge([
            'type' => $otherinflow->period,
        ]);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/other-inflows', 'name' => 'Other Inflows'],
            ['name' => "Alter Other Inflow for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($otherinflow->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($otherinflow);

        $ot = $otherinflow;

        return view('backoffice.other-inflows.alter', compact(
            'breadcrumbs',
            'organization',
            'otherinflow',
            'ot',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    public function update(OtherInflowStoreRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Inflows\OtherInflowController;
        // Backoffice Document Data Save creates no DOCUMENT ACTIVITY TRAIL
        // entries: activity entries are managed only from the Audit Trail tab.
        $portal->update($request, $cipher, false);

        return redirect()->route('portal.backoffice.other-inflows.index')
            ->withSuccess('Other inflow updated successfully.');
    }

    private function resolveOtherInflow($cipher): OtherInflowPeriod
    {
        return OtherInflowPeriod::where('organization_id', auser()->organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
    }

    private function allowedStatusesFor(?string $current): array
    {
        return array_keys($this->statusOrder);
    }

    /**
     * Single save for the combined audit-trail card (document-audit-trail.blade.php).
     * Wraps every section in one DB transaction so either everything lands
     * or nothing does — backoffice-only via the `type:backoffice` route group.
     */
    public function updateAuditTrail(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($otherinflow, $request)) {
            return redirect()
                ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($otherinflow->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        DB::beginTransaction();
        try {
                if ($request->filled('status')) {
                    AuditTrailSync::syncStatus($otherinflow, $request->input('status'));
                }

                AuditTrailSync::syncAssignees($otherinflow, $request);
                AuditTrailSync::syncReviews($otherinflow, $request);
                // Signatories before activities: an "approved" activity stamp is
                // created/updated from approvers(), so activities sync last.
                AuditTrailSync::syncSignatories($otherinflow, $request);
                AuditTrailSync::syncActivities($otherinflow, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess('Audit trail saved.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        $allowed = $this->allowedStatusesFor($otherinflow->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        AuditTrailSync::syncStatus($otherinflow, $validated['status']);

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($otherinflow, $request)) {
            return redirect()
                ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($otherinflow, $request);

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        AuditTrailSync::syncReviews($otherinflow, $request);

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        AuditTrailSync::syncActivities($otherinflow, $request);

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $otherinflow = $this->resolveOtherInflow($cipher);

        AuditTrailSync::syncSignatories($otherinflow, $request);

        return redirect()
            ->route('portal.backoffice.other-inflows.alter', encrypt($otherinflow->code))
            ->withSuccess('Signatories saved.');
    }
}
