<?php

namespace App\Exports\Reports\Concerns;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

trait MirrorsTemplateStyles
{
    public const FILL_DARK = 'FFD9D9D9';

    public const FILL_LIGHT = 'FFF2F2F2';

    public const NUMBER_ACCOUNTING = '#,##0.00;\(#,##0.00\);0.00';

    public const NUMBER_SIGNED = '#,##0.00;\-#,##0.00;0';

    public function setTemplateColumnWidths($sheet, array $widths): void
    {
        foreach ($widths as $column => $width) {
            $columnDimension = $sheet->getColumnDimension($column);
            $columnDimension->setAutoSize(false);
            $columnDimension->setWidth($width);
        }
    }

    public function fillTemplateRange($sheet, string $range, string $argb): void
    {
        $fill = $sheet->getStyle($range)->getFill();
        $fill->setFillType(Fill::FILL_SOLID);
        $fill->getStartColor()->setARGB($argb);
    }

    public function alignTemplateRange($sheet, string $range, ?string $horizontal = null): void
    {
        $alignment = $sheet->getStyle($range)->getAlignment();
        $alignment->setVertical(Alignment::VERTICAL_CENTER);

        if ($horizontal !== null) {
            $alignment->setHorizontal($horizontal);
        }
    }

    public function formatTemplateNumbers($sheet, string $range, string $format = self::NUMBER_ACCOUNTING): void
    {
        $sheet->getStyle($range)->getNumberFormat()->setFormatCode($format);
    }
}
