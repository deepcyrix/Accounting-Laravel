<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport\OtherInflowTab;

use App\Models\Core\Category;
use App\Models\Inflows\OtherInflow;
use App\Models\Reports\ScenarioReport;
use Livewire\Component;
use Livewire\Attributes\On; 

class ItemDropdown extends Component
{

    public $item_id;
    public $scenario_id;
    public $date;
    public $period;

    public $otherInflows = [];

    public $categories;
    public $pdfView;

    public function mount($item_id, $scenario_id, $date, $period, $categories = [], $pdfView = false)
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
                'inflows' => function ($query) use ($rangeFromNow, $allCategoryIds){
                    $query->where('other_inflow_period_id', $this->item_id);
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('expected_date', '<=', end($rangeFromNow));
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->find($this->scenario_id);
        $otherinflows = $scenario
            ->inflows
            ->sortBy('expected_date')
            ;
        $this->otherInflows = $otherinflows ?? [];
    }

    public function render()
    {
        if ($this->pdfView) {
            $this->dispatch($this->fetchData());
        }
        return view('livewire.reports.scenario-analysis-report.other-inflow-tab.item-dropdown', [
            'otherInflows' => $this->otherInflows
        ]);
    }

    public function toggleInflow($inflowId, $value)
    {
        $scenario = ScenarioReport::find($this->scenario_id);

        // Step 1: Update the inflow itself
        $scenario->inflows()->updateExistingPivot($inflowId, [
            'included' => $value === true || $value === 'true',
        ]);

        // Step 2: Get the inflow and its period
        $inflow = $scenario->inflows->firstWhere('id', $inflowId);
        $periodId = $inflow->other_inflow_period_id;

        // Step 3: Check all other inflows under this period
        $allInflows = $scenario->inflows->where('other_inflow_period_id', $periodId);

        $hasAnyIncluded = $allInflows->contains(fn ($item) => $item->pivot->included == true);

        // Step 4: Update the period's included flag based on children state
        $scenario->inflowPeriods()->updateExistingPivot($periodId, [
            'included' => $hasAnyIncluded,
        ]);

        $this->fetchData(); // refresh child list
        $this->dispatch('render-summary'); // trigger summary refresh
    }

}
