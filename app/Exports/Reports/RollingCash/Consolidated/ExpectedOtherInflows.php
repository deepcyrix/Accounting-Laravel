<?php

namespace App\Exports\Reports\RollingCash\Consolidated;


use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\OtherInflow;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class ExpectedOtherInflows implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;

    public $reportDate;

    public $period;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $period, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Schedule 3: Expected Other Inflow";
    }

    public function view() : View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $otherInflows = OtherInflow::where('organization_id', $this->organization_id)
            ->with([
                'customer',
                'project',
                'items'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->where('expected_date', '<=', end($rangeFromNow))
            ->orderBy('expected_date')
            // ->paginate(50, ['*'], 'otherInflows')
            ->get();

        if ($this->sort) {
            $descending = $this->direction === 'desc';
            $otherInflows = $otherInflows->sortBy(
                fn ($record) => match ($this->sort) {
                    'project' => $record->project?->name,
                    'customer' => $record->customer?->entry,
                    'code' => $record->code,
                    'items' => $record->items->first()?->inflow_item,
                    'description' => $record->description,
                    'expected_date' => $record->expected_date,
                    'amount' => $record->total_expected_amt,
                    default => $record->{$this->sort} ?? null,
                },
                SORT_REGULAR,
                $descending
            )->values();
        }

        return view('exports.reports.rolling-cash.consolidated.expected-other-inflows',[
            'otherInflows' => $otherInflows,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
