<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Core\OrderController;
use App\Http\Requests\Deep\SalesOrderStoreRequest;
use App\Http\Requests\Deep\SalesOrderUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\SalesOrder;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class JobOrderController extends OrderController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Job Orders for ' . $organization->name],
        ];

        $listedStatus = [
            'Draft',
            'Sent to client',
            'Approved by client',
            'With service invoice',
            'Served',
        ];

        $status = $request->get('status', '');
        $search = $request->get('search', '');
        $jobOrders = SalesOrder::organizationWide()
            ->statusSort($status, $listedStatus)
            ->whereCategory('service')
            ->search($search)
            ->sortable()
            ->latest();

        $jobOrders = setSessionDateRangePaginate($request, 'jobOrders', $jobOrders, 'date');
        $request->session()->put('category', 'service');

        if ($request->ajax()) {
            return view(userSide() . '.inflows.job-orders.table', compact('jobOrders'));
        }

        return view(userSide() . '.inflows.job-orders.index', compact('breadcrumbs', 'jobOrders', 'listedStatus'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide() . '.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Create Job Order Entry for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'job-orders')->get()->sortBy('level');
        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(userSide() . '.inflows.job-orders.create', compact('breadcrumbs', 'organization', 'customers', 'projects', 'signatories'));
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

            return redirect()->route(userSide() . '.job-orders.show', vaultin($so->code))
                ->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide() . '.job-orders.index')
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

        return redirect()->route(userSide() . '.job-orders.index')
                ->with('success', 'Job Order entry deleted!');
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $so = SalesOrder::with('salesOrderItems.itemBreakdowns')->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $so, SalesOrder::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route(userSide() . '.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Edit Job Order Entry for ' . $organization->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(userSide() . '.inflows.job-orders.edit', compact('breadcrumbs', 'organization', 'so', 'customers', 'projects'));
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

            return redirect()->route(userSide() . '.job-orders.show', vaultin($so->code))->with('success', 'Job Order entry updated!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route(userSide() . '.job-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $so = SalesOrder::whereCode($decipher)->first();
        $this->authorize('view', $so, SalesOrder::class);
        if ($so && $so->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route(userSide() . '.job-orders.index'), 'name'=>'Job Orders'],
                ['name'=>   'Job Order Entry details'],
            ];

            if ($so->signatories->count() > 0) {
                $signatories = $so->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'job-orders')->get()->sortBy('level');
            }
            $statuses = listStatuses('job-orders', $so);
            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view(userSide() . '.inflows.job-orders.show', compact('breadcrumbs', 'organization', 'so', 'cipher', 'statuses', 'activities', 'signatories'));
        } else {
            return redirect()->route(userSide() . '.service-invoices.index')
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

        return redirect()->route(userSide() . '.job-orders.index')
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

        return redirect()->route(userSide() . '.job-orders.archives')
                ->with('success', 'Job Order entry deleted!');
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
        $jobOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($jobOrders as $so) {
            $so->salesOrderItems()->forceDelete();
            $so->forceDelete();
        }

        return redirect()->route(userSide() . '.job-orders.archives')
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

        return redirect()->route(userSide() . '.job-orders.archives');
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

        return redirect()->route(userSide() . '.job-orders.archives')
            ->with('success', 'Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Job Order sent to client for review',
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'sent to client for review');
        }

        return redirect()->route(userSide() . '.job-orders.show', $cipher)->withSuccess('Job Order Entry has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()->route(userSide() . '.job-orders.show', $cipher)->withSuccess('Job Order form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        $this->authorize('update', $order, SalesOrder::class);
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Approved by client',
                'remarks' => 'Job Order has been marked approved by client',
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'marked approved by client');

            return redirect()->route(userSide() . '.job-orders.show', $cipher)
            ->withSuccess('Job Order Entry has been marked approved by client.');
        }
    }

    public function fulfill($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        $this->authorize('update', $order, SalesOrder::class);
        if ($order) {
            $status = new StatusFlag([
                'name' => 'Fulfilled',
                'remarks' => 'Job Order has been marked as fulfilled',
            ]);
            $order->statusFlags()->save($status);
            Notification::send($order->creator, new StatusChangedNotification($order));
            tracelog($order, 'marked as fulfilled');

            return redirect()->route(userSide() . '.job-orders.show', $cipher)
                ->withSuccess('Job Order Entry has been marked as served.');
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route(userSide() . '.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=>'Job Orders Archives for ' . $organization->name],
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
            return view(userSide() . '.inflows.job-orders.table', compact('jobOrders'));
        }

        return view(userSide() . '.inflows.job-orders.archives', compact('breadcrumbs', 'jobOrders'));
    }
}
