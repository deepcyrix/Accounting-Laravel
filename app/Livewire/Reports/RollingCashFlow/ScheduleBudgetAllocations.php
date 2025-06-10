<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Models\Outflows\BudgetAllocation;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleBudgetAllocations extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $date;
    public $endRangeFromNow;
    public $project_id;
    public $isPaginated;

    public function mount($date, $endRangeFromNow, $project_id = null, $isPaginated = true)
    {
        $this->date = $date;
        $this->endRangeFromNow = $endRangeFromNow;
        $this->project_id = $project_id;
        $this->isPaginated = $isPaginated;
    }

    public function render()
    {
        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $rangeFromNow = $this->endRangeFromNow;
        $project_id = $this->project_id;

        $queryBudgetAllocations = BudgetAllocation::organizationWide()
            ->with([
                'project',
                'payee',
                'allocationItems'
            ])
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
            ->get()
            ;

        $total_amount = $queryBudgetAllocations->sum('total_amt');
        if ($this->isPaginated) {
            $budgetAllocations = CollectionHelper::paginate($queryBudgetAllocations, 50);
        }
        else {
            $budgetAllocations = $queryBudgetAllocations;
        }
        

        return view('livewire.reports.rolling-cash-flow.schedule-budget-allocations', [
            'budgetAllocations' => $budgetAllocations,
            'total_amount' => $total_amount,
            'isPaginated' => $this->isPaginated,
        ]);
    }
}
