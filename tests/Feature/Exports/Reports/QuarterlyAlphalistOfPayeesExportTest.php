<?php

use App\Exports\Reports\TaxReports\QuarterlyAlphalistOfPayeesExport;

it('mirrors the QAP template grid and shows the organization name', function () {
    $sheet = generatedExportSheet(new QuarterlyAlphalistOfPayeesExport(null, '2026-09-30', 'Posted', [
        'name' => 'Alpha Corporation',
    ]));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('Quarterly Alphalist of Payees (QAP)')
        ->and($sheet->getCell('A3')->getValue())->toBe('Date range: Jan 1, 2026 - Sep 30, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('A')->getWidth())->toBe(13.5625)
        ->and($sheet->getColumnDimension('I')->getWidth())->toBe(15.5625)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('A5')->getAlignment()->getHorizontal())->toBe('center')
        ->and($sheet->getCell('I5')->getValue())->toBe('TOTAL TAX BASE')
        ->and($sheet->getCell('A7')->isMergeRangeValueCell())->toBeTrue();
});
