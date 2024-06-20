<?php

namespace App\Livewire\OrganizationLog;

use App\Models\Activity;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationLogs extends Component
{
    use WithPagination;

    public $page = 1;

    public $perPage = 10;

    protected $listeners = ['load-more'];

    public function authorize($ability = null, $arguments = [])
    {
        return auth()->check();
    }

    public function render()
    {
        $groupValues = ['inflows', 'outflows', 'banks', 'funds'];

        $activities = Activity::organizationWide()
            ->whereGroupIn($groupValues)
            ->latest()
            // ->paginate($this->perPage);
            ->paginate($this->perPage, ['*'], null, $this->page);

        return view('livewire.organization-log.organization-logs', [
            'activities' => $activities,
        ]);
    }

    // public function loadMore()
    // {
    //     $this->perPage += 10;
    // }
}
