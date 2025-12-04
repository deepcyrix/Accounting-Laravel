<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Reports\ScenarioReport;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class BudgetAllocationTab extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $scenario_id;
    public $date;
    public $period;
    public $categories;
    public $pdfView;

    public function mount($scenario_id, $date, $period, $categories = [], $pdfView = false)
    {
        $this->scenario_id = $scenario_id;
        $this->date = $date;
        $this->period = $period;
        $this->categories = $categories;
        $this->pdfView = $pdfView;
    }

    public function render()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];
        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $scenario = ScenarioReport::with([
                'allocationPeriods' => function ($query) use($rangeFromNow, $allCategoryIds) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where(function ($query) use ($rangeFromNow) {
                        $query->where('start_date', '<=', end($rangeFromNow));
                    });
                    $query->whereHas('budgetAllocations', function($query) use($allCategoryIds) {
                        $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                            $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                                $q->whereIn('categories.id', $allCategoryIds);
                            });
                        });
                    });
                },
                'allocationPeriods.budgetAllocations' => function ($query) use ($rangeFromNow, $allCategoryIds){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('approx_date', '<=', end($rangeFromNow));
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
                'allocations' => function ($query) use ($rangeFromNow, $allCategoryIds){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('approx_date', '<=', end($rangeFromNow));
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->withSum(['allocationPeriods as total_period_amount' => function ($query) use($rangeFromNow){
                $query->where(function ($query) use ($rangeFromNow) {
                    $query->where('start_date', '<=', end($rangeFromNow));
                });
            }], 'budget_allocation_periods.grand_total')
            ->find($this->scenario_id);

        $periods = $scenario
            ->allocationPeriods;

        $includedAllocations = $scenario
            ->allocations
            ->filter(fn ($allocation) => $allocation->pivot->included);

        $excludedAllocations = $scenario
            ->allocations
            ->filter(fn ($allocation) => $allocation->pivot->included == false);

        $grand_total = $includedAllocations->sum('total_amt') + $excludedAllocations->sum('total_amt');

        if ($this->pdfView == false) {
            $paginatedAllocationPeriods = CollectionHelper::paginate($periods, 25);
        }
        else {
            $paginatedAllocationPeriods = $periods;
        }
        

        return view('livewire.reports.scenario-analysis-report.budget-allocation-tab',[
            'scenario' => $scenario,
            'periods' => $paginatedAllocationPeriods,
            'frequency' => $this->period,
            'includedAllocations' => $includedAllocations,
            'excludedAllocations' => $excludedAllocations,
            'grand_total' => $grand_total
        ]);
    }

    public function toggleAllocation($allocationPeriodId, $value)
    {
        $scenario = ScenarioReport::with(['allocationPeriods.budgetAllocations'])->find($this->scenario_id);

        $scenario->allocationPeriods()->updateExistingPivot($allocationPeriodId, [
            'included' => $value === true || $value === 'true',
        ]);

        $period = $scenario->allocationPeriods->firstWhere('id', $allocationPeriodId);

        foreach ($period->budgetAllocations as $allocation) {
            $scenario->allocations()->updateExistingPivot($allocation->id, [
                'included' => $value === true || $value === 'true',
            ]);
        }
        $this->dispatch('render-summary');
    }
}
