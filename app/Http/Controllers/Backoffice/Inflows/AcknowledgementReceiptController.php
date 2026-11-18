<?php

namespace App\Http\Controllers\Backoffice\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\AckReceiptStoreRequest;
use App\Models\Bank;
use App\Models\Banking\BankAccount;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Project;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class AcknowledgementReceiptController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'Pending' => 2,
        'Received' => 3,
    ];

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('acknowledgement-receipts');

        $receiptsQuery = AcknowledgementReceipt::organizationWide()
            ->with(['moneyable.currency', 'statusFlags', 'creator'])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $receipts = setSessionDateRangePaginate($request, 'receipts', $receiptsQuery, 'received_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Acknowledgement Receipts for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.acknowledgement-receipts.table', compact('receipts'));
        }

        return view('backoffice.acknowledgement-receipts.index', compact('receipts', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $receipt = AcknowledgementReceipt::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.acknowledgement-receipts.alter')) {
            return redirect()
                ->route('portal.backoffice.acknowledgement-receipts.index')
                ->withInfo('Backoffice alter view for Acknowledgement Receipts is not yet available.');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/acknowledgement-receipts', 'name' => 'Acknowledgement Receipts'],
            ['name' => "Alter Acknowledgement Receipt for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($receipt->currentStatus()?->name);

        $auditChecklists = AuditTrailChecklist::for($receipt);

        $banks = Bank::all();

        $projects = Project::organizationWide()
            ->select(['id', 'code', 'name'])
            ->get();

        $statuses = listStatuses('acknowledgement-receipts', $receipt);

        return view('backoffice.acknowledgement-receipts.alter', compact(
            'breadcrumbs',
            'organization',
            'receipt',
            'allowedStatuses',
            'auditChecklists',
            'banks',
            'projects',
            'statuses'
        ));
    }

    public function update(AckReceiptStoreRequest $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $receipt = AcknowledgementReceipt::organizationWide()
            ->where('code', $decipher)->firstOrFail();

        $this->authorize('update', $receipt, AcknowledgementReceipt::class);
        $receipt->update([
            'organization_id' => auser()->active_organization_id,
            'organization_branch_id' => $request->organization_branch_id,
            'code_optional' => $request->code_optional,
            'received_from' => $request->received_from,
            'amount' => $request->amount,
            'project_id' => $request->project_id,
            'type' => $request->type,
            'terms' => $request->terms,
            'purpose' => $request->purpose,
            'receiver' => $request->receiver,
            'receiver_position' => $request->receiver_position,
            'received_date' => $request->received_date ?? date('Y-m-d'),
        ]);

        if ($request->bankSelectedOption) {
            $receipt->bank_account_id = $request->bankSelectedOption;
            $bankAccount = BankAccount::find($request->bankSelectedOption);
            $receipt->bank_id = $bankAccount->bank_id;
            $receipt->reference = substr(decrypt($bankAccount->account_number), -4);
            $receipt->saveQuietly();
        } else {
            $receipt->bank_account_id = null;
            $receipt->bank_id = null;
            $receipt->reference = null;
            $receipt->saveQuietly();
        }

        if ($request->selectedType == 'customer') {
            $receipt->customer_id = $request->selectedId;
            $receipt->saveQuietly();
        } elseif ($request->selectedType == 'vendor') {
            $receipt->vendor_id = $request->selectedId;
            $receipt->saveQuietly();
        } else {
            $receipt->customer_id = null;
            $receipt->vendor_id = null;
            $receipt->saveQuietly();
        }

        if ($receipt->currentStatus()->name != $request->status) {
            $receipt->statusFlags()->save(new StatusFlag([
                'name' => $request->status,
            ]));
        }

        if ($request->signatories && count($request->signatories) > 0) {
            createSignatories($receipt, $request);
        }
        // Backoffice Document Data Save creates no DOCUMENT ACTIVITY TRAIL
        // entry: activity entries are managed only from the Audit Trail tab.

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.index')
            ->withSuccess('Acknowledgement Receipt updated!');
    }

    private function resolveReceipt($cipher): AcknowledgementReceipt
    {
        return AcknowledgementReceipt::where('organization_id', auser()->organization->id)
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
        $receipt = $this->resolveReceipt($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($receipt, $request)) {
            return redirect()
                ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($receipt->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        DB::beginTransaction();
        try {
                if ($request->filled('status')) {
                    AuditTrailSync::syncStatus($receipt, $request->input('status'));
                }

                AuditTrailSync::syncAssignees($receipt, $request);
                AuditTrailSync::syncReviews($receipt, $request);
                // Signatories before activities: an "approved" activity stamp is
                // created/updated from approvers(), so activities sync last.
                AuditTrailSync::syncSignatories($receipt, $request);
                AuditTrailSync::syncActivities($receipt, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess('Audit trail saved.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $receipt = $this->resolveReceipt($cipher);

        $allowed = $this->allowedStatusesFor($receipt->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        AuditTrailSync::syncStatus($receipt, $validated['status']);

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess("Status moved to {$validated['status']}.");
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $receipt = $this->resolveReceipt($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($receipt, $request)) {
            return redirect()
                ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($receipt, $request);

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $receipt = $this->resolveReceipt($cipher);

        AuditTrailSync::syncReviews($receipt, $request);

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $receipt = $this->resolveReceipt($cipher);

        AuditTrailSync::syncActivities($receipt, $request);

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $receipt = $this->resolveReceipt($cipher);

        AuditTrailSync::syncSignatories($receipt, $request);

        return redirect()
            ->route('portal.backoffice.acknowledgement-receipts.alter', encrypt($receipt->code))
            ->withSuccess('Signatories saved.');
    }
}
