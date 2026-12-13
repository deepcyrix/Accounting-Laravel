<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;

class StatementOfChangesInEquityController extends Controller
{
    public function index()
    {
        $reportDate = now()->subMonthNoOverflow()->endOfMonth();
        $priorYearDate = $reportDate->copy()->subYear();

        return view('reports.financial-statements.changes-in-equity', [
            'organization' => auser()->organization,
            'startDate' => $reportDate->copy()->startOfYear(),
            'reportDate' => $reportDate,
            'priorYearStartDate' => $priorYearDate->copy()->startOfYear(),
            'priorYearDate' => $priorYearDate,
        ]);
    }
}
