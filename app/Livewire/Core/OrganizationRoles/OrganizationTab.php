<?php

namespace App\Livewire\Core\OrganizationRoles;

use App\Helpers\CollectionHelper;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class OrganizationTab extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $user_id;

    public $search = '';

    public function mount($user_id)
    {
        $this->user_id = $user_id;
    }
    public function render()
    {
        $user = User::where('id',decrypt($this->user_id))
            ->with([
                'organizations',
                'organizations.roles'
            ])
            ->first();

        $data = $user
            ->organizations()
            ->search($this->search)
            ->get();
        $user_organizations = CollectionHelper::paginate($data, 10);
        $assignedOrgIds = $user->organizations()->pluck('organizations.id');
        $organizations = Organization::where('status', 'active')
            ->whereNotIn('id', $assignedOrgIds)
            ->get();

        $roleOrganizations = [];
        foreach ($user_organizations as $organization)
        {
            setPermissionsTeamId($organization->id);
            // $roles = Role::where('active_organization_id', $organization->id)->get();
            $userRoles = $user->roles()->pluck('name')->toArray();
            $roleOrganizations[$organization->code] = $userRoles;
            
            
        }
        setPermissionsTeamId(auser()->organization->id);

        return view('livewire.core.organization-roles.organization-tab',[
            'user' => $user,
            'user_organizations' => $user_organizations,
            'roleOrganizations' => $roleOrganizations,
            'organizations' => $organizations,
        ]);
    }
}
