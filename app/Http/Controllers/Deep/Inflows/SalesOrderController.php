<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Core\OrderController;
use App\Http\Requests\Deep\SalesOrderStoreRequest;
use App\Http\Requests\Deep\SalesOrderUpdateRequest;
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

class SalesOrderController extends OrderController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Sales Orders for ' . $org->name],
        ];
        $search = $request->get('search', '');
        $salesOrders = SalesOrder::organizationWide()
            ->whereCategory('sales')
            ->search($search)
            ->sortable()
            ->latest();

        $salesOrders = setSessionDateRangePaginate($request, 'salesOrders', $salesOrders, 'date');

        if ($request->ajax()) {
            return view('deep.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view('deep.inflows.sales-orders.index', compact('breadcrumbs', 'salesOrders'));
    }

    public function create()
    {
        $this->authorize('create', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Create Sales Order Entry for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        return view('deep.inflows.sales-orders.create', compact('breadcrumbs', 'org', 'customers'));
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
            return redirect()->route('deep.sales-orders.show', vaultin($so->code))
                ->with('success', 'Sales Order entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.sales-orders.index')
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

        return redirect()->route('deep.sales-orders.index')
                ->with('success', 'Sales Order entry deleted!');
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $so = SalesOrder::whereCode(vaultout($cipher))->first();
        $this->authorize('update', $so, SalesOrder::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=> 'Edit Sales Order Entry for ' . $org->name . ' #' . $so->code],
        ];

        $customers = Customer::organizationWide()->get();

        return view('deep.inflows.sales-orders.edit', compact('breadcrumbs', 'org', 'so', 'customers'));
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
            $so->category = 'sales';
            $this->updateOrder($so, $request);
            DB::commit();

            activity()
                    ->performedOn($so)
                    ->useLog('so')
                    ->causedBy(auser()->id)
                    ->log('updated');

            return redirect()->route('deep.sales-orders.show', vaultin($so->code))->with('success', 'Sales Order entry updated!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.sales-orders.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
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
                ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
                ['name'=>   'Sales Order Entry details'],
            ];

            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With sales invoice',
                'Fulfilled'
            ];

            $activities = Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $so->id)
                ->get();

            return view('deep.inflows.sales-orders.show', compact('breadcrumbs', 'org', 'so', 'cipher', 'statuses', 'activities'));
        } else {
            return redirect()->route('deep.invoices.index')
                ->with('danger', 'Invalid Sales Order entry..');
        }
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.sales-orders.index'), 'name'=>'Sales Orders'],
            ['name'=>'Sales Orders Archives for ' . $org->name],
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
            return view('deep.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view('deep.inflows.sales-orders.archives', compact('breadcrumbs', 'salesOrders'));
    }
}
