<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class ApproverModalSelect extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $organizationId;
    public $isAuthor;
    public $permissionModule;

    protected $rules = [
        
    ];

    public function mount($reviewableType, $reviewableId, $organizationId, $permissionModule = null)
    {
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
        $this->organizationId = $organizationId;
        $this->permissionModule = $permissionModule;
    }

    protected function approverPermission(): string
    {
        if ($this->permissionModule) {
            return "approver {$this->permissionModule}";
        } else {
            return 'approver ' . Str::kebab(
                Str::plural(class_basename($this->reviewableType))
            );
        }
    }

    public function render()
    {
        $module = $this->reviewableType::where('code', $this->reviewableId)
            ->where('organization_id', $this->organizationId)
            ->with('assignees')
            ->firstOrFail();

        $assignedUserIds = $module->assignees
            ->pluck('assignee_id')
            ->unique();

        $organization = Organization::find($this->organizationId);
        $userIds = $organization->users->pluck('id');

        $users = $organization->users; // mysql2
        $permissionName = $this->approverPermission();

        $approvers = $users->filter(function ($user) use ($permissionName, $assignedUserIds) {
            return $user->hasPermissionTo($permissionName)
                && ! $assignedUserIds->contains($user->id);
        });


        return view('livewire.core.document-trail.approver-modal-select', [
            'approvers' => $approvers,
        ]);
    }
}
