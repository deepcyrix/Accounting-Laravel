<?php

namespace App\Http\Controllers\Backoffice\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Orders\OrderUpdateRequest;
use App\Models\Inflows\SalesOrder;
use App\Support\AuditTrailChecklist;
use App\Support\AuditTrailSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class SalesOrderController extends Controller
{
    private array $statusOrder = [
        'Draft' => 1,
        'Sent to client' => 2,
        'Approved by client' => 3,
        'With invoice' => 4,
        'Fulfilled' => 5,
    ];

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $listedStatus = listModuleStatuses('sales-orders');

        $ordersQuery = SalesOrder::organizationWide()
            ->with(['moneyable.currency', 'customer', 'statusFlags', 'creator'])
            ->categoryWide('sales')
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $orders = setSessionDateRangePaginate($request, 'orders', $ordersQuery, 'date', 20);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Backoffice'],
            ['name' => "Sales Orders for $organization->name"],
        ];

        if ($request->ajax()) {
            return view('backoffice.sales-orders.table', compact('orders'));
        }

        return view('backoffice.sales-orders.index', compact('orders', 'breadcrumbs'));
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $order = SalesOrder::where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();

        if (! View::exists('backoffice.sales-orders.alter')) {
            return redirect()
                ->route('portal.backoffice.sales-orders.index')
                ->withInfo('Backoffice alter view for Sales Orders is not yet available.');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => '/portal/backoffice/sales-orders', 'name' => 'Sales Orders'],
            ['name' => "Alter Sales Order for $organization->name"],
        ];

        $allowedStatuses = $this->allowedStatusesFor($order->currentStatus()?->name);
        $auditChecklists = AuditTrailChecklist::for($order);

        return view('backoffice.sales-orders.alter', compact(
            'breadcrumbs',
            'organization',
            'order',
            'allowedStatuses',
            'auditChecklists'
        ));
    }

    public function update(OrderUpdateRequest $request, $cipher)
    {
        $portal = new \App\Http\Controllers\Inflows\SalesOrderController;
        $portal->update($request, $cipher);

        return redirect()->route('portal.backoffice.sales-orders.index')
            ->withSuccess('Sales order updated successfully.');
    }

    public function setStatus(Request $request, $cipher)
    {
        $order = $this->resolveSalesOrder($cipher);

        $allowed = $this->allowedStatusesFor($order->currentStatus()?->name);

        $validated = $request->validate([
            'status' => 'required|string|in:'.implode(',', $allowed),
            'remarks' => 'nullable|string',
        ]);

        $currentStatus = $order->currentStatus()?->name;
        $requestedStatus = $validated['status'];
        $linkedInvoice = $order->invoice;

        if ($requestedStatus !== $currentStatus
            && in_array($currentStatus, ['With invoice', 'Fulfilled'], true)
            && in_array($requestedStatus, ['Draft', 'Sent to client', 'Approved by client'], true)
            && $linkedInvoice
        ) {
            return redirect()
                ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
                ->withDanger("Related sales invoice {$linkedInvoice->code} should be deleted first before moving that status back.");
        }

        AuditTrailSync::syncStatus($order, $requestedStatus);

        return redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
            ->withSuccess("Status moved to {$requestedStatus}.");
    }

    private function resolveSalesOrder($cipher): SalesOrder
    {
        return SalesOrder::where('organization_id', auser()->organization->id)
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
        $order = $this->resolveSalesOrder($cipher);

        // Validate the assignee conflict before mutating anything.
        if ($message = AuditTrailSync::assigneeConflictMessage($order, $request)) {
            return redirect()
                ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
                ->withDanger($message);
        }

        $allowed = $this->allowedStatusesFor($order->currentStatus()?->name);

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'required|string|in:'.implode(',', $allowed),
                'remarks' => 'nullable|string',
            ]);
        }

        $currentStatus = $order->currentStatus()?->name;
        $requestedStatus = $request->filled('status') ? $request->input('status') : null;
        $linkedInvoice = $order->invoice;
        $statusBlocked = $requestedStatus
            && $requestedStatus !== $currentStatus
            && in_array($currentStatus, ['With invoice', 'Fulfilled'], true)
            && in_array($requestedStatus, ['Draft', 'Sent to client', 'Approved by client'], true)
            && $linkedInvoice;

        DB::beginTransaction();
        try {
            if ($requestedStatus && ! $statusBlocked) {
                AuditTrailSync::syncStatus($order, $requestedStatus);
            }

            AuditTrailSync::syncAssignees($order, $request);
            AuditTrailSync::syncReviews($order, $request);
            // Signatories before activities: an "approved" activity stamp is
            // created/updated from approvers(), so activities sync last.
            AuditTrailSync::syncSignatories($order, $request);
            AuditTrailSync::syncActivities($order, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }

        $redirect = redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code));

        if ($statusBlocked) {
            return $redirect->withDanger("Related sales invoice {$linkedInvoice->code} should be deleted first before moving that status back.");
        }

        return $redirect->withSuccess('Audit trail saved.');
    }

    public function storeReviewTrail(Request $request, $cipher)
    {
        $order = $this->resolveSalesOrder($cipher);

        if ($message = AuditTrailSync::assigneeConflictMessage($order, $request)) {
            return redirect()
                ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
                ->withDanger($message);
        }

        AuditTrailSync::syncAssignees($order, $request);

        return redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
            ->withSuccess('Assignees saved.');
    }

    public function storeReviewHistory(Request $request, $cipher)
    {
        $order = $this->resolveSalesOrder($cipher);

        AuditTrailSync::syncReviews($order, $request);

        return redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
            ->withSuccess('Trail history saved.');
    }

    public function updateActivityTrail(Request $request, $cipher)
    {
        $order = $this->resolveSalesOrder($cipher);

        AuditTrailSync::syncActivities($order, $request);

        return redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
            ->withSuccess('Activity trail updated.');
    }

    public function storeSignatoryTrail(Request $request, $cipher)
    {
        $order = $this->resolveSalesOrder($cipher);

        AuditTrailSync::syncSignatories($order, $request);

        return redirect()
            ->route('portal.backoffice.sales-orders.alter', encrypt($order->code))
            ->withSuccess('Signatories saved.');
    }
}
