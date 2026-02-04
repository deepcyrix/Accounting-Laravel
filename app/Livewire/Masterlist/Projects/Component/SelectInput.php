<?php

namespace App\Livewire\Masterlist\Projects\Component;

use App\Models\Project;
use Illuminate\Support\Str;
use Livewire\Component;

class SelectInput extends Component
{

    public $req;
    public $notDisabled;
    public $note;
    public $defaultValue;

    public function mount($req = false, $notDisabled = true, $note = null, $defaultValue = null)
    {
        $this->req = $req;
        $this->notDisabled = $notDisabled;
        $this->note = $note;
        $this->defaultValue = $defaultValue;
    }


    public function render()
    {
        $options = Project::organizationWide()
            ->select(['id','name','code'])
            ->where('is_active', true)
            ->get()
            ->sortByDesc(function($project) {
                // Ensures the data ending with 00000 is first
                return Str::endsWith($project->code, '00000') ? 1 : 0;
            });

        return view('livewire.masterlist.projects.component.select-input', [
            'options' => $options
        ]);
    }
}
