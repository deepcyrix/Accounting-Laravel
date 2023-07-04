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
                                'Code' => $customer->code ?? null,
                                'Company' => $customer->company_name ?? null,
                                'First Name' => $customer->first_name ?? null,
                                'Middle Name' => $customer->middle_name ?? null,
                                'Last Name' => $customer->last_name ?? null,
                                'Email' => $customer->email ?? null,
                                'Contact Num' => $customer->contact_num ?? null,
                                'TIN' => $customer->tin ?? null,
                                'Address ID' => $record->id ?? null,
                                'Address Type' => $record->type ?? null,
                                'Line 1' => $record->line ?? null,
                                'Line 2' => $record->line2 ?? null,
                                'City' => $record->city ?? null,
                                'Region' => $record->region ?? null,
                                'Country' => $record->country ?? null,
                                'Zip' => $record->zip ?? null,
                                'Default' => $record->is_active == 1 ? 'yes' : 'no',
                                // 'Address' => $record->activeAddress()->entry ?? null,
                                'Organization' => $customer->organization->name ?? null,
                            ];
                            $list->push($record1);
                        }
                    }
                    else{
                        $record1 = [
                            'Code' => $customer->code ?? null,
                            'Company' => $customer->company_name ?? null,
                            'First Name' => $customer->first_name ?? null,
                            'Middle Name' => $customer->middle_name ?? null,
                            'Last Name' => $customer->last_name ?? null,
                            'Email' => $customer->email ?? null,
                            'Contact Num' => $customer->contact_num ?? null,
                            'TIN' => $customer->tin ?? null,
                            'Address ID'  => $customer->activeAddress()->id ?? null,
                            'Address Type' => $customer->activeAddress()->type ?? null,
                            'Line 1' => $customer->activeAddress()->line ?? null,
                            'Line 2' => $customer->activeAddress()->line2 ?? null,
                            'City' => $customer->activeAddress()->city ?? null,
                            'Region' => $customer->activeAddress()->region ?? null,
                            'Country' => $customer->activeAddress()->country ?? null,
                            'Zip' => $customer->activeAddress()->zip ?? null,
                            'Default' => 'no',
                            // 'Address' => $record->activeAddress()->entry ?? null,
                            'Organization' => $customer->organization->name ?? null,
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

            foreach($vendors as $vendor){
                if($vendor->addresses()->count() !== 0){
                    foreach($vendor->addresses()->get() as $record){
                        $record1 = [
                            'Vendor Code' => $vendor->code ?? null,
                            'Company' => $vendor->company_name ?? null,
                            'First Name' => $vendor->first_name ?? null,
                            'Middle Name' => $vendor->middle_name ?? null,
                            'Last Name' => $vendor->last_name ?? null,
                            'Email' => $vendor->email ?? null,
                            'Contact Num' => $vendor->contact_num ?? null,
                            'TIN' => $vendor->tin ?? null,
                            'Address ID' => $record->id ?? null,
                            'Address Type' => $record->type ?? null,
                            'Line 1' => $record->line ?? null,
                            'Line 2' => $record->line2 ?? null,
                            'City' => $record->city ?? null,
                            'Region' => $record->region ?? null,
                            'Country' => $record->country ?? null,
                            'Zip' => $record->zip ?? null,
                            'Default' => $record->is_active == 1 ? 'yes' : 'no',
                            // 'Address' => $record->activeAddress()->entry ?? null,
                            'Organization' => $vendor->organization->name ?? null,
                        ];
                        $list->push($record1);
                    }
                }
                else{
                    $record1 = [
                        'Vendor Code' => $vendor->code ?? null,
                        'Company' => $vendor->company_name ?? null,
                        'First Name' => $vendor->first_name ?? null,
                        'Middle Name' => $vendor->middle_name ?? null,
                        'Last Name' => $vendor->last_name ?? null,
                        'Email' => $vendor->email ?? null,
                        'Contact Num' => $vendor->contact_num ?? null,
                        'TIN' => $vendor->tin ?? null,
                        'Address ID'  => $vendor->activeAddress()->id ?? null,
                        'Address Type' => $vendor->activeAddress()->type ?? null,
                        'Line 1' => $vendor->activeAddress()->line ?? null,
                        'Line 2' => $vendor->activeAddress()->line2 ?? null,
                        'City' => $vendor->activeAddress()->city ?? null,
                        'Region' => $vendor->activeAddress()->region ?? null,
                        'Country' => $vendor->activeAddress()->country ?? null,
                        'Zip' => $vendor->activeAddress()->zip ?? null,
                        'Default' => 'no',
                        // 'Address' => $record->activeAddress()->entry ?? null,
                        'Organization' => $vendor->organization->name ?? null,
                    ];
                    $list->push($record1);
                }
                
                
            }
        });
        // $date = ['Period', date('m-d-Y', strtotime($startdate)), date('m-d-Y', strtotime($enddate))];
        // $list->push($date);

        return (new FastExcel($list))->download($org->code . '-vendors-report.xlsx');
    }
}
