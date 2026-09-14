<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Core\Settings\DefaultAssignee;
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

    public array $default_approver = [];
    protected $rules = [

    ];

    public function mount($reviewableType, $reviewableId, $organizationId, $permissionModule = null)
    {
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
        $this->organizationId = $organizationId;
        $this->permissionModule = $permissionModule;
    }

    public function moduleName(): string
    {
        if ($this->permissionModule) {
            return "{$this->permissionModule}";
        } else {
            return Str::kebab(
                Str::plural(class_basename($this->reviewableType))
            );
        }
    }

    protected function approverPermission(): string
    {
        return "approver {$this->moduleName()}";
    }

    protected function loadSettings(): void
    {
        // Approvers
        $approver = DefaultAssignee::query()
            ->where('organization_id', $this->organizationId)
            ->where('document_type', $this->moduleName())
            ->where('type', 'approver')
            ->first();

        if ($approver) {
            // $this->reviewerEnabled = $reviewer->enabled;
            $this->default_approver = $approver->user_ids ?? [];
        }
    }

    public function render()
    {
        $module = $this->reviewableType::where('code', $this->reviewableId)
            ->where('organization_id', $this->organizationId)
            ->with('assignees')
            ->firstOrFail();

        $creatorId = $module->creator_id;

        $assignedUserIds = $module->assignees
            ->pluck('assignee_id')
            ->unique();

        $organization = Organization::find($this->organizationId);
        $userIds = $organization->users->pluck('id');

        $users = $organization->users; // mysql2

        // Hide backoffice users from dropdowns
        $users = $users->filter(fn ($user) => $user->type !== 'backoffice');

        $permissionName = $this->approverPermission();

        $approvers = $users->filter(function ($user) use ($permissionName, $assignedUserIds, $creatorId) {
            return $user->hasPermissionTo($permissionName)
                && ! $assignedUserIds->contains($user->id)
                && $user->id !== $creatorId;
        });

        $this->loadSettings();

        return view('livewire.core.document-trail.approver-modal-select', [
            'approvers' => $approvers,
        ]);
    }
}
