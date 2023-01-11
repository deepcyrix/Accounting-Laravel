<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\InvoiceIncStoreRequest;
//use App\Models\Address;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\InvoicePeriod;
use App\Models\Project;
use App\Models\Inflows\ServiceItem;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Str;

class InvoiceIncController extends Controller
{
    public function create()
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.invoices.index'), 'name'=>'Invoices'],
            ['name'=> 'Create VAT Inclusive Invoice for ' . $org->name],
        ];

        $invoicePeriods = InvoicePeriod::all();
        $num = Invoice::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
        $invoiceNum = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        $projects = Project::organizationWide()->get();
        $serviceItems = ServiceItem::organizationWide()->incVat()->get();
        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();

        return view('portal.inflows.invoices.createInc', 
        compact('breadcrumbs', 'org', 'customers', 'serviceItems', 'invoicePeriods', 
        'invoiceNum', 'projects'));
    }

}
