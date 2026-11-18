<?php

namespace App\Http\Controllers\Backoffice\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vouchers\BaseVoucherFormRequest;
use App\Models\Approver;
use App\Models\DisbursementSetting;
use App\Models\Funds\Custodian;
use App\Models\Outflows\PettyCashVoucher;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class PettyCashVoucherController extends Controller
{
    private array $statusOrder = [
        'draft' => 1,
        'review' => 2,
        'submitted' => 3,
        'uploaded' => 4,
        'approved' => 5,
    ];

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('petty-cash-vouchers');

        $vouchersQuery = PettyCashVoucher::organizationWide()
            ->with(['moneyable.currency', 'payee', 'creator'])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $vouchers = setSessionDateRangePaginate($request, 'vouchers', $vouchersQuery, 'date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Petty Cash Vouchers for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.petty-cash-vouchers.table', compact('vouchers'));
        }

        return view('backoffice.petty-cash-vouchers.index', compact('vouchers', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $voucher = PettyCashVoucher::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.petty-cash-vouchers.alter')) {
            return redirect()
                ->route('portal.backoffice.petty-cash-vouchers.index')
                ->withInfo('Backoffice alter view for Petty Cash Vouchers is not yet available.');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/petty-cash-vouchers', 'name' => 'Petty Cash Vouchers'],
            ['name' => "Alter Petty Cash Voucher for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($voucher->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($voucher);

        // Mirror Portal BaseVoucherController::edit() — the alter view
        // iterates these collections for the Approved / Released /
        // Received dropdowns. Without them the selects render empty.
        $approvers = Approver::organizationWide()
            ->select(['id', 'name'])->get();
        $custodians = Custodian::organizationWide()
            ->select(['id', 'name'])->get();
        $receivers = $organization->users()->get();
        $maxDisbursementAmt = DisbursementSetting::organizationWide()
            ->where('type', 'pcv')->first()?->amount ?? 999999;

        return view('backoffice.petty-cash-vouchers.alter', compact(
            'breadcrumbs',
            'organization',
            'voucher',
            'allowedStatuses',
            'auditChecklists',
            'approvers',
            'custodians',
            'receivers',
            'maxDisbursementAmt'
        ));
    }

    private function resolveVoucher($cipher): PettyCashVoucher
    {
        return PettyCashVoucher::where('organization_id', auser()->organization->id)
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
        $voucher = $this->resolveVoucher($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($voucher, $request)) {
            return redirect()
                ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($voucher->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        DB::beginTransaction();
        try {
                if ($request->filled('status')) {
                    AuditTrailSync::syncStatus($voucher, $request->input('status'));
                }

                AuditTrailSync::syncAssignees($voucher, $request);
                AuditTrailSync::syncReviews($voucher, $request);
                // Signatories before activities: an "approved" activity stamp is
                // created/updated from approvers(), so activities sync last.
                AuditTrailSync::syncSignatories($voucher, $request);
                AuditTrailSync::syncActivities($voucher, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess('Audit trail saved.');
    }

    public function update(BaseVoucherFormRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Outflows\PettyCashVoucherController;
        $portal->update($request, $cipher, false); // Backoffice Document Data Save creates no DOCUMENT ACTIVITY TRAIL entries

        return redirect()->route('portal.backoffice.petty-cash-vouchers.index')
            ->withSuccess('Petty cash voucher updated successfully.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $voucher = $this->resolveVoucher($cipher);

        $allowed = $this->allowedStatusesFor($voucher->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        AuditTrailSync::syncStatus($voucher, $validated['status']);

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $voucher = $this->resolveVoucher($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($voucher, $request)) {
            return redirect()
                ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($voucher, $request);

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $voucher = $this->resolveVoucher($cipher);

        AuditTrailSync::syncReviews($voucher, $request);

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $voucher = $this->resolveVoucher($cipher);

        AuditTrailSync::syncActivities($voucher, $request);

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $voucher = $this->resolveVoucher($cipher);

        AuditTrailSync::syncSignatories($voucher, $request);

        return redirect()
            ->route('portal.backoffice.petty-cash-vouchers.alter', encrypt($voucher->code))
            ->withSuccess('Signatories saved.');
    }
}
