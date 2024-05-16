<?php

namespace App\Http\Livewire;

use App\Models\Activity;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationLogs extends Component
{
    use WithPagination;

    public $perPage = 10;

    protected $listeners = ['loadMore'];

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
            ->paginate($this->perPage);

        return view('livewire.organization-logs', [
            'activities' => $activities,
        ]);
    }

    public function loadMore()
    {
        $this->perPage += 10;
    }
}
