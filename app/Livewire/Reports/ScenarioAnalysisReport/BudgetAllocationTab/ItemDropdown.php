<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport\BudgetAllocationTab;

use App\Models\Core\Category;
use App\Models\Reports\ScenarioReport;
use Livewire\Component;
use Livewire\Attributes\On; 

class ItemDropdown extends Component
{
    public $item_id;
    public $scenario_id;
    public $date;
    public $period;

    public $budgetAllocations = [];

    public $categories;
    public $pdfView;

    public function mount($item_id, $scenario_id, $date, $period, $categories, $pdfView = false)
    {
        $this->item_id = $item_id;
        $this->scenario_id = $scenario_id;
        $this->date = $date;
        $this->period = $period;
        $this->categories = $categories;
        $this->pdfView = $pdfView;
    }

    #[On('loadBreakdown.{item_id}')]
    public function loadBreakdown($item_id)
    {
        $this->item_id = $item_id;
        $this->fetchData();
    }

    public function fetchData()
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
                'allocations' => function ($query) use($rangeFromNow, $allCategoryIds) {
                    $query->where('budget_allocation_period_id', $this->item_id);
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
            ->find($this->scenario_id);
        $budgetallocations = $scenario
            ->allocations
            ->sortBy('approx_date')
            ;
        $this->budgetAllocations = $budgetallocations ?? [];
    }

    public function render()
    {
        if ($this->pdfView) {
            $this->dispatch($this->fetchData());
        }
        return view('livewire.reports.scenario-analysis-report.budget-allocation-tab.item-dropdown',[
            'budgetAllocations' => $this->budgetAllocations
        ]);
    }

    public function toggleAllocation($allocationId, $value)
    {
        $scenario = ScenarioReport::find($this->scenario_id);

        // Step 1: Update the allocation itself
        $scenario->allocations()->updateExistingPivot($allocationId, [
            'included' => $value === true || $value === 'true',
        ]);

        // Step 2: Get the alloction and its period
        $allocation = $scenario->allocations->firstWhere('id', $allocationId);
        $periodId = $allocation->budget_allocation_period_id;

        // Step 3: Check all other allocations under this period
        $allAllocations = $scenario->allocations->where('budget_allocation_period_id', $periodId);

        $hasAnyIncluded = $allAllocations->contains(fn ($item) => $item->pivot->included == true);

        // Step 4: Update the period's included flag based on children state
        $scenario->allocationPeriods()->updateExistingPivot($periodId, [
            'included' => $hasAnyIncluded,
        ]);

        $this->fetchData(); // refresh child list
        $this->dispatch('render-summary'); // trigger summary refresh
    }
}
