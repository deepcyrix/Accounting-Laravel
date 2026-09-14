<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Core\Settings\DefaultAssignee;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class ReviewerModalSelect extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $organizationId;
    public $isAuthor;
    public $permissionModule;

    public array $default_reviewers = [];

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

    protected function reviewerPermission(): string
    {
        return "review {$this->moduleName()}";
    }

    protected function loadSettings(): void
    {
        // Reviewers
        $reviewer = DefaultAssignee::query()
            ->where('organization_id', $this->organizationId)
            ->where('document_type', $this->moduleName())
            ->where('type', 'reviewer')
            ->first();

        if ($reviewer) {
            // $this->reviewerEnabled = $reviewer->enabled;
            $this->default_reviewers = $reviewer->user_ids ?? [];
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

        $permissionName = $this->reviewerPermission();

        $reviewers = $users->filter(function ($user) use ($permissionName, $assignedUserIds, $creatorId) {
            return $user->hasPermissionTo($permissionName)
                && ! $assignedUserIds->contains($user->id)
                // && $user->id !== $creatorId // Exempt the Creator
                ;
        });

        $this->loadSettings();

        return view('livewire.core.document-trail.reviewer-modal-select', [
            'reviewers' => $reviewers,
        ]);
    }
}
