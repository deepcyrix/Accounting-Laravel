<?php

namespace App\Http\Controllers\Core;

use App\Models\Outflows\SalesOrderItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected function storeOrder($order, $request)
    {
        $so->organization_id = auser()->active_organization_id;
        $so->date = $request->date;
        $so->amount = $request->total_amount;
        $so->inflow_status_id = $request->inflow_status_id;
        $so->customer_id = $request->customer_id;
        $so->save();

        $orderItems = json_decode($request->so_lines);
        $count = count($orderItems);
        if($count > 0){
            foreach($orderItems as $si){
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
    }

    protected function updateOrder($order, $request)
    {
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
    }
}
