<?php

use App\Exports\Reports\SalesPurchaseSummary\PurchasesExport;
use App\Exports\Reports\SalesPurchaseSummary\SalesExport;

it('exports the SLS fields in the requested column order', function () {
    $export = new SalesExport([[
        'taxable_month' => 'Jul 31, 2026',
        'sequence_no' => 1,
        'tin' => '000322832',
        'entry' => 'DYNA DRUG CORPORATION',
        'street_brgy' => 'Main St.',
        'city_municipality' => 'Manila',
        'gross_sales' => 270000.00,
        'taxable_sales' => 270000.00,
        'exempt_sales' => 0.00,
        'zero_rated_sales' => 0.00,
        'output_tax' => 32400.00,
        'tax_rate' => 12,
    ]]);

    expect(count($export->headings()))->toBe(12)
        ->and($export->array()[0])->toBe([
            'Jul 31, 2026',
            1,
            '000322832',
            'DYNA DRUG CORPORATION',
            'Main St.',
            'Manila',
            270000.00,
            270000.00,
            0.00,
            0.00,
            32400.00,
            12,
        ]);
});

it('exports the SLP voucher totals in the requested column order', function () {
    $export = new PurchasesExport([[
        'taxable_month' => 'Jul 31, 2026',
        'sequence_no' => 1,
        'tin' => '698362065',
        'entry' => 'Cache Hospitality Corp',
        'street_brgy' => 'Ortigas Center',
        'city_municipality' => 'Pasig',
        'total_purchase' => 634.25,
        'gross_taxable_purchase' => 634.25,
        'exempt_purchase' => 0.00,
        'zero_rated_purchase' => 0.00,
        'purchase_of_service' => 0.00,
        'purchase_of_capital_goods' => 0.00,
        'purchase_of_other_capital_goods' => 634.25,
        'input_tax' => 76.11,
        'tax_rate' => 12,
    ]]);

    expect(count($export->headings()))->toBe(15)
        ->and($export->array()[0])->toBe([
            'Jul 31, 2026',
            1,
            '698362065',
            'Cache Hospitality Corp',
            'Ortigas Center',
            'Pasig',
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
