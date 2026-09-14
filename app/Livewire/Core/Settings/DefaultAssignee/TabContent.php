<?php

namespace App\Livewire\Core\Settings\DefaultAssignee;

use App\Models\Core\Settings\ApprovalPolicy;
use App\Models\Core\Settings\DefaultAssignee;
use App\Models\Organization;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On;

class TabContent extends Component
{

    public string $documentType;
    public $modelClass;

    // Reviewer / Approver state
    public array $reviewers = [];
    public array $approvers = [];
    public array $default_reviewers = [];
    public array $default_approvers = [];
    public bool $reviewerEnabled = true;
    public bool $approverEnabled = true;

    // Reviewer policy state
    public int $reviewerMinAssignable = 1;
    public ?int $reviewerMaxAssignable = null;
    public ?int $reviewerRequiredCount = null;
    public string $reviewerCompletionMode = 'all';

    // Approver policy state
    public int $approverMinAssignable = 1;
    public ?int $approverMaxAssignable = null;
    public ?int $approverRequiredCount = null;
    public string $approverCompletionMode = 'all';

    // Tab state
    public bool $isLoaded = false;

    public bool $isEnabled = true;

    public function mount(
        string $documentType,
        $modelClass
    )
    {
        $this->documentType = $documentType;
        $this->modelClass = $modelClass;

        $this->loadSettings();
    }

    #[On('tab-activated')]
    public function onTabActivated($activeModule = null)
    {
        if ($activeModule === $this->documentType && !$this->isLoaded) {
            $this->loadTabData();
            $this->isLoaded = true;
            $this->dispatch('render_select2');
        }
    }


    protected function loadSettings(): void
    {
        $organization = auser()->organization;
        // Reviewers
        $reviewer = DefaultAssignee::query()
            ->where('organization_id', $organization->id)
            ->where('document_type', $this->documentType)
            ->where('type', 'reviewer')
            ->first();

        if ($reviewer) {
            $this->reviewerEnabled = $reviewer->enabled;
            $this->default_reviewers = $reviewer->user_ids ?? [];
        }

        // Approvers
        $approver = DefaultAssignee::query()
            ->where('organization_id', $organization->id)
            ->where('document_type', $this->documentType)
            ->where('type', 'approver')
            ->first();

        if ($approver) {
            $this->approverEnabled = $approver->enabled;
            $this->default_approvers = $approver->user_ids ?? [];
        }

        // Reviewer Approval Policy
        $reviewerPolicy = ApprovalPolicy::query()
            ->where('organization_id', $organization->id)
            ->where('type', 'reviewer')
            ->where('document_type', $this->documentType)
            ->first();

        if ($reviewerPolicy) {
            $this->reviewerMinAssignable  = $reviewerPolicy->min_assignable;
            $this->reviewerMaxAssignable  = $reviewerPolicy->max_assignable;
            $this->reviewerRequiredCount  = $reviewerPolicy->required_count;
            $this->reviewerCompletionMode = $reviewerPolicy->completion_mode;
        }

        // Approver Approval Policy
        $approverPolicy = ApprovalPolicy::query()
            ->where('organization_id', $organization->id)
            ->where('type', 'approver')
            ->where('document_type', $this->documentType)
            ->first();

        if ($approverPolicy) {
            $this->approverMinAssignable  = $approverPolicy->min_assignable;
            $this->approverMaxAssignable  = $approverPolicy->max_assignable;
            $this->approverRequiredCount  = $approverPolicy->required_count;
            $this->approverCompletionMode = $approverPolicy->completion_mode;
        }

        if ($approverPolicy && $reviewerPolicy) {
            $this->isEnabled = $approverPolicy->is_enabled;
        }

    }

    public function loadTabData(): void
    {
        $organization = Organization::find(auser()->organization->id);
        $users = $organization->users;

        // Hide backoffice users from dropdowns
        $users = $users->filter(fn ($user) => $user->type !== 'backoffice');

        $reviewPermissionName = "review {$this->documentType}";
        $approverPermissionName = "approver {$this->documentType}";

        $reviewersCollection = $users->filter(function ($user) use ($reviewPermissionName) {
            return $user->hasPermissionTo($reviewPermissionName);
        });

        $approversCollection = $users->filter(function ($user) use ($approverPermissionName) {
            return $user->hasPermissionTo($approverPermissionName);
        });

        // Convert to array format for view rendering
        $this->reviewers = $reviewersCollection->map(function ($user) {
            return [
                'id' => $user->id,
                'full_name' => $user->full_name,
            ];
        })->toArray();

        $this->approvers = $approversCollection->map(function ($user) {
            return [
                'id' => $user->id,
                'full_name' => $user->full_name,
            ];
        })->toArray();
    }

    public function render()
    {
        $this->loadTabData();

        return view('livewire.core.settings.default-assignee.tab-content',[
            'reviewers' => $this->reviewers,
            'approvers' => $this->approvers,
        ]);
    }
}
