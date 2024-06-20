<?php

namespace App\Livewire\UserLog;

use App\Models\Activity;
use App\Models\User;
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
                ->where('causer_type', User::class)
                ->where('causer_id', auser()->id)
                ->latest()
                ->paginate($this->perPage, ['*'], null, $this->page);

            return view('livewire.user-log.user-logs', [
                'activities' => $activities,
            ]);
        } else {
            return view('livewire.user-log.load-button');
        }
    }
}
