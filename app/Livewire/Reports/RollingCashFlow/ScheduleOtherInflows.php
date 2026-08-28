<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use App\Models\Core\Category;
use App\Models\Inflows\OtherInflow;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleOtherInflows extends Component
{
    use WithPagination;
    use WithoutUrlPagination;
    use SortsScheduleRecords;

    public $sortBy = 'expected_date';

    protected $queryString = [
        'sortBy' => ['as' => 'sched_other_sort', 'except' => 'expected_date'],
        'sortDirection' => ['as' => 'sched_other_direction', 'except' => 'asc'],
    ];

    public $date;
    public $endRangeFromNow;
    public $project_id;
    public $isPaginated;
    public $categories;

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
            'customer' => $record->customer?->entry,
            'code' => $record->code,
            'items' => $record->items->first()?->inflow_item,
            'description' => $record->description,
            'expected_date' => $record->expected_date,
            'amount' => $record->total_expected_amt,
            default => $record->{$column} ?? null,
        };
    }

    public function render()
    {
        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $project_id = $this->project_id;

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryOtherInflows = OtherInflow::organizationWide()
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
            ->when($project_id, function($query) use($project_id) {
                $query->where('project_id', $project_id);
            })
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Active');
            })
            ->where('expected_date', '<=', $this->endRangeFromNow)
            ->orderBy('expected_date')
            ->get()
            ;

        $total_expected_amount = $queryOtherInflows->sum('total_expected_amt');

        $queryOtherInflows = $this->applySort($queryOtherInflows);

        if ($this->isPaginated) {
            $otherInflows = CollectionHelper::paginate($queryOtherInflows, 50);
        }
        else {
            $otherInflows = $queryOtherInflows;
        }
        
        return view('livewire.reports.rolling-cash-flow.schedule-other-inflows', [
            'otherInflows' => $otherInflows,
            'total_expected_amount' => $total_expected_amount,
            'isPaginated' => $this->isPaginated
        ]);
    }
}
