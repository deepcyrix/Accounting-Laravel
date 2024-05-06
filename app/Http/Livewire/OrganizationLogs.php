<?php

namespace App\Http\Livewire;

use App\Models\Activity;
use Livewire\Component;

class OrganizationLogs extends Component
{
    public $amount = 10; // initial number of data to load

    public function authorize()
    {
        return auth()->check(); // Allow access only for authenticated users
    }

    public function render()
    {
        $groupValues = ['inflows', 'outflows', 'banks', 'funds'];
        $activities = Activity::organizationWide()
            // ->whereHas('subject',function($query){
            //     $query->whereNotNull('id');
            // })
            ->whereGroupIn($groupValues)
            ->latest()
            ->paginate($this->amount);

        return view('livewire.organization-logs', compact('activities'));
    }

    public function load()
    {
        $this->amount += 10; //another 10 data to load
    }
}
