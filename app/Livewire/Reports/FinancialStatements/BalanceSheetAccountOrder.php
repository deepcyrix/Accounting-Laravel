<?php

namespace App\Livewire\Reports\FinancialStatements;

use App\Models\Reports\BalanceSheetReportSetting;
use App\Services\Reports\FinancialStatements\BalanceSheetService;

class BalanceSheetAccountOrder extends FinancialStatementAccountOrder
{
    protected function accountOrderOptions(int $organizationId, int $coaLevel): array
    {
        return app(BalanceSheetService::class)->accountOrderOptions($organizationId, $coaLevel);
    }

    protected function settingModelClass(): string
    {
        return BalanceSheetReportSetting::class;
    }

    protected function statementLabel(): string
    {
        return 'Balance Sheet';
    }
}
