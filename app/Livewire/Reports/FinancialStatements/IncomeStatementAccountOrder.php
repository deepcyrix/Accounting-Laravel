<?php

namespace App\Livewire\Reports\FinancialStatements;

use App\Models\Reports\IncomeStatementReportSetting;
use App\Services\Reports\FinancialStatements\IncomeStatementService;

class IncomeStatementAccountOrder extends FinancialStatementAccountOrder
{
    protected function accountOrderOptions(int $organizationId, int $coaLevel): array
    {
        return app(IncomeStatementService::class)->accountOrderOptions($organizationId, $coaLevel);
    }

    protected function settingModelClass(): string
    {
        return IncomeStatementReportSetting::class;
    }

    protected function statementLabel(): string
    {
        return 'Income Statement';
    }
}
