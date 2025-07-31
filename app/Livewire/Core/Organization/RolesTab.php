<?php

namespace App\Livewire\Core\Organization;

use App\Models\Organization;
use App\Models\Role;
use Livewire\Component;

class RolesTab extends Component
{
    public Organization $organization;
    public $search;

    public function render()
    {
        $roles = Role::
            where('active_organization_id', $this->organization->id)
            ->search($this->search)
            ->latest()
            ->paginate(10);


        return view('livewire.core.organization.roles-tab', [
            'roles' => $roles
        ]);
    }
}
