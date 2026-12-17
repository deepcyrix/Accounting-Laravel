<?php

use App\Exports\Reports\TaxReports\Form2550qExport;

it('mirrors the 2550-Q template grid and styling', function () {
    $sheet = generatedExportSheet(new Form2550qExport(null, '2026-12-16', 'Posted', [
        'name' => 'Alpha Corporation',
        'tin' => '000322832',
        'rdo_code' => '039',
        'address' => 'Manila',
        'contact_number' => '1234567',
        'email' => 'alpha@example.com',
    ]));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('BIR FORM 2550Q')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Dec 16, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('A')->getWidth())->toBe(4.5625)
        ->and($sheet->getColumnDimension('C')->getWidth())->toBe(26.6875)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('A15')->getFill()->getStartColor()->getARGB())->toBe('FFF2F2F2')
        ->and($sheet->getCell('B14')->isMergeRangeValueCell())->toBeTrue()
        ->and((int) $sheet->getCell('A14')->getValue())->toBe(15)
        ->and($sheet->getCell('B14')->getValue())->toBe('Net VAT Payable/(Excess Input Tax) (From Part IV, Item 61)')
        ->and($sheet->getCell('E13')->getValue())->toBe('Q1')
        ->and($sheet->getStyle('E13')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('E13')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\(#,##0.00\);0.00');
});
