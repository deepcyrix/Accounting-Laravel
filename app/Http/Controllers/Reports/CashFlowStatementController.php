<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\FinancialReportGenerateRequest;
use App\Models\Reports\BalanceSheetReportSetting;
use App\Services\Reports\FinancialReportPeriodService;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
use App\Services\Reports\FinancialStatements\CashFlowStatementService;

class CashFlowStatementController extends Controller
{
    public function index(
        FinancialReportGenerateRequest $request,
        FinancialReportPeriodService $periodService,
        BalanceSheetService $balanceSheetService,
        CashFlowStatementService $cashFlowStatementService
    ) {
        $filters = $request->validated();
        $organization = auser()->organization;
        $reportData = $periodService->build($filters);
        $accountOrderOptions = $balanceSheetService->accountOrderOptions(
            $organization->id,
            $reportData['coaLevel']
        );
        $defaultAccountOrder = array_column($accountOrderOptions, 'id');
        $accountOrders = BalanceSheetReportSetting::query()
            ->where('organization_id', $organization->id)
            ->first()
            ?->account_orders ?? [];
        $savedAccountOrder = $accountOrders[(string) $reportData['coaLevel']] ?? [];
        $accountOrder = collect($savedAccountOrder)
            ->map(fn ($accountId) => (int) $accountId)
            ->filter(fn (int $accountId) => in_array($accountId, $defaultAccountOrder, true))
            ->unique()
            ->values()
            ->all();
        $accountOrder = array_merge(
            $accountOrder,
            array_values(array_diff($defaultAccountOrder, $accountOrder))
        );

        return view('reports.financial-statements.cash-flow-statement', [
            'organization' => $organization,
            'filters' => $filters,
            'coaLevels' => range(1, max(1, $balanceSheetService->maxLevel($organization->id))),
            ...$reportData,
            ...$cashFlowStatementService->generate(
                $organization->id,
                $reportData['coaLevel'],
                $reportData['comparisonPeriods'],
                $accountOrder
            ),
        ]);
    }
}
