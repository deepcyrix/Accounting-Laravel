<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Rap2hpoutre\FastExcel\SheetCollection;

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

    //Variant 2 is exporting of invoices under one sheet
    public function generateInvoicesVariantTwo()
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
                    'Type' => $record->type,
                    'Breakdown' => '',
                    'Breakdown Quantity'=> '',
                    'Downpayment'=> '',
                    'Percentage'=>'',
                    'Downpayment Amount'=> ''
                ];
                $list->push($records);
                foreach($row->itemBreakdowns as $ib){
                    $record_ib = [
                        'Breakdown' => $ib->description,
                        'Breakdown Quantity'=> $ib->qty
                    ];
                    $records = array_merge($records,$record_ib);
                    $list->push($records);
                    //$list->put('Breakdown',$dw->description);
                }
                //$list->push($records);
            }
            foreach($record->downpayments as $down){
                $record_dw = [
                    'Downpayment'=> $down->description,
                    'Percentage' => $down->amt_percentage,
                    'Downpayment Amount' => $down->amount
                ];
                $records = array_merge($records,$record_dw);
                $list->push($records);
            }
        }
        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        //dd($list);
        return (new FastExcel($list))->download($org->code . '-invoices-report.xlsx');
    }

    //related models are seperate by sheets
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
        $list2 = collect([]);
        $list3 = collect([]);
        //dd($invoices);
        foreach ($invoices as $record) {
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
                    'Type' => $record->type,
                    'Breakdown' => '',
                    'Breakdown Quantity'=> '',
                ];
                $list->push($records);
                foreach($row->itemBreakdowns as $ib){
                    $record_ib = [
                        'Breakdown' => $ib->description,
                        'Breakdown Quantity'=> $ib->qty
                    ];
                    $records = array_merge($records,$record_ib);
                    $list2->push($records);
                    //$list->put('Breakdown',$dw->description);
                }
                //$list->push($records);
            }
            foreach($record->downpayments as $down){
                $record_dw = [
                    'INVID' => $record->code,
                    'Status' => $record->status,
                    'Customer' => ucwords($record->customer->name),
                    'Amount' => monefy($record->total),
                    'Invoice Date'=>  date('Y-m-d', strtotime($record->inv_date)) ,
                    'Due Date'=> date('Y-m-d', strtotime($record->due_date)) ?? '-',
                    'Downpayment'=> $down->description,
                    'Percentage' => $down->amt_percentage,
                    'Downpayment Amount' => $down->amount
                ];
                // $records = array_merge($records,$record_dw);
                $list3->push($record_dw);
            }
        }
        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        $sheets = new SheetCollection([
            'Invoice and Items' => $list,
            'Breakdowns' => $list2,
            'Downpayment'=> $list3
        ]);

        //dd($list);
        return (new FastExcel($sheets))->download($org->code . '-invoices-report.xlsx');
    }
    
    public function generateReceipts()
    {
        $org = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth('m-d-Y');
            $enddate = Carbon::now()->endOfMonth('m-d-Y');
        }

        $receipts = session('receipts');

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = '2019-01-01';
            $enddate = '2022-12-01';
        }

        $list = collect([]);
        foreach($receipts as $record){
            $records = [
                'ARID' => $record->code ?? '-',
                'Received From' => $record->received_from ?? '-',
                'Bank'=> $record->bank->name ?? '-',
                'Receiver'=> $record->receiver ?? '-',
                'Amount' => $record->amount ?? '-',
                'Reference' => $record->reference ?? '-',
                'Purpose' => $record->purpose ?? '-',
                'Received Date' => date('Y-m-d', strtotime($record->received_date))
            ];
            $list->push($records);
        }

        $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        $list->push($date);

        //dd($list);
        return (new FastExcel($list))->download($org->code . '-receipts-report.xlsx');
    }
}
