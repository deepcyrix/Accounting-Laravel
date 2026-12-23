<?php

use App\Services\Reports\FinancialStatements\BalanceSheetService;
use App\Services\Reports\FinancialStatements\CashFlowStatementService;
use Tests\TestCase;

uses(TestCase::class);

it('reuses Balance Sheet COAs and calculates changes against the next older period', function () {
    $periods = [
        ['label' => '2025'],
        ['label' => '2024'],
        ['label' => '2023'],
    ];
    $balanceSheet = Mockery::mock(BalanceSheetService::class);
    $balanceSheet->shouldReceive('generate')
        ->once()
        ->with(12, 2, $periods, [22])
        ->andReturn([
            'balanceSheetSections' => [
                'assets' => [
                    ['label' => 'Current Assets', 'is_main' => true, 'indent' => 0, 'balances' => [250.0, 210.0, 190.0]],
                    ['label' => 'Cash', 'is_main' => false, 'indent' => 1, 'balances' => [200.0, 180.0, 160.0]],
                ],
                'liabilities' => [
                    ['label' => 'Accounts Payable', 'is_main' => true, 'balances' => [150.0, 130.0, 120.0]],
                ],
                'equity' => [
                    ['label' => 'Equity', 'is_main' => true, 'balances' => [100.0, 80.0, 70.0]],
                ],
            ],
            'balanceSheetSectionTotals' => [
                'assets' => [250.0, 210.0, 190.0],
                'liabilities' => [150.0, 130.0, 120.0],
                'equity' => [100.0, 80.0, 70.0],
            ],
            'balanceSheetTotals' => [
                'assets' => [250.0, 210.0, 190.0],
                'liabilities_and_equity' => [250.0, 210.0, 190.0],
            ],
            'hasBalanceSheetAccounts' => true,
        ]);

    $result = (new CashFlowStatementService($balanceSheet))->generate(12, 2, $periods, [22]);

    expect($result['cashFlowComparisonPeriods'])->toBe([
        ['label' => 'Change 2025 vs 2024'],
        ['label' => 'Change 2024 vs 2023'],
    ])
        ->and($result['cashFlowSections']['assets'][0]['balances'])->toBe([250.0, 210.0, 190.0])
        ->and($result['cashFlowSections']['assets'][0]['changes'])->toBe([40.0, 20.0])
        ->and($result['cashFlowSections']['assets'][1]['changes'])->toBe([20.0, 20.0])
        ->and($result['cashFlowSectionTotals']['assets']['changes'])->toBe([40.0, 20.0])
        ->and($result['cashFlowTotals']['liabilities_and_equity']['changes'])->toBe([40.0, 20.0])
        ->and($result['hasCashFlowAccounts'])->toBeTrue();

    $html = view('reports.financial-statements._cash-flow-statement-table', [
        'comparisonPeriods' => $periods,
        'coaLevel' => 2,
        ...$result,
    ])->render();
    $document = new DOMDocument;
    $document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $cashRow = $xpath->query('//tr[td[1][normalize-space(.)="Cash"]]')->item(0);
    $cashCells = array_map(
        fn ($cell) => trim($cell->textContent),
        iterator_to_array($xpath->query('./td', $cashRow))
    );

    expect($html)->toContain('Change 2025 vs 2024')
        ->not->toContain('CASH FLOWS FROM OPERATING ACTIVITIES')
        ->and($cashCells)->toBe(['Cash', '200', '180', '160', '20', '20']);
});
