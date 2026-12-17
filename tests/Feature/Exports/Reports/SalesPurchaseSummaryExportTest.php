<?php

use App\Exports\Reports\SalesPurchaseSummary\PurchasesExport;
use App\Exports\Reports\SalesPurchaseSummary\SalesExport;

it('mirrors the SLS template grid and keeps row data', function () {
    $row = [
        'taxable_month' => 'Jul 31, 2026',
        'sequence_no' => 1,
        'tin' => '000322832',
        'company_name' => 'DYNA DRUG CORPORATION',
        'last_name' => '',
        'first_name' => '',
        'middle_name' => '',
        'address' => 'Main St., Manila, NCR',
        'gross_sales' => 270000.00,
        'taxable_sales' => 270000.00,
        'exempt_sales' => 0.00,
        'zero_rated_sales' => 0.00,
        'output_tax' => 32400.00,
        'tax_rate' => 12,
    ];
    $sheet = generatedExportSheet(new SalesExport([$row], ['name' => 'Alpha Corporation'], '2026-09-30', 'Posted'));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('Summary of Sales (SLS)')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Sep 30, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('I')->getWidth())->toBe(19.5625)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('I5')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\-#,##0.00;0')
        ->and($sheet->getCell('A6')->getValue())->toBe('Jul 31, 2026')
        ->and((float) $sheet->getCell('I6')->getValue())->toBe(270000.0)
        ->and($sheet->getStyle('I6')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\-#,##0.00;0');
});

it('mirrors the SLP template grid and keeps row data', function () {
    $row = [
        'taxable_month' => 'Jul 31, 2026',
        'sequence_no' => 1,
        'tin' => '698362065',
        'company_name' => 'Cache Hospitality Corp',
        'last_name' => '',
        'first_name' => '',
        'middle_name' => '',
        'address' => 'Ortigas Center, Pasig, NCR',
        'total_purchase' => 634.25,
        'gross_taxable_purchase' => 634.25,
        'exempt_purchase' => 0.00,
        'zero_rated_purchase' => 0.00,
        'purchase_of_service' => 0.00,
        'purchase_of_capital_goods' => 0.00,
        'purchase_of_other_capital_goods' => 634.25,
        'input_tax' => 76.11,
        'tax_rate' => 12,
    ];
    $sheet = generatedExportSheet(new PurchasesExport([$row], ['name' => 'Alpha Corporation'], '2026-09-30', 'Posted'));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('Summary of Purchases (SLP)')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Sep 30, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('O')->getWidth())->toBe(31.5625)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('P5')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\-#,##0.00;0')
        ->and($sheet->getCell('A6')->getValue())->toBe('Jul 31, 2026')
        ->and((float) $sheet->getCell('I6')->getValue())->toBe(634.25)
        ->and((float) $sheet->getCell('Q6')->getValue())->toBe(12.0);
});
