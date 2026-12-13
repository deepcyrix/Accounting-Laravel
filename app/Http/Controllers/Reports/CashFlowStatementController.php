<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;

class CashFlowStatementController extends Controller
{
    public function index()
    {
        $reportDate = now()->subMonthNoOverflow()->endOfMonth();
        $priorYearDate = $reportDate->copy()->subYear();

        return view('reports.financial-statements.cash-flow-statement', [
            'organization' => auser()->organization,
            'startDate' => $reportDate->copy()->startOfYear(),
            'reportDate' => $reportDate,
            'priorYearStartDate' => $priorYearDate->copy()->startOfYear(),
            'priorYearDate' => $priorYearDate,
        ]);
    }
}
