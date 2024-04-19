<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CashflowSummaryController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Summary Report for ' . $organization->name],
        ];

        return view('reports.cashflow-summary.index', compact('organization', 'breadcrumbs'));
    }

}
