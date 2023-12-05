<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OverpaymentController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Overpayments for ' . $organization->name],
        ];

        $invoices = Invoice::whereHas('histories', function ($query) {
            $query->where('credit', '>', 0);
        })->get();

        if ($request->ajax()) {
            return view(userside(). '.reports.overpayments.table', compact('invoices'));
        }

        return view(userside(). '.reports.overpayments.index', compact('organization', 'breadcrumbs', 'invoices'));
    }
}
