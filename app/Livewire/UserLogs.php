<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\User;
use Livewire\Component;

class UserLogs extends Component
{
    public $amount = 10; // initial number of data to load

    public function authorize($ability = null, $arguments = [])
    {
        return auth()->check(); // Allow access only for authenticated users
    }

    public function render()
    {
        $user = User::find(auser()->id);

        $activities = Activity::organizationWide()
            ->where('causer_type', User::class)
            ->where('causer_id', auser()->id)
            ->latest()
            ->paginate($this->amount);

        return view('livewire.user-logs', compact('activities'));
    }

    public function load()
    {
        $this->amount += 10; //another 10 data to load
    }
}
