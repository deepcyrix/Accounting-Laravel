<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport;

use App\Helpers\CollectionHelper;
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

    public function mount($scenario_id, $date, $period)
    {
        $this->scenario_id = $scenario_id;
        $this->date = $date;
        $this->period = $period;
    }

    public function render()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $scenario = ScenarioReport::with([
                'allocationPeriods' => function ($query) use($rangeFromNow) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where(function ($query) use ($rangeFromNow) {
                        $query->where('start_date', '<=', end($rangeFromNow));
                    });
                },
                'allocationPeriods.budgetAllocations' => function ($query) use ($rangeFromNow){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('approx_date', '<=', end($rangeFromNow));
                },
                'allocations' => function ($query) use ($rangeFromNow){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('approx_date', '<=', end($rangeFromNow));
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

        $paginatedAllocationPeriods = CollectionHelper::paginate($periods, 25);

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
