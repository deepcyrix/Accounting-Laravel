<?php

namespace App\Livewire\Core\Organization;

use App\Models\Organization;
use App\Models\User;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class UsersTab extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public Organization $organization;
    public $search;

    public function render()
    {
        $userIds = $this->organization->users->pluck('id');
        $users = User::whereIn('id', $userIds)
            ->sortable()
            ->search($this->search)
            ->orderBy('last_seen', 'desc')
            ->paginate(10);
        
        return view('livewire.core.organization.users-tab', [
            'users' => $users
        ]);
    }
}
