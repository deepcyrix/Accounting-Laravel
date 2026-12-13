<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;

class FinancialReportController extends Controller
{
    public function index()
    {
        return view('reports.financial-report.index', [
            'breadcrumbs' => [
                ['name' => 'Reports', 'link' => '#'],
                ['name' => 'Financial Reports'],
            ],
        ]);
    }
}
