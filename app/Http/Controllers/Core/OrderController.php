<?php

namespace App\Http\Controllers\Core;

use App\Models\Inflows\SalesOrderItem;
use App\Models\Inflows\SalesOrderStatus;
use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;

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
            tracelog($order, 'updated draft');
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
}
