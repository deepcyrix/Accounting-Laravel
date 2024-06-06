<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\OrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Orders\SalesOrderStoreRequest;
use App\Http\Requests\Orders\SalesOrderUpdateRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use App\Policies\JobOrderPolicy;
use App\Policies\SalesOrderPolicy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;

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
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listModuleStatuses($this->kbModulePlural);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $orders = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'customer',
                'statusFlags',
                'creator'
            ])
            ->whereCategory($this->getCategory())
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $orders = setSessionDateRangePaginate($request, 'orders', $orders, 'date');
        $request->session()->put('category', $this->getCategory());

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('orders'));
        }

        // return view('portal.inflows.sales-orders.index')
        // return view('portal.inflows.job-orders.index')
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
            ['link'=> '/', 'name' => 'Home'],
            ['name'=> 'Documents'],
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name'=> "Create $this->ucModuleSingle Entry for $organization->name"],
        ];
        $projects = Project::organizationWide()->get();

        // return view('portal.inflows.sales-orders.create')
        // return view('portal.inflows.job-orders.create')
        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'projects')
        );
    }

    public function store(SalesOrderStoreRequest $request)
    {
        $this->authorize('create', $this->getCategoryPolicy());
        $isValidJson = Str::isJson($request->so_lines);

        if (!$isValidJson) {
            return redirect()
                ->back()
                ->withDanger("$this->ucModuleSingle items contain invalid format.");
        }

        DB::beginTransaction();
        try {
            $order = new SalesOrder();
            $order->category = $this->getCategory();
            $this->storeOrder($order, $request);
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($order->code))
                ->withSuccess("$this->ucModuleSingle entry saved!");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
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
            ['link'=> '/', 'name' => 'Home'],
            ['name'=> 'Documents'],
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name'=> "Edit $this->ucModuleSingle Entry for $organization->name #$order->code"],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'order', 'customers', 'projects')
        );
    }

    public function update(SalesOrderUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->so_lines);
        if (!$isValidJson) {
            return redirect()
                ->back()
                ->withDanger("$this->ucModuleSingle items contain invalid format.");
        }

        DB::beginTransaction();
        try {
            $decipher = decrypt($cipher);
            $order = $this->moduleClass::organizationWide()
                ->whereCode($decipher)
                ->lockForUpdate()->first();
            $this->authorize('update', $order, $this->getCategoryPolicy());
            $this->updateOrder($order, $request);
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($order->code))
                ->withSuccess("$this->ucModuleSingle entry updated!");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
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
                ['link'=> '/', 'name' => 'Home'],
                ['name'=> 'Documents'],
                ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['name'=>   "$this->ucModuleSingle Entry details"],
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

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:10240|mimes:pdf',
        ]);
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
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModulePlural Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $orders = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->whereCategory($this->getCategory())
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('orders'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'orders')
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx',
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile');
            $filePath = $file->path();
            $headers = (new FastExcel)->sheet(1)->import($filePath)->first();
            $requiredHeaders = [
                'SOID', 'Organization', 'Status', 'Customer', 'Amount', 'Date',
                'Item ID', 'Item', 'Description', 'Quantity', 'Unit Cost',
                'SubTotal', 'Creator',
            ];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                return redirect()->back()
                    ->withDanger('Invalid file format. Missing headers: '
                    . implode(', ', $missingHeaders));
            }

            $order = (new FastExcel())->sheet(1)->import($file, function ($line) {
                $order = $this->moduleClass::where('code', '=', $line['SOID'])->first();
                $organization = Organization::where('name', 'LIKE', "%{$line['Organization']}%")->first();
                $project = Project::where('name', 'LIKE', "%{$line['Project']}%")->first();
                $customer = Customer::where(function ($query) use ($line) {
                    $query->where('company_name', 'LIKE', "%{$line['Customer']}%")
                        ->orWhere(function ($subquery) use ($line) {
                            $names = explode(' ', $line['Customer']);
                            $firstName = $names[0];
                            $lastName = count($names) > 1 ? $names[count($names) - 1] : null;
                            $subquery->where('first_name', 'LIKE', "%{$firstName}%");

                            if ($lastName) {
                                $subquery->orWhere('last_name', 'LIKE', "%{$lastName}%");
                            }
                        });
                })->first();
                if ($order) {
                    $order->code = $line['SOID'];
                    $order->organization_id = $organization->id;
                    $order->creator_id = auser()->id;
                    $order->date = $line['Date'];
                    $order->amount = $line['Amount'];
                    $order->customer_id = $customer->id;
                    $order->project_id = $project->id;
                    $order->save();
                } else {
                    $order = new SalesOrder(
                        [
                            'code' => $line['SOID'] ?? '',
                            'date' => $line['Date'],
                            'amount' => $line['Amount'],
                            'customer_id' => $customer->id,
                            'project_id' => $project->id,
                            'creator_id' => auser()->id,
                            'organization_id' => $organization->id ?? '',
                        ]
                    );
                    $order->saveQuietly();
                }
                if ($line['Item ID'] != null) {
                    $item = SalesOrderItem::find($line['Item ID']);
                    if ($item) {
                        $item->sales_order_id = $order->id;
                        $item->item = $line['Item'];
                        $item->description = $line['Description'];
                        $item->qty = $line['Quantity'];
                        $item->unit_cost = $line['Unit Cost'];
                        $item->amount = $line['Subtotal'];
                        $item->save();
                    } else {
                        $item = SalesOrderItem::create(
                            [
                                'sales_order_id' => $order->id,
                                'item' => $line['Item'],
                                'description' => $line['Description'],
                                'qty' => $line['Quantity'],
                                'unit_cost' => $line['Unit Cost'],
                                'amount' => $line['Subtotal'],
                            ]
                        );
                    }
                }
                if ($line['Breakdown'] != null && $line['Breakdown Quantity' != null]) {
                    $bri = OrderItemBreakdown::where('description', 'LIKE', "%{$line['Breakdown']}%")
                                ->where('qty', 'LIKE', "%{$line['Breakdown Quantity']}%")
                                ->first();
                    if ($bri) {
                        $bri->sales_order_item_id = $item->id;
                        $bri->description = $line['Breakdown'];
                        $bri->qty = $line['Breakdown Quantity'];
                        $bri->save();
                    } else {
                        $bri = new OrderItemBreakdown();
                        $bri->sales_order_item_id = $item->id;
                        $bri->description = $line['Breakdown'];
                        $bri->qty = $line['Breakdown Quantity'];
                        $bri->save();
                    }
                }

                return $order;
            });
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle data has been imported! Existing entries were updated!");
    }

    protected function storeOrder($order, $request)
    {
        $request->validate([
            'so_lines.*.item' => 'required|string',
        ]);
        $order->organization_id = auser()->active_organization_id;
        $order->creator_id = auser()->id;
        $order->date = $request->date;
        $order->amount = $request->total_amount;
        $order->customer_id = $request->customer_id;
        $order->project_id = $request->project_id;
        $order->save();
        createSignatories($order, $request);

        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => "$this->ucModuleSingle draft created",
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'drafted');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => "$this->ucModuleSingle sent to client for review",
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
        }

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if ($count > 0) {
            foreach ($orderItems as $si) {
                $soi = new SalesOrderItem();
                $soi->sales_order_id = $order->id;
                $soi->item = $si->item;
                $soi->description = $si->description ?? '';
                $soi->qty = $si->quantity;
                $soi->unit_cost = $si->unit_cost;
                $soi->amount = $si->subtotal;
                $soi->item_id = $si->item_id;
                $soi->save();
                $countBrk = count($si->breakdowns);
                if ($countBrk > 0) {
                    foreach ($si->breakdowns as $brk) {
                        if (isset($brk->brk_desc, $brk->brk_qty)) {
                            $bri = new OrderItemBreakdown();
                            $bri->sales_order_item_id = $soi->id;
                            $bri->description = $brk->brk_desc;
                            $bri->qty = $brk->brk_qty;
                            $bri->save();
                        }
                    }
                }
            }
        }
    }

    protected function updateOrder($order, $request)
    {
        $request->validate([
            'so_lines.*.item' => 'required|string',
        ]);
        $order->date = $request->date;
        $order->amount = $request->total_amount;
        $order->customer_id = $request->customer_id;
        $order->project_id = $request->project_id;
        $order->save();
        createSignatories($order, $request);

        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => "$this->ucModuleSingle draft updated",
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'drafted');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => "$this->ucModuleSingle sent to client for review",
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
        }

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if ($count > 0) {
            $existingIds = [];
            foreach ($orderItems as $si) {
                $soi = SalesOrderItem::updateOrCreate(
                    ['id'=> $si->id ?? ''], //Where clause conditions here
                    [
                        'sales_order_id' => $order->id,
                        'item'=> $si->item,
                        'description'=> $si->description ?? '',
                        'qty'=>$si->quantity,
                        'unit_cost'=> $si->unit_cost,
                        'amount'=> $si->subtotal,
                        'item_id' => $si->item_id
                    ] // Columns that will be updated/created here
                );
                $existingIds[] = $soi->id;
                $existingIdsBreak = [];
                foreach ($si->breakdowns as $brk) {
                    $bri = OrderItemBreakdown::updateOrCreate(
                        ['id' => $brk->id ?? ''],
                        [
                            'sales_order_item_id' => $soi->id,
                            'description' => $brk->brk_desc,
                            'qty' => $brk->brk_qty,
                        ]
                    );
                    $existingIdsBreak[] = $bri->id;
                }
                OrderItemBreakdown::where('sales_order_item_id', $soi->id)
                    ->whereNotIn('id', $existingIdsBreak)
                    ->delete();
            }
            SalesOrderItem::where('sales_order_id', $order->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
        }
    }

    protected function uploadForm($cipher)
    {
        $order = SalesOrder::whereCode(decrypt($cipher))->firstOrFail();
        if ($order) {
            $uuid = Str::uuid();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
                $filename = $order->organization->code . "/$this->kbModulePlural/$order->code/ff/" . $basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $order->attachments()->save($media);
            }
            tracelog($order, 'uploaded with form file');
        }
    }

    public function removeItem($id)
    {
        $item = SalesOrderItem::find($id);
        $item->delete();

        return response()->json('success');
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }
        $category = $this->getCategory();

        ProcessExport::dispatch(new OrderExport($organization->id, $startdate, $enddate, $this->getCategory()), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
                ->route($this->getReturnPath('index'))
                ->withInfo('Your Export has begun and will processed in background.');
    }
}
