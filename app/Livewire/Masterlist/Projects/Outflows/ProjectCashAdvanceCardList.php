<?php

namespace App\Livewire\Masterlist\Projects\Outflows;

use App\Helpers\CollectionHelper;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ProjectCashAdvanceCardList extends Component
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
                'projectCashAdvances'
            ])
            ->first();

        $data = $project->projectCashAdvances->sortByDesc('request_date');
        $project_cash_advances = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.projects.outflows.project-cash-advance-card-list', [
            'project_cash_advances' => $project_cash_advances
        ]);
    }
}
