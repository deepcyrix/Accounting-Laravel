<?php

namespace App\Exports\Reports\RollingCash\Consolidated;


use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Outflows\BudgetAllocation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AnticipatedBudgetAllocation implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return "Schedule 5: Anticipated Budget Allocations";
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

        $budgetAllocations = BudgetAllocation::where('organization_id', $this->organization_id)
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('approx_date', '<=', end($rangeFromNow));
            })
            ->orderBy('approx_date')
            // ->paginate(50, ['*'], 'budgetAllocations')
            ->get();

        if ($this->sort) {
            $descending = $this->direction === 'desc';
            $budgetAllocations = $budgetAllocations->sortBy(
                fn ($record) => match ($this->sort) {
                    'project' => $record->project?->name,
                    'payee' => $record->payee?->entry,
                    'code' => $record->code,
                    'allocation_items' => $record->allocationItems->first()?->allocation_item,
                    'purpose' => $record->purpose,
                    'approx_date' => $record->approx_date,
                    'amount' => $record->total_amt,
                    default => $record->{$this->sort} ?? null,
                },
                SORT_REGULAR,
                $descending
            )->values();
        }

        return view('exports.reports.rolling-cash.consolidated.anticipated-budget-allocations',[
            'budgetAllocations' => $budgetAllocations,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
