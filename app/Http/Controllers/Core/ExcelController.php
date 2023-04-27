<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Vendor;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Rap2hpoutre\FastExcel\SheetCollection;

class ExcelController extends Controller
{
    public function generateCustomers()
    {
        $org = auser()->organization;

        // if (session('startdate') && session('enddate')) {
        //     $startdate = session('startdate');
        //     $enddate = session('enddate');
        // } else {
        //     $startdate = Carbon::now()->startOfMonth('m-d-Y');
        //     $enddate = Carbon::now()->endOfMonth('m-d-Y');
        // }

        $customers = Customer::query()->organizationWide();

        $list = collect([]);

        $customers->chunk(1000, function ($customers) use (&$list) {
            foreach ($customers as $record) {
                $record = [
                    'Code' => $record->code ?? '-',
                    'Company' => $record->company_name ?? '-',
                    'First Name' => $record->first_name ?? '-',
                    'Middle Name' => $record->middle_name ?? '-',
                    'Last Name' => $record->last_name ?? '-',
                    'Email' => $record->email ?? '-',
                    'TIN' => $record->tin ?? '-',
                    'Address' => $record->activeAddress()->entry ?? '-',
                    'Organization' => $record->organization->name ?? '-',
                ];
                $list->push($record);
            }
            
        });
        // $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        // $list->push($date);

        return (new FastExcel($list))->download($org->code . '-customers-report.xlsx');
    }

    public function generateVendors()
    {
        $org = auser()->organization;

        // if (session('startdate') && session('enddate')) {
        //     $startdate = session('startdate');
        //     $enddate = session('enddate');
        // } else {
        //     $startdate = Carbon::now()->startOfMonth('m-d-Y');
        //     $enddate = Carbon::now()->endOfMonth('m-d-Y');
        // }

        $vendors = Vendor::query()->organizationWide();

        $list = collect([]);

        $vendors->chunk(1000, function ($vendors) use (&$list) {
            foreach ($vendors as $record) {
                $record = [
                    'Code' => $record->code ?? '-',
                    'Company' => $record->company_name ?? '-',
                    'First Name' => $record->first_name ?? '-',
                    'Middle Name' => $record->middle_name ?? '-',
                    'Last Name' => $record->last_name ?? '-',
                    'Email' => $record->email ?? '-',
                    'TIN' => $record->tin ?? '-',
                    'Address' => $record->activeAddress()->entry ?? '-',
                    'Organization' => $record->organization->name ?? '-',
                ];
                $list->push($record);
            }
            
        });
        // $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        // $list->push($date);

        return (new FastExcel($list))->download($org->code . '-vendors-report.xlsx');
    }
}
