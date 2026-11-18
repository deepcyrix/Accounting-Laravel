<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\OrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Core\UploadFileRequest;
use App\Http\Requests\Orders\OrderStoreRequest;
use App\Http\Requests\Orders\OrderUpdateRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use App\Policies\JobOrderPolicy;
use App\Policies\SalesOrderPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Browsershot\Browsershot;

class BaseOrderController extends Controller
{
    protected $moduleClass = SalesOrder::class;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $this->kbModulePlural = $kbModulePlural;
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    protected function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    protected function getOrganization()
    {
        return auser()->organization;
    }

    protected function getCategory()
    {
        return moduleCategory($this->kbModulePlural);
    }

    protected function getCategoryPolicy()
    {
        $policyMap = [
            'sales-orders' => SalesOrderPolicy::class,
            'job-orders' => JobOrderPolicy::class,
        ];

        $policyClass = $policyMap[$this->kbModulePlural] ?? $this->moduleClass;

        return $policyClass;
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $category = $this->getCategory();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listModuleStatuses($this->kbModulePlural);
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $ordersQuery = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'customer',
                'statusFlags',
                'creator',
            ])
            ->whereCategory($category)
            ->search($search)
            // ->whenUserHasAnyPermission(
            //     ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            // )
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $orders = setSessionDateRangePaginate($request, 'orders', $ordersQuery, 'date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('orders'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'orders', 'listedStatus')
        );
    }

    public function create()
    {
        $this->authorize('create', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];

        // return view('portal.inflows.sales-orders.create')
        // return view('portal.inflows.job-orders.create')
        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization')
        );
    }

    public function store(OrderStoreRequest $request)
    {
        $this->authorize('create', $this->getCategoryPolicy());

        DB::beginTransaction();

        try {
            $order = new SalesOrder();
            $order->category = $this->getCategory();
            $this->storeOrder($order, $request);
            attachCustomerToProject(project: $order->project, customerId: $request->customer_id);
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($order->code))
                ->withSuccess("$this->ucModuleSingle entry saved!");
        } catch (ValidationException $e) {
            // Rolled back, then rethrown. Same reasoning as update(): the
            // transaction was opened above, and without this rollback a validation
            // failure would return from the request with it still open. The rethrow
            // stops the generic handler below from turning a named field error into
            // "Something went wrong while saving the ...".
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Creating {$this->ucModuleSingle} {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while saving the {$this->ucModuleSingle}. Please try again. If the issue continues, please contact your system administrator.");
        }

    }

    public function destroy($id)
    {
        $salesOrder = $this->moduleClass::organizationWide()
            ->where('id', $id)->firstOrFail();
        $this->authorize('delete', $salesOrder, $this->getCategoryPolicy());
        foreach ($salesOrder->salesOrderItems() as $order) {
            $order->delete();
        }
        $salesOrder->delete();
        tracelog($salesOrder, 'deleted');

        return redirect()->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $order = $this->moduleClass::with('salesOrderItems.itemBreakdowns')
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $order, $this->getCategoryPolicy());
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name #$order->code"],
        ];

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'order')
        );
    }

    public function update(OrderUpdateRequest $request, $cipher)
    {
        DB::beginTransaction();

        try {
            $decipher = decrypt($cipher);
            $order = $this->moduleClass::organizationWide()
                ->whereCode($decipher)
                ->lockForUpdate()->first();
            $this->authorize('update', $order, $this->getCategoryPolicy());

            // Re-validate the posted line and breakdown ids against THIS order. The
            // payload is client supplied and those ids become updateOrCreate keys.
            // messages() and attributes() are passed through because Request::validate()
            // is a macro (FoundationServiceProvider.php:147) that builds a bare
            // validator -- without them the ownership failures Task 5 wrote messages
            // for would render as "The selected item_group.0.id is invalid."
            $request->validate($request->rulesForOrder($order), $request->messages(), $request->attributes());

            $this->updateOrder($order, $request);
            attachCustomerToProject(project: $order->project, customerId: $request->customer_id);
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($order->code))
                ->withSuccess("$this->ucModuleSingle entry updated!");
        } catch (ValidationException $e) {
            // Rolled back, then rethrown rather than caught by the branch below.
            // The rollback matters: this method opened a transaction and took a
            // lockForUpdate() row lock, and a validation failure returns from the
            // request without ever reaching the generic handler's rollback. Without
            // it the transaction stays open and the row stays locked.
            //
            // The rethrow matters: ValidationException extends Exception, so the
            // generic handler below would otherwise swallow it and show "Something
            // went wrong while updating the ..." plus a misleading error log -- the
            // user would never see which field was rejected.
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Updating {$this->ucModuleSingle} {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while updating the {$this->ucModuleSingle}. Please try again. If the issue continues, please contact your system administrator.");
        }

    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $order = $this->moduleClass::whereCode($decipher)->with('statusFlags')->first();

        $this->authorize('view', $order, $this->getCategoryPolicy());
        if ($order && $order->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), encrypt($order->code)), 'name' => "$this->ucModuleSingle Entry details"],
            ];

            if ($order->signatories->count() > 0) {
                $signatories = $order->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->where('document_type', $this->kbModulePlural)->get()->sortBy('level');
            }
            $statuses = listStatuses($this->kbModulePlural, $order);
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $order->id)
                ->get();

            return view(
                $this->getReturnPath('show', 1),
                compact('breadcrumbs', 'organization', 'order', 'cipher', 'statuses', 'activities', 'signatories')
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $orders = $this->moduleClass::find($bulkids);
        foreach ($orders as $order) {
            $order->salesOrderItems()->delete();
            tracelog($order, 'deleted');
            $order->delete();
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function forceDelete($id)
    {
        $salesOrder = $this->moduleClass::organizationWide()
            ->withTrashed()->where('id', $id)->first();
        $this->authorize('force-delete', $salesOrder, $this->getCategoryPolicy());
        foreach ($salesOrder->salesOrderItems() as $order) {
            $order->withTrashed()->forceDelete();
        }
        $salesOrder->forceDelete();

        return redirect()->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('forece-delete-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $orders = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($orders as $order) {
            $order->salesOrderItems()->forceDelete();
            $order->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $order = $this->moduleClass::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $order, $this->getCategoryPolicy());
        $order->restore();
        tracelog($order, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $orders = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($orders as $order) {
            $order->salesOrderItems()->restore();
            $order->restore();
            tracelog($order, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $order = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => "$this->ucModuleSingle sent to client for review",
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
            Notification::send($order->creator, new StatusChangedNotification($order));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been marked as sent to client.");
    }

    public function upload(UploadFileRequest $request, $cipher)
    {
        $this->uploadForm($cipher);

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle form file has been uploaded.");
    }

    public function approve($cipher)
    {
        $order = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('update', $order, $this->getCategoryPolicy());
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Approved by client',
                'remarks' => "$this->ucModuleSingle has been marked approved by client",
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'marked approved by client');

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess("$this->ucModuleSingle Entry has been marked approved by client.");
        }
    }

    public function fulfill($cipher)
    {
        $order = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('update', $order, $this->getCategoryPolicy());
        $action = ($this->kbModulePlural == 'sales-orders') ? 'fulfilled' : 'served';
        if ($order) {
            $status = new StatusFlag([
                'name' => ucfirst($action),
                'remarks' => "$this->ucModuleSingle has been marked as $action",
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, "marked as $action");

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess("$this->ucModuleSingle Entry has been marked as $action.");
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModulePlural Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $orders = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->whereCategory($this->getCategory())
            ->search($search)
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->sortable()
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('orders'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'orders')
        );
    }

    protected function storeOrder($order, OrderStoreRequest $request)
    {
        $order->organization_id = auser()->active_organization_id;
        $order->creator_id = auser()->id;
        $order->date = $request->date;
        $order->customer_id = $request->customer_id;
        $order->project_id = $request->project_id;
        $order->organization_branch_id = $request->organization_branch_id;
        $order->code_optional = $request->code_optional;

        // Address
        $order->address_id = $request->selected_customer_address_id;
        $order->amount = 0.0;
        $order->save();
        createSignatories($order, $request);

        $this->recordStatus($order, $request->status, 'created');

        $total = 0.0;

        foreach ((array) $request->input('item_group', []) as $row) {
            $soi = $this->persistLine($order, (array) $row);
            $total += (float) $soi->amount;
        }

        // Money is derived from the persisted lines, never taken from the request.
        // The browser used to post total_amount directly.
        $order->amount = round($total, 2);
        $order->save();
    }

    protected function updateOrder($order, OrderUpdateRequest $request)
    {
        $order->date = $request->date;
        $order->customer_id = $request->customer_id;
        $order->project_id = $request->project_id;
        $order->organization_branch_id = $request->organization_branch_id;
        $order->code_optional = $request->code_optional;
        $order->amount = 0.0;
        $order->save();

        createSignatories($order, $request);

        $this->recordStatus($order, $request->status, 'updated');

        $total = 0.0;
        $keptLineIds = [];
        $existingLines = $order->salesOrderItems()->get()->keyBy('id');

        foreach ((array) $request->input('item_group', []) as $row) {
            $soi = $this->persistLine($order, (array) $row, $existingLines);
            $total += (float) $soi->amount;
            $keptLineIds[] = $soi->id;
        }

        $order->amount = round($total, 2);
        $order->save();

        $this->pruneLines($order, $keptLineIds);
    }

    /**
     * Persist one line and its breakdowns, deriving all money server-side.
     *
     * @param  SalesOrder  $order
     * @param  Collection<int, SalesOrderItem>|null  $existingLines
     */
    protected function persistLine($order, array $row, $existingLines = null)
    {
        $unitCost = round((float) str_replace(',', '', (string) ($row['unit_cost_display'] ?? 0)), 2);
        $qty = (float) ($row['quantity'] ?? 0);
        $subtotal = round($qty * $unitCost, 2);

        $lineId = $existingLines === null ? null : ($row['id'] ?? null);
        $lineId = ($lineId === '' || $lineId === null) ? null : $lineId;

        // A line id that is not in this order's own collection cannot be updated.
        // OrderUpdateRequest rejects these at validation time; this is the second
        // line of defence before an updateOrCreate key is used.
        if ($existingLines !== null && $lineId !== null && ! $existingLines->has((int) $lineId)) {
            $lineId = null;
        }

        $soi = SalesOrderItem::updateOrCreate(
            ['id' => $lineId],
            [
                'sales_order_id' => $order->id,
                'item' => $row['item'] ?? '',
                'description' => $row['description'] ?? '',
                'qty' => $qty,
                'unit_cost' => $unitCost,
                'amount' => $subtotal,
                'item_id' => $row['item_id'] ?? null,
            ]
        );

        $this->persistBreakdowns($soi, (array) ($row['breakdowns'] ?? []));

        return $soi;
    }

    protected function persistBreakdowns($line, array $breakdowns)
    {
        $keptIds = [];

        foreach ($breakdowns as $breakdown) {
            $breakdown = (array) $breakdown;
            $description = $breakdown['description'] ?? null;

            // Both paths skip an empty breakdown. storeOrder used to guard this
            // and updateOrder did not, so saving a line with no breakdown
            // descriptions wrote empty-string rows.
            if ($description === null || $description === '') {
                continue;
            }

            $breakdownId = $breakdown['id'] ?? null;
            $breakdownId = ($breakdownId === '' || $breakdownId === null) ? null : $breakdownId;

            // Only a breakdown that already belongs to this line may be updated.
            if ($breakdownId !== null) {
                $breakdownId = $line->itemBreakdowns()->whereKey($breakdownId)->exists()
                    ? $breakdownId
                    : null;
            }

            $bri = OrderItemBreakdown::updateOrCreate(
                ['id' => $breakdownId],
                [
                    'sales_order_item_id' => $line->id,
                    'description' => $description,
                    'qty' => $breakdown['qty'] ?? null,
                ]
            );

            $keptIds[] = $bri->id;
        }

        // Iterate models rather than issue a mass query. On a SoftDeletes model
        // Builder::delete() is not a hard delete -- SoftDeletingScope::extend()
        // registers an onDelete() hook that turns it into a bulk UPDATE of
        // deleted_at (Illuminate\Database\Eloquent\Builder.php:1381 calls it
        // first) -- so the two forms differ here only in that this one fires
        // model events and the bulk one does not. The bulk form was still not
        // wrong for THIS relation: OrderItemBreakdown has no observers. The
        // place that matters is pruneLines(), where SalesOrderItem::deleting
        // cascades and a bulk update bypasses it entirely.
        OrderItemBreakdown::where('sales_order_item_id', $line->id)
            ->when($keptIds !== [], fn ($query) => $query->whereNotIn('id', $keptIds))
            ->get()
            ->each(fn (OrderItemBreakdown $breakdown) => $breakdown->delete());
    }

    /**
     * Remove lines the user deleted from the form.
     *
     * Deletion is staged: removing a row in the UI only unsets it from component
     * state, and this is where it is actually applied. Iterating models rather
     * than issuing a mass delete is deliberate — the mass delete never reached
     * the `deleting` observer that cascades breakdowns.
     *
     * The whereNotIn is conditional only because `whereNotIn('id', [])` emits
     * `id not in ()` and is a syntax error. That makes an EMPTY $keptIds mean
     * "prune every line", which is unreachable here: OrderStoreRequest requires
     * `item_group` with min:1, so $keptLineIds always holds at least one id.
     *
     * @param  array<int, int>  $keptIds
     */
    protected function pruneLines($order, array $keptIds)
    {
        $order->salesOrderItems()
            ->when($keptIds !== [], fn ($query) => $query->whereNotIn('id', $keptIds))
            ->get()
            ->each(fn (SalesOrderItem $line) => $line->delete());
    }

    /**
     * Write a status flag only when the status actually changed.
     *
     * updateOrder used to append a fresh flag on every save, so editing an order
     * twice left two identical entries in its trail.
     *
     * The remarks text is carried over verbatim from the four branches this
     * replaced; the flag NAME is what listModuleStatuses() and the status
     * pipeline key on, so it is unchanged.
     */
    protected function recordStatus($order, $status, string $action): void
    {
        $isDraft = $status === 'draft';
        $name = $isDraft ? 'Draft' : 'Sent to client';

        $currentName = $order->currentStatus()?->name;

        if ($currentName === $name) {
            return;
        }

        // Document edits must not move an order backwards once it is past
        // client review. The backoffice Document Data Save posts status=draft
        // for any order that is not Sent to client, so without this guard
        // editing an Approved/With-invoice/Served order rewrote its status
        // to Draft. Those later statuses only change via approve/fulfill
        // and the Audit Trail tab's status sync.
        if ($action === 'updated'
            && ! in_array($currentName, [null, 'Draft', 'Sent to client'], true)) {
            return;
        }

        $remarks = match ([$isDraft, $action]) {
            [true, 'created'] => "$this->ucModuleSingle draft created",
            [true, 'updated'] => "$this->ucModuleSingle draft updated",
            default => "$this->ucModuleSingle sent to client for review",
        };

        $order->statusFlags()->save(new StatusFlag([
            'name' => $name,
            'remarks' => $remarks,
        ]));

        tracelog($order, $isDraft ? 'drafted' : 'sent to client for review');
    }

    protected function uploadForm($cipher)
    {
        $order = SalesOrder::whereCode(decrypt($cipher))->firstOrFail();
        if ($order) {
            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($order->code);
            $path = null;
            $basicName = null;

            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                $filename = obfuscate($order->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/ff/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);
            }

            $media = new MediaFile([
                'name' => $basicName ?? "$order->code - Document Link",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => request()->get('entity_document_link'),
                'type' => 'ff',
                'creator_id' => auser()->id,
            ]);
            $order->attachments()->save($media);
            tracelog($order, 'uploaded with form file');
        }
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startDate = '';
        $endDate = '';
        if ($request->daterange) {
            $ranges = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        }

        $startdate = $startDate;
        $enddate = $endDate;
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new OrderExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $this->getCategory(),
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $order = $this->moduleClass::whereCode($decipher)->with('statusFlags')->first();

        $documentView = "portal.inflows.{$this->kbModulePlural}.document";

        $html = view('_partials.displays.pdf-generation-template', compact('organization', 'order', 'documentView'))->render();

        $pdfContent = Browsershot::html($html)
            ->format('A4')
            ->showBackground()
            ->margins(10, 10, 10, 10)
            ->noSandbox()
            ->timeout(30)
            ->disableJavascript()
            ->pdf();

        return [
            'order' => $order,
            'pdfContent' => $pdfContent,
        ];
    }

    public function printPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        $pdfPath = storage_path("app/public/{$data['order']->code}.pdf");

        file_put_contents($pdfPath, $data['pdfContent']);

        $pdfUrl = asset("storage/{$data['order']->code}.pdf");

        return view('_partials.functions.pdf-print', compact('pdfUrl'));
    }

}
