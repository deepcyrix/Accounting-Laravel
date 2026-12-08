<?php

namespace App\Exports\Reports\JournalReport;

use App\Models\Core\Category;
use App\Services\Reports\JournalReport\QueryService;
use Carbon\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ManualJournalExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $period_range;

    public $categories;

    public $search;

    public $status;

    public function __construct($organization_id, $period_range, $categories = [], $search = '', $status = '')
    {
        $this->organization_id = $organization_id;
        $this->period_range = $period_range;
        $this->categories = $categories;
        $this->search = $search;
        $this->status = $status;
    }

    public function title(): string
    {
        return 'Manual Journal';
    }

    public function view(): View
    {
        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);

            $start = Carbon::parse($start);
            $end = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
        }

        $search = $this->search;
        $status = $this->status;

        $encryptedIds = $this->categories;
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            organizationId: $this->organization_id,
            isPaginated: false,
            reportType: 'manual-journal',
            startDate: $start,
            endDate: $end,
            search: $search ?: null,
            status: $status ?: null,
            categoryIds: ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        $journals->load([
            'project',
            'lines.customer.addresses',
            'lines.vendor.addresses',
            'latestStatus',
        ]);

        return view('exports.reports.journal-reports.manual-journal.manual-journal-export', [
            'journals' => $journals,
            'startDate' => $start,
            'endDate' => $end,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Debit
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Credit
        ];
    }
}
