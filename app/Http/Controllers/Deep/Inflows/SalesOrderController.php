<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\SalesOrderStoreRequest;
use App\Http\Requests\Deep\SalesOrderUpdateRequest;
use App\Models\Activity;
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
        //$this->authorize('view-any',SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Sales Orders for ' . $org->name],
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
            return view('deep.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view('deep.inflows.sales-orders.index', compact('breadcrumbs', 'salesOrders', 'statuses'));
    }

    public function create()
    {
        //$this->authorize('create', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Create Sales Order Entry for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        // return view('deep.inflows.sales-orders.create', compact('breadcrumbs', 'client', 'customers', 'statuses'));
        return view('deep.inflows.sales-orders.create', compact('breadcrumbs', 'org', 'statuses', 'customers'));
    }

    public function store(SalesOrderStoreRequest $request)
    {
        $isValidJson = Str::isJson($request->so_lines);

        if (!$isValidJson) {
            return redirect()->back()
                ->withDanger('Sales order items contain invalid format.');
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
                ->log('created');

            // return redirect()->route('deep.sales-orders.show', vaultin($so->code))
            //     ->with('success', 'Sales Order entry saved!');
            return redirect()->route('deep.sales-orders.show', vaultin($so->code))->withSuccess('Sales Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.sales-orders.index')
                ->withdanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $salesOrder = SalesOrder::organizationWide()
            ->where('id', $id)->first();

        foreach ($salesOrder->salesOrderItems() as $so) {
            $so->delete();
        }
        $salesOrder->delete();

        activity()
            ->performedOn($salesOrder)
            ->useLog('so')
            ->causedBy(auser()->id)
            ->log('deleted');

        return redirect()->route('deep.sales-orders.index')
                ->withSuccess('Sales Order entry deleted!');
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $so = SalesOrder::whereCode(vaultout($cipher))->first();
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Edit Sales Order Entry for ' . $org->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();
        $statuses = InflowStatus::salesOrderStatus()->get();

        return view('deep.inflows.sales-orders.edit', compact('breadcrumbs', 'org', 'so', 'customers', 'statuses'));
    }

    public function update(SalesOrderUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->so_lines);
        if (!$isValidJson) {
            return redirect()->back()
                ->withDanger('Sales order items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $decipher = vaultout($cipher);
            $so = SalesOrder::organizationWide()->whereCode($decipher)
                ->first();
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

            return redirect()->route('deep.sales-orders.show', $cipher)
                ->withSuccess('Sales Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.sales-orders.index')
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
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
        $so = SalesOrder::whereCode(vaultout($cipher))->first();

        if ($so && $so->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
                ['name'=>   'Sales Order Entry details'],
            ];

            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view('deep.inflows.sales-orders.show', compact('breadcrumbs', 'org', 'so', 'activities'));
        } else {
            return redirect()->route('deep.invoices.index')
                ->withdanger('Invalid Sales Order entry..');
        }
    }

    public function batchDelete(Request $request)
    {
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

        return redirect()->route('deep.sales-orders.index')
            ->withSuccess('Selected entries have been deleted!');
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
                ->log('for printing');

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

        return redirect()->route('deep.sales-orders.show', $cipher)->withSuccess('Invoice Entry has been submitted for printing.');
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
            $so->uuid = $uuid;
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('sales-orders/' . $so->organization->code, $path, 's3');
                $so->attachment = $path;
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

        return redirect()->route('deep.sales-orders.show', $cipher)->withSuccess('Sales Order offline file has been uploaded.');
    }
}
