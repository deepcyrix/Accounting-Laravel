<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Core\OrderController;
use App\Http\Requests\Deep\SalesOrderStoreRequest;
use App\Http\Requests\Deep\SalesOrderUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Organization;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;

class SalesOrderController extends OrderController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Sales Orders for ' . $organization->name],
        ];

        $listedStatus = [
            'Draft',
            'Sent to client',
            'Approved by client',
            'With sales invoice',
            'Fulfilled',
        ];

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $salesOrders = SalesOrder::organizationWide()
            ->whereCategory('sales')
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $salesOrders = setSessionDateRangePaginate($request, 'salesOrders', $salesOrders, 'date');
        $request->session()->put('category', 'sales');

        if ($request->ajax()) {
            return view(userSide() . '.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view(userSide() . '.inflows.sales-orders.index', compact('breadcrumbs', 'salesOrders', 'listedStatus'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide() . '.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Create Sales Order Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'sales-orders')->get()->sortBy('level');
        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(userSide() . '.inflows.sales-orders.create', compact('breadcrumbs', 'organization', 'customers', 'projects', 'signatories'));
    }

    public function store(SalesOrderStoreRequest $request)
    {
        $this->authorize('create', SalesOrder::class);
        $isValidJson = Str::isJson($request->so_lines);

        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Sales order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $so = new SalesOrder();
            $so->category = 'sales';
            $this->storeOrder($so, $request);
            DB::commit();

            return redirect()->route(userSide() . '.sales-orders.show', vaultin($so->code))
                ->with('success', 'Sales Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide() . '.sales-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $salesOrder, SalesOrder::class);
        foreach ($salesOrder->salesOrderItems() as $so) {
            $so->delete();
        }
        $salesOrder->delete();

        return redirect()->route(userSide() . '.sales-orders.index')
                ->with('success', 'Sales Order entry deleted!');
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $so = SalesOrder::with('salesOrderItems.itemBreakdowns')->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $so, SalesOrder::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide() . '.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Edit Sales Order Entry for ' . $organization->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(userSide() . '.inflows.sales-orders.edit', compact('breadcrumbs', 'organization', 'so', 'customers', 'projects'));
    }

    public function update(SalesOrderUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->so_lines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Sales order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $decipher = vaultout($cipher);
            $so = SalesOrder::organizationWide()
                ->whereCode($decipher)->first();
            $this->authorize('update', $so, SalesOrder::class);
            $this->updateOrder($so, $request);
            DB::commit();

            return redirect()->route(userSide() . '.sales-orders.show', vaultin($so->code))->with('success', 'Sales Order entry updated!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide() . '.sales-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $so = SalesOrder::whereCode($decipher)->with('statusFlags')->first();

        $this->authorize('view', $so, SalesOrder::class);
        if ($so && $so->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route(userSide() . '.sales-orders.index'), 'name'=>'Sales Orders'],
                ['name'=>   'Sales Order Entry details'],
            ];

            if ($so->signatories->count() > 0) {
                $signatories = $so->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'sales-orders')->get()->sortBy('level');
            }
            $statuses = listStatuses('sales-orders', $so);
            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view(userSide() . '.inflows.sales-orders.show', compact('breadcrumbs', 'organization', 'so', 'cipher', 'statuses', 'activities', 'signatories'));
        } else {
            return redirect()->route(userSide() . '.sales-invoices.index')
                ->with('danger', 'Invalid Sales Order entry..');
        }
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', SalesOrder::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $salesOrders = SalesOrder::find($bulkids);
        foreach ($salesOrders as $so) {
            $so->salesOrderItems()->delete();
            $so->delete();
        }

        return redirect()->route(userSide() . '.sales-orders.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function forceDelete($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $salesOrder, SalesOrder::class);
        foreach ($salesOrder->salesOrderItems() as $so) {
            $so->withTrashed()->forceDelete();
        }
        $salesOrder->forceDelete();

        return redirect()->route(userSide() . '.sales-orders.archives')
                ->with('success', 'Sales Order entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('forece-delete-any', SalesOrder::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $salesOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($salesOrders as $so) {
            $so->salesOrderItems()->forceDelete();
            $so->forceDelete();
        }

        return redirect()->route(userSide() . '.sales-orders.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $so = SalesOrder::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $so, SalesOrder::class);
        $so->withoutEvents(function () use ($so) {
            $so->restore();
        });

        session()->flash('success', 'Sales Order entry has been restored successfully!');

        return redirect()->route(userSide() . '.sales-orders.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', SalesOrder::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $salesOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($salesOrders as $so) {
            $so->salesOrderItems()->restore();
            $so->restore();
        }

        return redirect()->route(userSide() . '.sales-orders.archives')
            ->with('success', 'Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Sales Order sent to client for review',
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
        }

        return redirect()->route(userSide() . '.sales-orders.show', $cipher)->withSuccess('Sales Order Entry has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()->route(userSide() . '.sales-orders.show', $cipher)->withSuccess('Sales Order form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        $this->authorize('update', $order, SalesOrder::class);
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Approved by client',
                'remarks' => 'Sales Order has been marked approved by client',
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'marked approved by client');

            return redirect()->route(userSide() . '.sales-orders.show', $cipher)
            ->withSuccess('Sales Order Entry has been marked approved by client.');
        }
    }

    public function fulfill($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        $this->authorize('update', $order, SalesOrder::class);
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Fulfilled',
                'remarks' => 'Sales Order has been marked as fulfilled',
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'marked as fulfilled');

            return redirect()->route(userSide() . '.sales-orders.show', $cipher)
                ->withSuccess('Sales Order Entry has been marked as fulfilled.');
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route(userSide() . '.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=>'Sales Orders Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $salesOrders = SalesOrder::organizationWide()
            ->onlyTrashed()
            ->whereCategory('sales')
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view(userSide() . '.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view(userSide() . '.inflows.sales-orders.archives', compact('breadcrumbs', 'salesOrders'));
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
            $requiredHeaders = ['SOID', 'Organization', 'Status', 'Customer', 'Amount', 'Date',
            'Item ID', 'Item', 'Description', 'Quantity', 'Unit Cost', 'SubTotal', 'Creator', ];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                session()->flash('danger', 'Invalid file format. Missing headers: ' . implode(', ', $missingHeaders));

                return redirect()->back();
            }

            $order = (new FastExcel())->sheet(1)->import($file, function ($line) {
                $order = SalesOrder::where('code', '=', $line['SOID'])->first();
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
        session()->flash('success', 'Sales Order data has been imported! Existing entries were updated!');

        return redirect()->route(userSide() . '.sales-orders.index');
    }
}
