<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use App\Models\Core\Category;
use App\Models\Outflows\BudgetAllocation;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleBudgetAllocations extends Component
{
    use SortsScheduleRecords;
    use WithPagination;
    use WithoutUrlPagination;

    public $date;
    public $endRangeFromNow;
    public $project_id;
    public $isPaginated;
    public $categories;
    public $sortBy = 'approx_date';

    protected $queryString = [
        'sortBy' => ['as' => 'sched_ba_sort', 'except' => 'approx_date'],
        'sortDirection' => ['as' => 'sched_ba_direction', 'except' => 'asc'],
    ];

    public function mount($date, $endRangeFromNow, $project_id = null, $isPaginated = true, $categories = [])
    {
        $this->date = $date;
        $this->endRangeFromNow = $endRangeFromNow;
        $this->project_id = $project_id;
        $this->isPaginated = $isPaginated;
        $this->categories = $categories;
    }

    public function sortValue($record, $column)
    {
        return match ($column) {
            'project' => $record->project?->name,
            'payee' => $record->payee?->entry,
            'code' => $record->code,
            'allocation_items' => $record->allocationItems->first()?->allocation_item,
            'purpose' => $record->purpose,
            'approx_date' => $record->approx_date,
            'amount' => $record->total_amt,
            default => $record->{$column} ?? null,
        };
    }

    public function render()
    {
        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $rangeFromNow = $this->endRangeFromNow;
        $project_id = $this->project_id;

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryBudgetAllocations = BudgetAllocation::organizationWide()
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
            ->when($project_id, function($query) use($project_id) {
                $query->where('project_id', $project_id);
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->where(function ($query) use ($rangeFromNow) {
                $query->where('approx_date', '<=', $rangeFromNow);
            })
            ->orderBy('approx_date')
            ;

        $total_amount = $queryBudgetAllocations->sum('total_amt');

        $budgetAllocations = $this->applySort($queryBudgetAllocations->get());

        if ($this->isPaginated) {
            $budgetAllocations = CollectionHelper::paginate($budgetAllocations, 50);
        }
        else {
            $budgetAllocations = $budgetAllocations->take(150);
        }

        return view('livewire.reports.rolling-cash-flow.schedule-budget-allocations', [
            'budgetAllocations' => $budgetAllocations,
            'total_amount' => $total_amount,
            'isPaginated' => $this->isPaginated,
        ]);
    }
}
