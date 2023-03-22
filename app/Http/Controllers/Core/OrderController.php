<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Inflows\SalesOrderStatus;
use App\Models\MediaFile;
use DB;
use Illuminate\Http\Request;
use Str;

class OrderController extends Controller
{
    protected function storeOrder($order, $request)
    {
        $order->organization_id = auser()->active_organization_id;
        $order->creator_id = auser()->id;
        $order->date = $request->date;
        $order->amount = $request->total_amount;
        $order->customer_id = $request->customer_id;
        $order->save();

        $orderStatus = new SalesOrderStatus();
        $orderStatus->sales_order_id = $order->id;
        if($request->status == 'draft'){
            tracelog($order, 'drafted');
            $orderStatus->status = 'Draft';
            $orderStatus->note = 'Sales Order draft created';
        } else {
            tracelog($order, 'sent to client for review');
            $orderStatus->status = 'Sent to client';
            $orderStatus->note = 'Sales Order sent to client for review';
        }
        $orderStatus->save();

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if($count > 0){
            foreach($orderItems as $si){
                $soi = new SalesOrderItem();
                $soi->sales_order_id = $order->id;
                $soi->item = $si->item;
                $soi->description = $si->description;
                $soi->qty = $si->quantity;
                $soi->unit_cost = $si->unit_cost;
                $soi->amount = $si->subtotal;
                $soi->save();
            }
        }
    }

    protected function updateOrder($order, $request)
    {
        $order->date = $request->date;
        $order->amount = $request->total_amount;
        $order->customer_id = $request->customer_id;
        $order->save();

        $orderStatus = new SalesOrderStatus();
        $orderStatus->sales_order_id = $order->id;
        if($request->status == 'draft'){
            tracelog($order, 'draft updated');
            $orderStatus->status = 'Draft';
            $orderStatus->note = 'Sales Order draft updated';
        } else {
            tracelog($order, 'sent to client for review');
            $orderStatus->status = 'Sent to client';
            $orderStatus->note = 'Sales Order sent to client for review';
        }
        $orderStatus->save();

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if ($count > 0) {
            foreach ($orderItems as $si) {
                $soi = SalesOrderItem::updateOrCreate(
                    ['id'=> $si->id ?? ''], //Where clause conditions here
                    [
                        'sales_order_id' => $order->id,
                        'item'=> $si->item,
                        'description'=> $si->description,
                        'qty'=>$si->quantity,
                        'unit_cost'=> $si->unit_cost,
                        'amount'=> $si->subtotal,
                    ] // Columns that will be updated/created here
                );
            }
        }
    }

    protected function uploadForm($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $uuid = Str::uuid();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('sales-orders/' . $order->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                ]);
                $order->attachments()->save($media);
            }
            tracelog($order, 'uploaded form file');
        }
    }

    public function removeItem($id)
    {
        $item = SalesOrderItem::find($id);
        $item->delete();
        return response()->json('success');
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

        return redirect()->route(userSide().'.sales-orders.index')
            ->with('success', 'Selected entries have been deleted!');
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

        return redirect()->route(userSide().'.sales-orders.archives')
                ->with('success', 'Sales Order entry deleted!');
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
        $salesOrders = SalesOrder::withTrashed()->find($bulkids);
        foreach ($salesOrders as $so) {
            $so->salesOrderItems()->forceDelete();
            $so->forceDelete();
        }

        return redirect()->route(userSide().'.sales-orders.archives')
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

        return redirect()->route(userSide().'.sales-orders.archives');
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

        return redirect()->route(userSide().'.sales-orders.archives')
            ->with('success', 'Selected entries have been restored!');
    }

    public function submit($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'sent to client for review');
            $orderStatus->status = 'Sent to client';
            $orderStatus->note = 'Sales Order sent to client for review';
            $orderStatus->save();
        }

        return redirect()->route(userSide().'.sales-orders.show', $cipher)->withSuccess('Sales Order Entry has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);
        $this->uploadForm($cipher);
        return redirect()->route(userSide().'.sales-orders.show', $cipher)->withSuccess('Sales Order form file has been uploaded.');
    }

    public function approve($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'marked approved by client');
            $orderStatus->status = 'Approved by client';
            $orderStatus->note = 'Sales Order has been marked approved by client';
            $orderStatus->save();
            
            return redirect()->route(userSide().'.sales-orders.show', $cipher)
            ->withSuccess('Sales Order Entry has been marked approved by client.');
        }
    }

    public function fulfill($cipher)
    {
        $order = SalesOrder::whereCode(vaultout($cipher))->firstOrFail();
        if ($order) {
            $orderStatus = new SalesOrderStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'marked as fulfilled');
            $orderStatus->status = 'Fulfilled';
            $orderStatus->note = 'Sales Order has been marked as fulfilled';
            $orderStatus->save();

            return redirect()->route(userSide().'.sales-orders.show', $cipher)
                ->withSuccess('Sales Order Entry has been marked as fulfilled.');
        }
    }
}
