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
                    'Status' => $so->inflowStatus->name ?? '-',
                    'Customer' => ucwords($so->customer->name) ?? '-',
                    'Amount' => monefy($so->amount),
                    'Date'=> date('Y-m-d', strtotime($so->date)),
                    'Item'=> $item->item ?? '-',
                    'Description'=> $item->description ?? '-',
                    'Quantity'=> $item->qty ?? '-',
                    'Unit Cost'=> $item->unit_cost ?? '-',
                    'SubTotal'=> $item->amount,
                ];
                // dd($records);
                $list->push($records);
            }
        }
        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($org->code . '-sales-report.xlsx');
    }   

    public function generateInvoices()
    {
        $org = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth('m-d-Y');
            $enddate = Carbon::now()->endOfMonth('m-d-Y');
        }

        $invoices = session('invoices');

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = '2019-01-01';
            $enddate = '2022-12-01';
        }

        $list = collect([]);

        // $invoices->setCollection($invoices->groupBy(function ($record) {
        //     return Carbon::parse($record->created_at)->format('Y-m-d');
        // }));

        //dd($invoices);
        foreach ($invoices as $record) {
            // $records = $record->invoiceItems;
            // $records->setCollection($record->invoiceItems->groupBy(function ($record) {
            //     return Carbon::parse($record->invoice_id)->format('Y-m-d');
            // }));
            //dd($record->invoiceItems->groupBy('invoice_id'));
            foreach($record->invoiceItems as $row){
                $records = [
                    'INVID' => $record->code,
                    'Status' => $record->status,
                    'Customer' => ucwords($record->customer->name),
                    'Amount' => monefy($record->total),
                    'Invoice Date'=>  date('Y-m-d', strtotime($record->inv_date)) ,
                    'Due Date'=> date('Y-m-d', strtotime($record->due_date)) ?? '-',
                    'Item' => $row->item ?? $row->serviceItem->name,
                    'Description'=> $row->description ?? $row->serviceItem->description,
                    'Quantity'=> $row->qty ?? '-',
                    'Unit Cost'=> $row->unit_cost ?? $row->serviceItem->amount,
                    'SubTotal'=> $row->subtotal,
                    'Type' => $record->type
                ];
                $list->push($records);
            }
            // foreach ($so->salesOrderItems as $item) {
            //     $records = [
            //         'SOID' => $so->code,
            //         'Status' => $so->inflowStatus->name,
            //         'Customer' => ucwords($so->customer->name),
            //         'Amount' => monefy($so->amount),
            //         'Date'=> date('Y-m-d', strtotime($so->date)),
            //         'Item'=> $item->item ?? '-',
            //         'Description'=> $item->description ?? '-',
            //         'Quantity'=> $item->qty ?? '-',
            //         'Unit Cost'=> $item->unit_cost ?? '-',
            //         'SubTotal'=> $item->amount,
            //     ];
            //     // dd($records);
            //     $list->push($records);
            // }
        }
        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($org->code . '-invoices-report.xlsx');
    }   
}
