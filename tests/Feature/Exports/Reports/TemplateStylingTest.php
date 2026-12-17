<?php

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

it('applies template widths, fills, alignment and number formats', function () {
    $export = new class implements FromArray, WithEvents
    {
        use MirrorsTemplateStyles;

        public function array(): array
        {
            return [['label', 1234.5]];
        }

        public function registerEvents(): array
        {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $sheet = $event->sheet->getDelegate();
                    $this->setTemplateColumnWidths($sheet, ['A' => 4.5625]);
                    $this->fillTemplateRange($sheet, 'A1', self::FILL_DARK);
                    $this->alignTemplateRange($sheet, 'A1', Alignment::HORIZONTAL_CENTER);
                    $this->formatTemplateNumbers($sheet, 'B1', self::NUMBER_ACCOUNTING);
                },
            ];
        }
    };

    $sheet = generatedExportSheet($export);

    expect($sheet->getColumnDimension('A')->getAutoSize())->toBeFalse()
        ->and($sheet->getColumnDimension('A')->getWidth())->toBe(4.5625)
        ->and($sheet->getStyle('A1')->getFill()->getStartColor()->getARGB())->toBe('FFD9D9D9')
        ->and($sheet->getStyle('A1')->getAlignment()->getHorizontal())->toBe('center')
        ->and($sheet->getStyle('A1')->getAlignment()->getVertical())->toBe('center')
        ->and($sheet->getStyle('B1')->getNumberFormat()->getFormatCode())->toBe('#,##0.00;\(#,##0.00\);0.00');
});
