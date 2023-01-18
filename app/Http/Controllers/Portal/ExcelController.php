<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;

class ExcelController extends Controller
{
    public function generateSalesOrders()
    {
        $org = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth('m-d-Y');
            $enddate = Carbon::now()->endOfMonth('m-d-Y');
        }

        $salesOrders = session('salesOrders');

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = '2019-01-01';
            $enddate = '2022-12-01';
        }

        $list = collect([]);
        foreach ($salesOrders as $so) {
            foreach ($so->salesOrderItems as $item) {
                $records = [
                    'SOID' => $so->code,
                    'Status' => $so->inflowStatus->name,
                    'Customer' => ucwords($so->customer->name),
                    'Amount' => monefy($so->amount),
                    'Date'=> date('Y-m-d', strtotime($so->date)),
                    'Item'=> $item->item,
                    'Description'=> $item->description,
                    'Quantity'=> $item->qty ?? '-',
                    'Unit Cost'=> $item->unit_cost ?? '-',
                    'Amount'=> $item->amount,
                ];
                // dd($records);
                $list->push($records);
            }
        }
        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($org->code . '-sales-report.xlsx');
    }   
}
