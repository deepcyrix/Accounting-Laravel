<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Core\Assignee;
use App\Models\Core\Review;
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

    protected $rules = [
        'decision' => 'required|string|in:approved,request_change,rejected',
        'description' => 'nullable|string|max:1000',
    ];


    public function mount(
        $reviewableType, 
        $reviewableId, 
        $organizationId,
        $enableCreate = true
    )
    {
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
        $this->organizationId = $organizationId;
        $this->enableCreate = $enableCreate;
    }

    public function render()
    {
        $reviews = Review::where('reviewable_type', $this->reviewableType)
            ->where('reviewable_id', $this->reviewableId)
            ->latest('reviewed_at')
            ->get();

        $this->assignedReviewers = Assignee::where('assigneable_type', $this->reviewableType)
            ->where('assigneable_id', $this->reviewableId)
            ->where('type', 'reviewer')
            // ->pluck('assignee_id')
            ->get();
        $this->assignedApprovers = Assignee::where('assigneable_type', $this->reviewableType)
            ->where('assigneable_id', $this->reviewableId)
            ->where('type', 'approver')
            // ->pluck('assignee_id')
            ->get();

        return view('livewire.core.document-trail.document-trail-list', [
            'reviews' => $reviews,
        ]);
    }
}
