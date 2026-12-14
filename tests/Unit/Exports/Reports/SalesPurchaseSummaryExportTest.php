<?php

use App\Exports\Reports\SalesPurchaseSummary\PurchasesExport;
use App\Exports\Reports\SalesPurchaseSummary\SalesExport;

it('exports the SLS fields in the requested column order', function () {
    $companyRow = [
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
    $individualRow = array_replace($companyRow, [
        'company_name' => '',
        'last_name' => 'Dela Cruz',
        'first_name' => 'Juan',
        'middle_name' => 'Santos',
    ]);
    $export = new SalesExport([$companyRow, $individualRow]);

    expect($export->headings())->toBe([
        'Taxable Month',
        'Sequence No',
        'TIN',
        'Company Name',
        'Last Name',
        'First Name',
        'Middle Name',
        'Address',
        'Gross Sales (net of VAT)',
        'Taxable Sales',
        'Exempt Sales',
        'Zero Rated',
        'Output Tax',
        'Tax Rate',
    ])
        ->and($export->columnFormats()['I'])->toBe('#,##0.00;-#,##0.00;0')
        ->and(array_slice($export->array()[1], 3, 4))->toBe([
            '',
            'Dela Cruz',
            'Juan',
            'Santos',
        ])
        ->and($export->array()[0])->toBe([
            'Jul 31, 2026',
            1,
            '000322832',
            'DYNA DRUG CORPORATION',
            '',
            '',
            '',
            'Main St., Manila, NCR',
            270000.00,
            270000.00,
            0.00,
            0.00,
            32400.00,
            12,
        ]);
});

it('exports the SLP voucher totals in the requested column order', function () {
    $companyRow = [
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
    $individualRow = array_replace($companyRow, [
        'company_name' => '',
        'last_name' => 'Dela Cruz',
        'first_name' => 'Juan',
        'middle_name' => 'Santos',
    ]);
    $export = new PurchasesExport([$companyRow, $individualRow]);

    expect($export->headings())->toBe([
        'Taxable Month',
        'Sequence No',
        'TIN',
        'Company Name',
        'Last Name',
        'First Name',
        'Middle Name',
        'Address',
        'Total Purchase (net of VAT)',
        'Gross Taxable Purchase',
        'Exempt Purchase',
        'Zero Rated Purchase',
        'Purchase of Service',
        'Purchase of Capital Goods',
        'Purchase of Other than Capital Goods',
        'Input Tax',
        'Tax Rate',
    ])
        ->and($export->columnFormats()['I'])->toBe('#,##0.00;-#,##0.00;0')
        ->and(array_slice($export->array()[1], 3, 4))->toBe([
            '',
            'Dela Cruz',
            'Juan',
            'Santos',
        ])
        ->and($export->array()[0])->toBe([
            'Jul 31, 2026',
            1,
            '698362065',
            'Cache Hospitality Corp',
            '',
            '',
            '',
            'Ortigas Center, Pasig, NCR',
            634.25,
            634.25,
            0.00,
            0.00,
            0.00,
            0.00,
            634.25,
            76.11,
            12,
        ]);
});
