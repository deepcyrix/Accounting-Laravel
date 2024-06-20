<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use App\Policies\OverpaymentPolicy;
use Illuminate\Http\Request;

class OverpaymentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', OverpaymentPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Overpayments for '.$organization->name],
        ];

        $invoices = Invoice::organizationWide()->whereHas('histories', function ($query) {
            $query->where('credit', '>', 0);
        })->get();

        if ($request->ajax()) {
            return view('reports.overpayments.table', compact('invoices'));
        }

        return view('reports.overpayments.index', compact('organization', 'breadcrumbs', 'invoices'));
    }
}
