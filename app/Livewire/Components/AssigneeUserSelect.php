<?php

namespace App\Livewire\Components;

use App\Models\Organization;
use Livewire\Component;

class AssigneeUserSelect extends Component
{

    public $label_name;
    public $name;
    public $select_id;

    public $permissionModule;
    public $type;

    public function mount(
        $label_name = "Assignee", 
        $name = "assignee_select", 
        $select_id = "assigneeFilterSelect", 
        $permissionModule = null,
        $type = null

    )
    {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->select_id = $select_id;
        $this->permissionModule = $permissionModule;
        $this->type = $type;
    }

    protected function assigneePermission(): string
    {
        return "{$this->type} {$this->permissionModule}"; // review payment-requests etc..
    }

    public function render()
    {
        $organization = auser()->organization;
        $users = $organization->users; // mysql2
        $permissionName = $this->assigneePermission();

        $assignees = $users->filter(function ($user) use ($permissionName) {
            return $user->hasPermissionTo($permissionName);
        });

        return view('livewire.components.assignee-user-select', [
            'assignees' => $assignees,
        ]);
    }
}
