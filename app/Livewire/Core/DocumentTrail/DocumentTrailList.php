<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Core\Assignee;
use App\Models\Core\Review;
use Illuminate\Support\Str;
use Livewire\Component;

class DocumentTrailList extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $organizationId;

    public $assignedReviewers = [];
    public $assignedApprovers = [];

    public $decision;
    public $description;

    public $enableCreate;
    public $enableRequest;
    public $permissionModule;

    protected $rules = [
        'decision' => 'required|string|in:approved,request_change,rejected',
        'description' => 'nullable|string|max:1000',
    ];


    public function mount(
        $reviewableType, 
        $reviewableId, 
        $organizationId,
        $enableCreate = true,
        $permissionModule = null
    )
    {
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
        $this->organizationId = $organizationId;
        $this->enableCreate = $enableCreate;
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

    public function render()
    {
        $approverPermission = "review {$this->moduleName()}";

        $reviews = Review::where('reviewable_type', $this->reviewableType)
            ->where('reviewable_id', $this->reviewableId)
            ->orderBy('reviewed_at')
            ->orderBy('created_at')
            ->get();

        $this->assignedReviewers = Assignee::where('assigneable_type', $this->reviewableType)
            ->where('assigneable_id', $this->reviewableId)
            ->where('type', 'reviewer')
            ->orderBy('assigned_date')
            ->orderBy('created_at')
            ->get();
        $this->assignedApprovers = Assignee::where('assigneable_type', $this->reviewableType)
            ->where('assigneable_id', $this->reviewableId)
            ->where('type', 'approver')
            ->orderBy('assigned_date')
            ->orderBy('created_at')
            ->get();

        return view('livewire.core.document-trail.document-trail-list', [
            'reviews' => $reviews,
            'approverPermission' => $approverPermission
        ]);
    }
}
