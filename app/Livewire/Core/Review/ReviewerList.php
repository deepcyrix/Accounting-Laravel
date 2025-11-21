<?php

namespace App\Livewire\Core\Review;

use App\Models\Core\Review;
use Livewire\Component;

class ReviewerList extends Component
{

    public $reviewableType;
    public $reviewableId;
    public $organizationId;

    public $decision;
    public $description;

    public $enableCreate;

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

        return view('livewire.core.review.reviewer-list', [
            'reviews' => $reviews,
        ]);
    }
}
