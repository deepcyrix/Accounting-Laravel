<?php

namespace App\Services\Reports\FinancialStatements;

class CashFlowStatementService
{
    public function __construct(
        private readonly BalanceSheetService $balanceSheetService
    ) {}

    public function generate(int $organizationId, int $coaLevel, array $periods, array $accountOrder = []): array
    {
        $balanceSheet = $this->balanceSheetService->generate(
            $organizationId,
            $coaLevel,
            $periods,
            $accountOrder
        );
        $changePeriods = [];

        for ($index = 0; $index < count($periods) - 1; $index++) {
            $changePeriods[] = [
                'label' => 'Change '.$periods[$index]['label'].' vs '.$periods[$index + 1]['label'],
            ];
        }

        $sections = [];

        foreach ($balanceSheet['balanceSheetSections'] as $sectionKey => $rows) {
            $sections[$sectionKey] = array_map(
                fn (array $row) => $this->withChanges($row),
                $rows
            );
        }

        $sectionTotals = [];

        foreach ($balanceSheet['balanceSheetSectionTotals'] as $sectionKey => $balances) {
            $sectionTotals[$sectionKey] = $this->withChanges(['balances' => $balances]);
        }

        $totals = [];

        foreach ($balanceSheet['balanceSheetTotals'] as $totalKey => $balances) {
            $totals[$totalKey] = $this->withChanges(['balances' => $balances]);
        }

        return [
            'cashFlowSections' => $sections,
            'cashFlowSectionTotals' => $sectionTotals,
            'cashFlowTotals' => $totals,
            'cashFlowComparisonPeriods' => $changePeriods,
            'hasCashFlowAccounts' => $balanceSheet['hasBalanceSheetAccounts'],
        ];
    }

    private function withChanges(array $row): array
    {
        $changes = [];

        for ($index = 0; $index < count($row['balances']) - 1; $index++) {
            $changes[$index] = round(
                (float) ($row['balances'][$index] ?? 0)
                    - (float) ($row['balances'][$index + 1] ?? 0),
                2
            );
        }

        $row['changes'] = $changes;

        return $row;
    }
}
