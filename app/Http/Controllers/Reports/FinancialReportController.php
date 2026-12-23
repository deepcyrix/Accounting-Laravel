<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\FinancialReportGenerateRequest;
use Illuminate\Support\Arr;

class FinancialReportController extends Controller
{
    private const REPORT_ROUTES = [
        'balance-sheet' => 'portal.financial-reports.balance-sheet',
        'income-statement' => 'portal.financial-reports.income-statement',
        'statement-of-cash-flows' => 'portal.financial-reports.statement-of-cash-flows',
        'statement-of-changes-in-equity' => 'portal.financial-reports.statement-of-changes-in-equity',
    ];

    public function index(FinancialReportGenerateRequest $request)
    {
        $filters = $request->validated();

        return redirect()->route(
            self::REPORT_ROUTES[$filters['report']],
            Arr::only($filters, ['period', 'year', 'quarter', 'month', 'compare_periods', 'coa_level'])
        );
    }
}
