<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\MediaFile;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Support\Facades\Notification;
use Str;

class OrderController extends Controller
{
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

        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => 'Sales Order draft created',
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'drafted');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Sales Order sent to client for review',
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
            'item' => 'required|string',
        ]);
        $order->date = $request->date;
        $order->amount = $request->total_amount;
        $order->customer_id = $request->customer_id;
        $order->project_id = $request->project_id;
        $order->save();

        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => 'Sales Order draft updated',
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Sales Order sent to client for review',
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'sent to client for review');
        }

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if ($count > 0) {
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
                    ] // Columns that will be updated/created here
                );
                $existingIds = [];
                foreach ($si->breakdowns as $brk) {
                    $bri = OrderItemBreakdown::updateOrCreate(
                        ['id' => $brk->id ?? ''],
                        [
                            'sales_order_item_id' => $soi->id,
                            'description' => $brk->brk_desc,
                            'qty' => $brk->brk_qty,
                        ]
                    );
                    $existingIds[] = $bri->id;
                }
                OrderItemBreakdown::where('sales_order_item_id', $soi->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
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
                    'creator_id' => auser()->id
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
}
