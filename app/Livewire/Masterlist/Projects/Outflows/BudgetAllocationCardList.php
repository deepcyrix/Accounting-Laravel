<?php

namespace App\Livewire\Masterlist\Projects\Outflows;

use App\Helpers\CollectionHelper;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class BudgetAllocationCardList extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public $project_code;

    public function mount($project_code)
    {
        $this->project_code = $project_code;
    }

    public function render()
    {

        $project = Project::organizationWide()
            ->where('code', $this->project_code)
            ->with([
                'budgetAllocations'
            ])
            ->first();

        $data = $project->budgetAllocations->sortByDesc('request_date');
        $budgetAllocations = CollectionHelper::paginate($data, 10);


        return view('livewire.masterlist.projects.outflows.budget-allocation-card-list',[
            'budgetAllocations' => $budgetAllocations
        ]);
    }
}
