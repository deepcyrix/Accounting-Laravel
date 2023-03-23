<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Core\OrderController;
use App\Http\Requests\Portal\SalesOrderStoreRequest;
use App\Http\Requests\Portal\SalesOrderUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\SalesOrderStatus;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\MediaFile;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Str;

class JobOrderController extends OrderController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Job Orders for ' . $org->name],
        ];
        $search = $request->get('search', '');
        $jobOrders = SalesOrder::organizationWide()
            ->whereCategory('service')
            ->search($search)
            ->sortable()
            ->latest();

        $jobOrders = setSessionDateRangePaginate($request, 'jobOrders', $jobOrders, 'date');

        if ($request->ajax()) {
            return view(userSide().'.inflows.job-orders.table', compact('jobOrders'));
        }

        return view(userSide().'.inflows.job-orders.index', compact('breadcrumbs', 'jobOrders'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide().'.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Create Job Order Entry for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        return view(userSide().'.inflows.job-orders.create', compact('breadcrumbs', 'org', 'customers'));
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
            $so->category = 'service';
            $this->storeOrder($so, $request);
            DB::commit();
            return redirect()->route(userSide().'.job-orders.show', vaultin($so->code))
                ->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide().'.job-orders.index')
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

        return redirect()->route('portal.job-orders.index')
                ->with('success', 'Job Order entry deleted!');
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $so = SalesOrder::whereCode(vaultout($cipher))->first();
        $this->authorize('update', $so, SalesOrder::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide().'.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Edit Job Order Entry for ' . $org->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();

        return view(userSide().'.inflows.job-orders.edit', compact('breadcrumbs', 'org', 'so', 'customers'));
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

            activity()
                    ->performedOn($so)
                    ->useLog('so')
                    ->causedBy(auser()->id)
                    ->log('updated');

            return redirect()->route(userSide().'.job-orders.show', vaultin($so->code))->with('success', 'Job Order entry updated!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide().'.job-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function removeItem($id)
    {
        $item = SalesOrderItem::find($id);
        $item->delete();

        return response()->json('success');
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $so = SalesOrder::whereCode($decipher)->first();
        $this->authorize('view', $so, SalesOrder::class);
        if ($so && $so->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route(userSide().'.job-orders.index'), 'name'=>'Job Orders'],
                ['name'=>   'Job Order Entry details'],
            ];

            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With service invoice',
                'Served'
            ];

            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view(userSide().'.inflows.job-orders.show', compact('breadcrumbs', 'org', 'so', 'cipher', 'statuses', 'activities'));
        } else {
            return redirect()->route(userSide().'.service-invoices.index')
                ->with('danger', 'Invalid Job Order entry..');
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
        $jobOrders = SalesOrder::find($bulkids);
        foreach ($jobOrders as $so) {
            $so->salesOrderItems()->delete();
            $so->delete();
        }

        return redirect()->route('portal.job-orders.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function submit($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'sent to client for review');
            $orderStatus->status = 'Sent to client';
            $orderStatus->note = 'Job Order sent to client for review';
            $orderStatus->save();
        }

        return redirect()->route(userSide().'.job-orders.show', $cipher)->withSuccess('Job Order Entry has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);
        $this->uploadForm($cipher);
        return redirect()->route(userSide().'.job-orders.show', $cipher)->withSuccess('Job Order form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'marked approved by client');
            $orderStatus->status = 'Approved by client';
            $orderStatus->note = 'Job Order has been marked approved by client';
            $orderStatus->save();
            
            return redirect()->route(userSide().'.job-orders.show', $cipher)
            ->withSuccess('Job Order Entry has been marked approved by client.');
        }
    }

    public function fulfill($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'marked as served');
            $orderStatus->status = 'Served';
            $orderStatus->note = 'Job Order has been marked as served';
            $orderStatus->save();

            return redirect()->route(userSide().'.job-orders.show', $cipher)
                ->withSuccess('Job Order Entry has been marked as served.');
        }
    }
    

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=>'Job Orders Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');
        $jobOrders = SalesOrder::organizationWide()
            ->onlyTrashed()
            ->whereCategory('service')
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.job-orders.table', compact('jobOrders'));
        }

        return view('portal.inflows.job-orders.archives', compact('breadcrumbs', 'jobOrders'));
    }

    public function forceDelete($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete', $salesOrder, SalesOrder::class);
        foreach($salesOrder->salesOrderItems() as $so) {
            $so->withTrashed()->forceDelete();
        }
        $salesOrder->forceDelete();

        return redirect()->route('portal.job-orders.archives')
                ->with('success', 'Job Order entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any', SalesOrder::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $jobOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($jobOrders as $so) {
            $so->salesOrderItems()->forceDelete();
            $so->forceDelete();
        }

        return redirect()->route('portal.job-orders.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $so = SalesOrder::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $so, SalesOrder::class);
        $so->withoutEvents(function () use ($so) {
            $so->restore();
        });

        session()->flash('success', 'Job Order entry has been restored successfully!');

        return redirect()->route('portal.job-orders.archives');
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
        $jobOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($jobOrders as $so) {
            $so->salesOrderItems()->restore();
            $so->restore();
        }

        return redirect()->route('portal.job-orders.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
