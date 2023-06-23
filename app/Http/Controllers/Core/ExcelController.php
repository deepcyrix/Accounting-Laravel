<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Vendor;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;

class ExcelController extends Controller
{
    public function generateCustomers()
    {
        $org = auser()->organization;

        $customers = Customer::query()->organizationWide();

        $list = collect([]);
        $customers->chunk(1000, function ($customers) use (&$list) {
                foreach($customers as $customer){
                    if($customer->addresses()->count() !== 0){
                        foreach($customer->addresses()->get() as $record){
                            $record1 = [
                                'Code' => $customer->code ?? '-',
                                'Company' => $customer->company_name ?? '-',
                                'First Name' => $customer->first_name ?? '-',
                                'Middle Name' => $customer->middle_name ?? '-',
                                'Last Name' => $customer->last_name ?? '-',
                                'Email' => $customer->email ?? '-',
                                'TIN' => $customer->tin ?? '-',
                                'Address ID' => $record->id ?? '-',
                                'Address Type' => $record->type ?? '-',
                                'Line 1' => $record->line ?? '-',
                                'Line 2' => $record->line2 ?? '-',
                                'City' => $record->city ?? '-',
                                'Region' => $record->region ?? '-',
                                'Country' => $record->country ?? '-',
                                'Zip' => $record->zip ?? '-',
                                'Default' => $record->is_active == 1 ? 'yes' : 'no',
                                // 'Address' => $record->activeAddress()->entry ?? '-',
                                'Organization' => $customer->organization->name ?? '-',
                            ];
                            $list->push($record1);
                        }
                    }
                    else{
                        $record1 = [
                            'Code' => $customer->code ?? '-',
                            'Company' => $customer->company_name ?? '-',
                            'First Name' => $customer->first_name ?? '-',
                            'Middle Name' => $customer->middle_name ?? '-',
                            'Last Name' => $customer->last_name ?? '-',
                            'Email' => $customer->email ?? '-',
                            'TIN' => $customer->tin ?? '-',
                            'Address ID'  => $customer->activeAddress()->id ?? '-',
                            'Address Type' => $customer->activeAddress()->type ?? '-',
                            'Line 1' => $customer->activeAddress()->line ?? '-',
                            'Line 2' => $customer->activeAddress()->line2 ?? '-',
                            'City' => $customer->activeAddress()->city ?? '-',
                            'Region' => $customer->activeAddress()->region ?? '-',
                            'Country' => $customer->activeAddress()->country ?? '-',
                            'Zip' => $customer->activeAddress()->zip ?? '-',
                            'Default' => 'no',
                            // 'Address' => $record->activeAddress()->entry ?? '-',
                            'Organization' => $customer->organization->name ?? '-',
                        ];
                        $list->push($record1);
                    }
                    
                    
                }
        });
        // $sheets = new SheetCollection([
        //     'Customers' => $list,
        //     'Addresses' => $list2,
        // ]);
        // return (new FastExcel($sheets))->download($org->code . '-customers-report.xlsx');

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
