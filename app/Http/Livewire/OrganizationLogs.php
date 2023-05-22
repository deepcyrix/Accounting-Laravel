<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Activity;

class OrganizationLogs extends Component
{

    public $amount = 10; // initial number of data to load

    public function authorize()
    {
        return auth()->check(); // Allow access only for authenticated users
    }

    public function render()
    {
        $activities = Activity::organizationWide()
            ->latest()
            ->paginate($this->amount);


        return view('livewire.organization-logs', compact('activities'));
    }

    public function load()
    {
        $this->amount += 10; //another 10 data to load
    }

}
