<?php

namespace App\Http\Controllers\Backoffice\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Inflows\ProgressInvoiceController;
use App\Http\Requests\Invoices\InvoiceStoreRequest;
use App\Models\Inflows\Invoice;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ProgressBillingInvoiceController extends Controller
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

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('progress-billing-invoices');

        $invoicesQuery = Invoice::organizationWide()
            ->with(['moneyable.currency', 'customer', 'statusFlags', 'creator'])
            ->categoryWide('progress-billing')
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoicesQuery, 'inv_date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Progress Billing Invoices for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.progress-billing-invoices.table', compact('invoices'));
        }

        return view('backoffice.progress-billing-invoices.index', compact('invoices', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.progress-billing-invoices.alter')) {
            return redirect()
                ->route('portal.backoffice.progress-billing-invoices.index')
                ->withInfo('Backoffice alter view for Progress Billing Invoices is not yet available.');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/progress-billing-invoices', 'name' => 'Progress Billing Invoices'],
            ['name' => "Alter Progress Billing Invoice for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($invoice->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($invoice);

        return view('backoffice.progress-billing-invoices.alter', compact(
            'breadcrumbs',
            'organization',
            'invoice',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    private function resolveInvoice($cipher): Invoice
    {
        return Invoice::where('organization_id', auser()->organization->id)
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
        $invoice = $this->resolveInvoice($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($invoice, $request)) {
            return redirect()
                ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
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
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code));

        if ($statusBlocked) {
            return $redirect->withDanger('Related collection entries should be deleted first before moving that status back.');
        }

        return $redirect->withSuccess('Audit trail saved.');
    }

    public function update(InvoiceStoreRequest $request, $cipher)
    {
        $portal = new ProgressInvoiceController;
        $portal->update($request, $cipher);

        return redirect()->route('portal.backoffice.progress-billing-invoices.index')
            ->withSuccess('Progress billing invoice updated successfully.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $invoice = $this->resolveInvoice($cipher);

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
                ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
                ->withDanger('Related collection entries should be deleted first before moving that status back.');
        }

        AuditTrailSync::syncStatus($invoice, $requestedStatus);

        return redirect()
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
            ->withSuccess("Status moved to {$requestedStatus}.");
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $invoice = $this->resolveInvoice($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($invoice, $request)) {
            return redirect()
                ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($invoice, $request);

        return redirect()
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $invoice = $this->resolveInvoice($cipher);

        AuditTrailSync::syncReviews($invoice, $request);

        return redirect()
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $invoice = $this->resolveInvoice($cipher);

        AuditTrailSync::syncActivities($invoice, $request);

        return redirect()
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $invoice = $this->resolveInvoice($cipher);

        AuditTrailSync::syncSignatories($invoice, $request);

        return redirect()
            ->route('portal.backoffice.progress-billing-invoices.alter', encrypt($invoice->code))
            ->withSuccess('Signatories saved.');
    }
}
