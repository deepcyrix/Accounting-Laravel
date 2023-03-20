<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\SalesOrderStoreRequest;
use App\Http\Requests\Portal\SalesOrderUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\InflowStatus;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\MediaFile;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Str;

class JobOrderController extends Controller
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
            ->whereCategory('services')
            ->search($search)
            ->sortable()
            ->latest();

        $jobOrders = setSessionDateRangePaginate($request, 'jobOrders', $jobOrders, 'date');

        $statuses = InflowStatus::salesOrderStatus()->get();

        if ($request->ajax()) {
            return view('portal.inflows.job-orders.table', compact('jobOrders'));
        }

        return view('portal.inflows.job-orders.index', compact('breadcrumbs', 'jobOrders', 'statuses'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Create Job Order Entry for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        return view('portal.inflows.job-orders.create', compact('breadcrumbs', 'org', 'statuses', 'customers'));
    }

    public function store(SalesOrderStoreRequest $request)
    {
        $this->authorize('create', SalesOrder::class);
        $isValidJson = Str::isJson($request->so_lines);

        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Job order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $so = new SalesOrder();
            $so->category = 'services';
            $so->organization_id = auser()->active_organization_id;
            $so->date = $request->date;
            $so->amount = $request->total_amount;
            $so->inflow_status_id = $request->inflow_status_id;
            $so->customer_id = $request->customer_id;
            $so->save();

            $orderItems = json_decode($request->so_lines);
            $count = count($orderItems);
            if ($count > 0) {
                foreach ($orderItems as $si) {
                    $soi = new SalesOrderItem();
                    $soi->sales_order_id = $so->id;
                    $soi->item = $si->item;
                    $soi->description = $si->description;
                    $soi->qty = $si->quantity;
                    $soi->unit_cost = $si->unit_cost;
                    $soi->amount = $si->subtotal;
                    $soi->save();
                }
            }
            DB::commit();
            return redirect()->route('portal.job-orders.show', vaultin($so->code))->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.job-orders.index')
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
            ['link'=> route('portal.job-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Edit Job Order Entry for ' . $org->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        return view('portal.inflows.job-orders.edit', compact('breadcrumbs', 'org', 'so', 'customers', 'statuses'));
    }

    public function update(SalesOrderUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->so_lines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Job order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $decipher = vaultout($cipher);
            $so = SalesOrder::organizationWide()
                ->whereCode($decipher)->first();
            $this->authorize('update', $so, SalesOrder::class);
            $so->category = 'services';
            $so->date = $request->date;
            $so->amount = $request->total_amount;
            $so->inflow_status_id = $request->inflow_status_id;
            $so->customer_id = $request->customer_id;
            $so->save();

            $orderItems = json_decode($request->so_lines);
            $count = count($orderItems);
            if ($count > 0) {
                foreach ($orderItems as $si) {
                    $soi = SalesOrderItem::updateOrCreate(
                        ['id'=> $si->id ?? ''], //Where clause conditions here
                        [
                            'sales_order_id' => $so->id,
                            'item'=> $si->item,
                            'description'=> $si->description,
                            'qty'=>$si->quantity,
                            'unit_cost'=> $si->unit_cost,
                            'amount'=> $si->subtotal,
                        ] // Columns that will be updated/created here
                    );
                }
            }
            DB::commit();

            activity()
                    ->performedOn($so)
                    ->useLog('so')
                    ->causedBy(auser()->id)
                    ->log('updated');

            return redirect()->route('portal.job-orders.show', vaultin($so->code))
                ->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.job-orders.index')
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
                ['link'=> route('portal.job-orders.index'), 'name'=>'Job Orders'],
                ['name'=>   'Job Order Entry details'],
            ];

            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view('portal.inflows.job-orders.show', compact('breadcrumbs', 'org', 'so', 'activities'));
        } else {
            return redirect()->route('portal.invoices.index')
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
        $so = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($so) {
            $so->inflow_status_id = 3;
            $so->saveQuietly();
            $so->submitted();
        }

        return redirect()->route('portal.job-orders.show', vaultin($so->code))->withSuccess('Job Order Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'attachment' => 'required|file',
        ]);

        $so = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($so) {
            $uuid = Str::uuid();
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('job-orders/' . $so->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                ]);
                $so->mediaFiles()->save($media);
            }
            $so->uploaded();
        }

        return redirect()->route('portal.job-orders.show', $cipher)->withSuccess('Job Order offline file has been uploaded.');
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
            ->whereCategory('services')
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
