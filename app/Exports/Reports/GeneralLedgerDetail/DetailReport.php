<?php

namespace App\Exports\Reports\GeneralLedgerDetail;

use App\Services\Reports\GeneralLedgerDetail\QueryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class DetailReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public function __construct(
        private readonly int $organizationId,
        private readonly Carbon $startDate,
        private readonly Carbon $endDate,
        private readonly array $allCategoryIds = [],
        private readonly ?array $chartAccountIds = null,
    ) {}

    public function title(): string
    {
        return 'General Ledger Detail';
    }

    public function view(): View
    {
        $reportData = (new QueryService)->prepareShowData(
            organizationId: $this->organizationId,
            startDate: $this->startDate,
            endDate: $this->endDate,
            allCategoryIds: $this->allCategoryIds,
            chartAccountIds: $this->chartAccountIds,
        );

        return view('exports.reports.general-ledger-detail.detail-report', array_merge([
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'organization' => auser()->organization,
        ], $reportData));
    }

    public function columnFormats(): array
    {
        $format = '#,##0.00;(#,##0.00);;@';
        $formats = [];
        $columnIndex = 7;
        $monthCursor = $this->startDate->copy()->startOfMonth();
        $lastMonth = $this->endDate->copy()->startOfMonth();

        while ($monthCursor->lessThanOrEqualTo($lastMonth)) {
            $formats[Coordinate::stringFromColumnIndex($columnIndex)] = $format;
            $columnIndex++;
            $monthCursor->addMonth();
        }

        $formats[Coordinate::stringFromColumnIndex($columnIndex)] = $format;

        return $formats;
    }
}
