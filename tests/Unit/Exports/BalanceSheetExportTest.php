<?php

use App\Exports\Reports\FinancialStatements\BalanceSheetExport;
use App\Services\Reports\FinancialStatements\BalanceSheetService;
use Carbon\CarbonImmutable;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

uses(TestCase::class);

function balanceSheetExportTestData(): array
{
    $report = app(BalanceSheetService::class)->buildSections(
        collect([
            ['id' => 1, 'parent_id' => null, 'slug_name' => 'assets', 'label_name' => 'Assets', 'account_code' => '1000'],
            ['id' => 2, 'parent_id' => 1, 'slug_name' => 'current-assets', 'label_name' => 'Current Assets Sample', 'account_code' => '1100'],
            ['id' => 3, 'parent_id' => 2, 'slug_name' => 'cash', 'label_name' => 'Cash and Cash Equivalents', 'account_code' => '1110'],
            ['id' => 4, 'parent_id' => 3, 'slug_name' => 'cash-in-hand', 'label_name' => 'Cash in Hand', 'account_code' => '1111'],
        ]),
        2,
        [0 => [4 => -126.0]]
    );

    return [
        'organization' => (object) ['name' => 'Test Organization'],
        'comparisonPeriods' => [['label' => '2025']],
        'periodDescription' => '2025',
        'reportDate' => CarbonImmutable::create(2025, 12, 31),
        'coaLevel' => 2,
        ...$report,
    ];
}

it('exports balance sheet amounts as numeric cells with accounting number formatting', function () {
    $export = new BalanceSheetExport(balanceSheetExportTestData());
    $html = $export->view()->render();
    $xlsx = Excel::raw($export, ExcelFormat::XLSX);
    $document = new DOMDocument;
    $document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $mainAccountAmount = $xpath->evaluate(
        'string((//table[contains(concat(" ", normalize-space(@class), " "), " balance-sheet-table ")]/tbody/tr[td[1][normalize-space(.) = "Current Assets Sample"]])[1]/td[3])'
    );
    $mainAccountTotal = $xpath->evaluate(
        'string((//table[contains(concat(" ", normalize-space(@class), " "), " balance-sheet-table ")]/tbody/tr[td[1][normalize-space(.) = "Total Current Assets Sample"]])[1]/td[3])'
    );

    expect($html)
        ->toContain('Statement of Financial Position')
        ->toContain('Out of balance for the following period(s):')
        ->toContain('2025')
        ->toContain('Current Assets Sample')
        ->toContain('Total Current Assets Sample')
        ->toContain('Cash in Hand')
        ->toContain('table-layout: fixed; min-width: 960px; width: 100%;')
        ->toContain('overflow-wrap: anywhere;')
        ->toContain('color: #dc3545;')
        ->toContain('border-top: 2px solid #212529; border-bottom: 1px solid #212529; white-space: nowrap; color: #dc3545;')
        ->toContain('border-top: 2px solid #212529; border-bottom: 1px solid #212529;')
        ->and(trim($mainAccountAmount))->toBe('')
        ->and(trim($mainAccountTotal))->toBe('-126')
        ->and($export->columnFormats())->toBe([
            'C' => '#,##0.00;(#,##0.00)',
        ]);

    expect($xlsx)->not->toBeEmpty();
});

it('renders the PDF with note breakdowns and parenthesized negative values', function () {
    $html = view(
        'exports.reports.financial-statements.balance-sheet-pdf',
        balanceSheetExportTestData()
    )->render();

    expect($html)
        ->toContain('Notes to Financial Statements')
        ->toContain('class="notes-section"')
        ->toContain('page-break-before: always;')
        ->toContain('size: A4 portrait;')
        ->toContain('border: none;')
        ->toContain('min-width: 0 !important;')
        ->toContain('border-top: 2px solid #212529;')
        ->toContain('font-family: "Times New Roman", Times, serif !important;')
        ->toContain('background: transparent !important;')
        ->toContain('color: #000 !important;')
        ->toContain('Note 1: Cash and Cash Equivalents')
        ->toContain('Cash in Hand')
        ->toContain('(126)')
        ->toContain('Out of balance for the following period(s):')
        ->toContain('2025')
        ->not->toContain('variance (Total Assets minus Total Liabilities and Equity)')
        ->toContain('Total Current Assets Sample');
});

it('aligns note period columns with the statement period columns', function () {
    $reportData = [
        ...balanceSheetExportTestData(),
        'comparisonPeriods' => [
            ['label' => '2026'],
            ['label' => '2025'],
        ],
        'excelExport' => false,
    ];
    $statementHtml = view('reports.financial-statements._balance-sheet-statement-table', $reportData)->render();
    $notesHtml = view('reports.financial-statements._balance-sheet-notes-tables', $reportData)->render();
    $columnStyles = function (string $html, string $tableClass): array {
        $document = new DOMDocument;
        $document->loadHTML($html);
        $xpath = new DOMXPath($document);
        $columns = $xpath->query(
            '//table[contains(concat(" ", normalize-space(@class), " "), " '.$tableClass.' ")]/colgroup/col/@style'
        );

        return array_map(fn ($column) => $column->nodeValue, iterator_to_array($columns));
    };

    expect($columnStyles($notesHtml, 'balance-sheet-note-table'))
        ->toBe($columnStyles($statementHtml, 'balance-sheet-table'));
});

it('uses landscape PDF layout only when more than five periods are generated', function () {
    $reportData = balanceSheetExportTestData();
    $reportData['comparisonPeriods'] = array_fill(0, 5, ['label' => 'Period']);
    $portraitHtml = view(
        'exports.reports.financial-statements.balance-sheet-pdf',
        $reportData
    )->render();

    $reportData['comparisonPeriods'] = array_fill(0, 6, ['label' => 'Period']);
    $landscapeHtml = view(
        'exports.reports.financial-statements.balance-sheet-pdf',
        $reportData
    )->render();

    expect($portraitHtml)
        ->toContain('size: A4 portrait;')
        ->and($landscapeHtml)
        ->toContain('size: A4 landscape;');
});
