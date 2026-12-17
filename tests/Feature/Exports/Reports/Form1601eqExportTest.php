<?php

use App\Exports\Reports\TaxReports\Form1601eqExport;

it('mirrors the 1601-EQ template grid and styling', function () {
    $sheet = generatedExportSheet(new Form1601eqExport(null, '2026-12-16', 'Posted', [
        'name' => 'Alpha Corporation',
        'tin' => '000322832',
        'rdo_code' => '039',
        'address' => 'Manila',
        'contact_number' => '1234567',
        'email' => 'alpha@example.com',
    ]));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('BIR FORM 1601-EQ')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Dec 16, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('C')->getWidth())->toBe(55.5625)
        ->and($sheet->getColumnDimension('F')->getWidth())->toBe(13.5625)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('A24')->getFill()->getStartColor()->getARGB())->toBe('FFF2F2F2')
        ->and($sheet->getCell('B6')->isMergeRangeValueCell())->toBeTrue()
        ->and($sheet->getCell('F15')->getValue())->toBe('Q1')
        ->and($sheet->getStyle('D7')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\(#,##0.00\);0.00')
        ->and($sheet->getStyle('A6')->getAlignment()->getHorizontal())->toBe('right')
        ->and($sheet->getCell('B6')->getValue())->toBe('Taxpayer Identification Number (TIN)');
});
