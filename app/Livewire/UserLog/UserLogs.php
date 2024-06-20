<?php

namespace App\Livewire\UserLog;

use App\Models\Activity;
use App\Models\User;
use Livewire\Component;

class UserLogs extends Component
{
    public $page = 1;

    public $perPage = 10;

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
            ->paginate($this->perPage, ['*'], null, $this->page);

        return view('livewire.user-log.user-logs', compact('activities'));
    }
}
