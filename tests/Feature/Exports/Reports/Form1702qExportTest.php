<?php

use App\Exports\Reports\TaxReports\Form1702qExport;

it('mirrors the 1702-Q template grid and styling', function () {
    $sheet = generatedExportSheet(new Form1702qExport(null, '2026-09-30', 'Posted', [
        'name' => 'Alpha Corporation',
        'tin' => '000322832',
        'rdo_code' => '039',
        'address' => 'Manila',
        'contact_number' => '1234567',
        'email' => 'alpha@example.com',
    ]));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('BIR FORM 1702Q')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Sep 30, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('C')->getWidth())->toBe(28.3828125)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('A22')->getFill()->getStartColor()->getARGB())->toBe('FFF2F2F2')
        ->and($sheet->getCell('B15')->isMergeRangeValueCell())->toBeTrue()
        ->and($sheet->getCell('A14')->getValue())->toBe('Part II-Total Tax Payable')
        ->and($sheet->getCell('E14')->getValue())->toBe('Q1')
        ->and($sheet->getStyle('E14')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\(#,##0.00\);0.00');
});
