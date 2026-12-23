<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\FinancialReportGenerateRequest;
use App\Services\Reports\FinancialReportPeriodService;
use App\Services\Reports\FinancialStatements\BalanceSheetService;

class StatementOfChangesInEquityController extends Controller
{
    public function index(
        FinancialReportGenerateRequest $request,
        FinancialReportPeriodService $periodService,
        BalanceSheetService $balanceSheetService
    ) {
        $filters = $request->validated();
        $organization = auser()->organization;

        return view('reports.financial-statements.changes-in-equity', [
            'organization' => $organization,
            'filters' => $filters,
            'coaLevels' => range(1, max(1, $balanceSheetService->maxLevel($organization->id))),
            ...$periodService->build($filters),
        ]);
    }
}
