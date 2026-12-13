<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;

class BalanceSheetReportController extends Controller
{
    public function index()
    {
        $reportDate = now()->subMonthNoOverflow()->endOfMonth();

        return view('reports.financial-statements.balance-sheet', [
            'organization' => auser()->organization,
            'reportDate' => $reportDate,
            'priorYearDate' => $reportDate->copy()->subYear(),
        ]);
    }
}
