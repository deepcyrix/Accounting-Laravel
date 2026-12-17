<?php

use App\Exports\Reports\TaxReports\SummaryAlphalistOfWithholdingTaxesExport;

it('mirrors the SAWT template grid and styling', function () {
    $sheet = generatedExportSheet(new SummaryAlphalistOfWithholdingTaxesExport(null, '2026-12-16', 'Posted', [
        'name' => 'Alpha Corporation',
    ]));

    expect($sheet->getCell('A1')->getValue())->toBe('Alpha Corporation')
        ->and($sheet->getCell('A2')->getValue())->toBe('Alphalist of Withholding Taxes (SAWT)')
        ->and($sheet->getCell('A3')->getValue())->toBe('As of Dec 16, 2026 | Status: Posted')
        ->and($sheet->getColumnDimension('A')->getWidth())->toBe(15.5625)
        ->and($sheet->getStyle('A5')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('F5')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\(#,##0.00\);0.00')
        ->and($sheet->getCell('H5')->getValue())->toBe('WITHHELD');
});
