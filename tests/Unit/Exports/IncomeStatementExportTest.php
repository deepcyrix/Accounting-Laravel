<?php

use App\Exports\Reports\FinancialStatements\IncomeStatementExport;
use App\Services\Reports\FinancialStatements\IncomeStatementService;
use Carbon\CarbonImmutable;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

uses(TestCase::class);

function incomeStatementExportTestData(): array
{
    $report = app(IncomeStatementService::class)->buildSections(
        collect([
            ['id' => 1, 'parent_id' => null, 'slug_name' => 'sales', 'label_name' => 'Sales', 'account_code' => '4000'],
            ['id' => 2, 'parent_id' => 1, 'slug_name' => 'service-revenue', 'label_name' => 'Service Revenue', 'account_code' => '4100', 'account_type' => 'Revenue'],
            ['id' => 3, 'parent_id' => 2, 'slug_name' => 'online-sales', 'label_name' => 'Online Sales', 'account_code' => '4110'],
            ['id' => 4, 'parent_id' => 2, 'slug_name' => 'retail-sales', 'label_name' => 'Retail Sales', 'account_code' => '4120'],
            ['id' => 10, 'parent_id' => 3, 'slug_name' => 'deep-subaccount', 'label_name' => 'Deep Subaccount', 'account_code' => '4111'],
            ['id' => 5, 'parent_id' => null, 'slug_name' => 'expenses', 'label_name' => 'Expenses', 'account_code' => '5000'],
            ['id' => 6, 'parent_id' => 5, 'slug_name' => 'office-expenses', 'label_name' => 'Office Expenses', 'account_code' => '5100', 'account_type' => 'Expense'],
            ['id' => 7, 'parent_id' => 6, 'slug_name' => 'supplies', 'label_name' => 'Supplies', 'account_code' => '5110'],
            ['id' => 8, 'parent_id' => 5, 'slug_name' => 'cost-of-sales', 'label_name' => 'Cost of Sales', 'account_code' => '5200', 'account_type' => 'Direct Cost'],
            ['id' => 9, 'parent_id' => 8, 'slug_name' => 'materials', 'label_name' => 'Materials', 'account_code' => '5210'],
            ['id' => 11, 'parent_id' => 1, 'slug_name' => 'consulting-revenue', 'label_name' => 'Consulting Revenue', 'account_code' => '4300', 'account_type' => 'Revenue'],
            ['id' => 12, 'parent_id' => 11, 'slug_name' => 'consulting-income', 'label_name' => 'Consulting Income', 'account_code' => '4310'],
            ['id' => 13, 'parent_id' => 5, 'slug_name' => 'other-expense', 'label_name' => 'Other Expense', 'account_code' => '5600', 'account_type' => 'Other Expense'],
            ['id' => 14, 'parent_id' => 13, 'slug_name' => 'other-expense-account', 'label_name' => 'Other Expense Account', 'account_code' => '5610'],
        ]),
        2,
        [0 => [3 => -80.0, 4 => -20.0, 7 => 25.0, 9 => 10.0, 12 => -15.0, 14 => 8.0]]
    );

    return [
        'organization' => (object) ['name' => 'Test Organization'],
        'comparisonPeriods' => [['label' => '2025']],
        'startDate' => CarbonImmutable::create(2025, 1, 1),
        'reportDate' => CarbonImmutable::create(2025, 12, 31),
        'coaLevel' => 2,
        ...$report,
    ];
}

it('exports Income Statement amounts and percentages as numeric cells', function () {
    $export = new IncomeStatementExport(incomeStatementExportTestData());
    $html = $export->view()->render();
    $xlsx = Excel::raw($export, ExcelFormat::XLSX);

    expect($html)
        ->toContain('Statement of Profit or Loss')
        ->toContain('Gross Income')
        ->toContain('Income From Operations')
        ->toContain('OTHER EXPENSES')
        ->toContain('NET INCOME (LOSS)')
        ->toContain('table-layout: fixed; min-width: 1200px; width: 100%;')
        ->toContain('overflow-wrap: anywhere;')
        ->toContain('Service Revenue')
        ->toContain('Online Sales')
        ->toContain('>100<')
        ->toContain('>80<')
        ->and($export->columnFormats())->toBe([
            'C' => '#,##0.00;(#,##0.00)',
            'D' => '0.0"%"',
        ]);

    expect($xlsx)->not->toBeEmpty();
});

it('renders the PDF with note breakdowns and percentage bases', function () {
    $html = view(
        'exports.reports.financial-statements.income-statement-pdf',
        incomeStatementExportTestData()
    )->render();

    expect($html)
        ->toContain('Notes to Financial Statements')
        ->toContain('class="notes-section"')
        ->toContain('page-break-before: always;')
        ->toContain('min-width: 0 !important;')
        ->toContain('border: none;')
        ->toContain('font-family: "Times New Roman", Times, serif !important;')
        ->toContain('color: #000 !important;')
        ->toContain('Note 1: Service Revenue')
        ->toContain('Note 3: Cost of Sales')
        ->toContain('Total Service Revenue')
        ->not->toContain('Deep Subaccount')
        ->toContain('Consulting Revenue')
        ->toContain('background-color: #e2effb; color: #5183ad;')
        ->toContain('background-color: #fff; color: #2487c8;')
        ->toContain('border-top: 2px solid #212529;')
        ->toContain('border-top: 2px solid #6c757d;')
        ->toContain('border-bottom: 3px double #212529;')
        ->toContain('Online Sales')
        ->toContain('80.0%');
});

it('renders each selected-level COA with its own note reference', function () {
    $html = view(
        'reports.financial-statements._income-statement-statement-table',
        incomeStatementExportTestData()
    )->render();
    $document = new DOMDocument;
    $document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $getGroupRow = fn (string $label) => $xpath->query(
        '//tr[td[1][normalize-space(.)="'.$label.'"]]'
    )->item(0);
    $revenueRow = $getGroupRow('Service Revenue');
    $secondRevenueRow = $getGroupRow('Consulting Revenue');
    $costOfSalesRow = $getGroupRow('Cost of Sales');
    $grossIncomeRow = $getGroupRow('Gross Income');

    expect($revenueRow)->not->toBeNull()
        ->and($revenueRow->getAttribute('class'))->toBe('')
        ->and(trim($xpath->query('./td[2]', $revenueRow)->item(0)->textContent))->toBe('1')
        ->and($secondRevenueRow)->not->toBeNull()
        ->and(trim($xpath->query('./td[2]', $secondRevenueRow)->item(0)->textContent))->toBe('2')
        ->and($costOfSalesRow)->not->toBeNull()
        ->and(trim($xpath->query('./td[2]', $costOfSalesRow)->item(0)->textContent))->toBe('3')
        ->and($grossIncomeRow)->not->toBeNull()
        ->and($grossIncomeRow->getAttribute('class'))->toBe('fw-bold')
        ->and($xpath->query('./td[1]', $grossIncomeRow)->item(0)->getAttribute('style'))
        ->toContain('border-top: 2px solid #6c757d;');
});

it('aligns note period columns with statement period and percentage columns', function () {
    $reportData = [
        ...incomeStatementExportTestData(),
        'comparisonPeriods' => [
            ['label' => '2025'],
            ['label' => '2024'],
        ],
        'excelExport' => false,
    ];
    $statementHtml = view('reports.financial-statements._income-statement-statement-table', $reportData)->render();
    $notesHtml = view('reports.financial-statements._income-statement-notes-tables', $reportData)->render();
    $columnStyles = function (string $html, string $tableClass): array {
        $document = new DOMDocument;
        $document->loadHTML($html);
        $xpath = new DOMXPath($document);
        $table = $xpath->query(
            '//table[contains(concat(" ", normalize-space(@class), " "), " '.$tableClass.' ")]'
        )->item(0);
        $columns = $xpath->query(
            './colgroup/col/@style',
            $table
        );

        return array_map(fn ($column) => $column->nodeValue, iterator_to_array($columns));
    };

    expect($columnStyles($notesHtml, 'income-statement-note-table'))
        ->toBe($columnStyles($statementHtml, 'income-statement-table'));
});
