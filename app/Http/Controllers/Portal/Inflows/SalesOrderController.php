<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Models\MediaFile;
use App\Models\Activity;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\SalesOrderStoreRequest;
use App\Http\Requests\Portal\SalesOrderUpdateRequest;
use App\Models\Customer;
use App\Models\Inflows\InflowStatus;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Str;

class SalesOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any',SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Job Orders for ' . $org->name],
        ];
        $search = $request->get('search', '');
        // $customers = Customer::clientWide()->get();
        $salesOrders = SalesOrder::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $salesOrders = SalesOrder::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('salesOrders', $salesOrders);

        $statuses = InflowStatus::salesOrderStatus()->get();

        if ($request->ajax()) {
            return view('portal.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view('portal.inflows.sales-orders.index', compact('breadcrumbs', 'salesOrders', 'statuses'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.sales-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Create Job Order Entry for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        // return view('portal.inflows.sales-orders.create', compact('breadcrumbs', 'client', 'customers', 'statuses'));
        return view('portal.inflows.sales-orders.create', compact('breadcrumbs', 'org', 'statuses', 'customers'));
    }

    public function store(SalesOrderStoreRequest $request)
    {
        $this->authorize('create',SalesOrder::class);
        $isValidJson = Str::isJson($request->so_lines);

        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Sales order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $so = new SalesOrder();
            $so->organization_id = $org->id;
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
                    // $soi->unit_type = $si->unit_type;
                    $soi->unit_cost = $si->unit_cost;
                    $soi->amount = $si->subtotal;
                    $soi->save();
                }
            }
            DB::commit();

            activity()
                    ->performedOn($so)
                    ->useLog('so')
                    ->causedBy(auser()->id)
                    ->log('submitted');

            // return redirect()->route('portal.sales-orders.show', vaultin($so->code))
            //     ->with('success', 'Job Order entry saved!');
            return redirect()->route('portal.sales-orders.show', vaultin($so->code))
                ->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.sales-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete',$salesOrder,SalesOrder::class);
        foreach ($salesOrder->salesOrderItems() as $so) {
            $so->delete();
        }
        $salesOrder->delete();

        activity()
            ->performedOn($salesOrder)
            ->useLog('so')
            ->causedBy(auser()->id)
            ->log('deleted');

        return redirect()->route('portal.sales-orders.index')
                ->with('success', 'Job Order entry deleted!');
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $so = SalesOrder::whereCode(vaultout($cipher))->first();
        $this->authorize('update',$so,SalesOrder::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.sales-orders.index'), 'name'=>'Job Orders'],
            ['name'=> 'Edit Job Order Entry for ' . $org->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        return view('portal.inflows.sales-orders.edit', compact('breadcrumbs', 'org', 'so', 'customers', 'statuses'));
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
            $org = auser()->organization;
            $decipher = vaultout($cipher);
            $so = SalesOrder::organizationWide()->where('code', $decipher)->first();
            $this->authorize('update',$so,SalesOrder::class);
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

            return redirect()->route('portal.sales-orders.show', vaultin($so->code))
                ->with('success', 'Job Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.sales-orders.index')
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
        $so = SalesOrder::where('code', $decipher)->first();

        $this->authorize('view',$so,SalesOrder::class);

        if ($so && $so->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.sales-orders.index'), 'name'=>'Job Orders'],
                ['name'=>   'Job Order Entry details'],
            ];

            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view('portal.inflows.sales-orders.show', compact('breadcrumbs', 'org', 'so','activities'));
        } else {
            return redirect()->route('portal.invoices.index')
                ->with('danger', 'Invalid Job Order entry..');
        }
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any',SalesOrder::class);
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

            activity()
                ->performedOn($so)
                ->useLog('so')
                ->causedBy(auser()->id)
                ->log('deleted');
        }

        return redirect()->route('portal.sales-orders.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function submit($cipher)
    {
        $so = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($so) {
            $so->inflow_status_id = 3;
            $so->save();

            activity()
                ->performedOn($so)
                ->useLog('so')
                ->causedBy(auser()->id)
                ->log('submitted for printing');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $ca->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($ca));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
        }

        return redirect()->route('portal.sales-orders.show', vaultin($so->code))->withSuccess('Invoice Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'attachment' => 'required|file',
        ]);

        $so = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($so) {
            $so->inflow_status_id = 2;
            $so->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            //$so->uuid = $uuid;
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('sales-orders/' . $so->organization->code, $path, 's3');
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff'
                ]);
                $so->mediaFiles()->save($media);
                //$so->attachment = $path;
            }
            $so->save();

            activity()
                ->performedOn($so)
                ->useLog('so')
                ->causedBy(auser()->id)
                ->log('uploaded');

            // notify approver here
            // $recipient = User::find($request->approver);
            // $details = [
            //     'full_name' => $recipient->full_name,
            //     'code' => $so->code,
            // ];
            // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
            // Notification::send(auser(), new CashAdvanceSubmittedNotification($so));
            // Notification::send($recipient, new CashAdvanceForApprovalNotification($so));
        }

        return redirect()->route('portal.sales-orders.show', $cipher)->withSuccess('Job Order offline file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.sales-orders.index'), 'name'=>'Job Orders'],
            ['name'=>'Job Orders Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $salesOrders = SalesOrder::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view('portal.inflows.sales-orders.archives', compact('breadcrumbs', 'salesOrders'));
    }

    public function forceDelete($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete',$salesOrder,SalesOrder::class);
        foreach ($salesOrder->salesOrderItems() as $so) {
            $so->withTrashed()->forceDelete();
        }
        $salesOrder->forceDelete();

        return redirect()->route('portal.sales-orders.archives')
                ->with('success', 'Job Order entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any',SalesOrder::class);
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

        return redirect()->route('portal.sales-orders.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $this->authorize('restore',SalesOrder::class);
        $so = SalesOrder::organizationWide()->withTrashed()->find($id);
        $so->restore();
        
        activity()
            ->performedOn($so)
            ->useLog('so')
            ->causedBy(auser()->id)
            ->log('restored');

        session()->flash('success', 'Job Order entry has been restored successfully!');

        return redirect()->route('portal.sales-orders.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore',SalesOrder::class);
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

            activity()
                ->performedOn($so)
                ->useLog('so')
                ->causedBy(auser()->id)
                ->log('restored');
        }

        return redirect()->route('portal.sales-orders.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
