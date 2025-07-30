<?php

namespace App\Livewire\Reports\FilterComponents;

use App\Models\Project;
use Livewire\Component;

class ProjectSelect extends Component
{

    public $projects = [];

    public $name;

    public $requestProject;

    public function mount(string $name = 'project', $requestProject)
    {
        $this->name = $name;
        $this->requestProject = $requestProject;
    }

    public function render()
    {
        $this->projects = Project::organizationWide()->get();

        return view('livewire.reports.filter-components.project-select');
    }
}
