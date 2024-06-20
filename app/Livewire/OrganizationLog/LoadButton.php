<?php

namespace App\Livewire\OrganizationLog;

use App\Models\Activity;
use Livewire\Component;

class LoadButton extends Component
{
    public $page;

    public $perPage;

    public $loadSome;

    public function mount($page = 1, $perPage = 1)
    {
        $this->page = $page + 1; //increment the page
        $this->perPage = $perPage;
        $this->loadSome = false; //show the button
    }

    public function loadMore()
    {
        $this->loadSome = true;
    }

    public function render()
    {

        if ($this->loadSome) {
            $groupValues = ['inflows', 'outflows', 'banks', 'funds'];

            $activities = Activity::organizationWide()
                ->whereGroupIn($groupValues)
                ->latest()
                // ->paginate($this->perPage);
                ->paginate($this->perPage, ['*'], null, $this->page);

            return view('livewire.organization-log.organization-logs', [
                'activities' => $activities,
            ]);
        } else {
            return view('livewire.organization-log.load-button');
        }
    }
}
