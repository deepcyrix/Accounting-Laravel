<?php

namespace App\Livewire\Core\Review;

use App\Models\Core\Review;
use Livewire\Component;

class ReviewForm extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $organizationId;

    public $decision = '';
    public $description = '';

    public $isAuthor;

    protected $rules = [
        'decision' => 'required|string|in:approved,needs_revision,comment',
        'description' => 'nullable|string',
    ];

    public function mount($reviewableType, $reviewableId, $organizationId)
    {
        $this->reset(['decision', 'description']);
        $this->reviewableType = $reviewableType;
        $this->reviewableId = $reviewableId;
        $this->organizationId = $organizationId;

        // Fetch the module
        $module = $this->reviewableType::where('code', $this->reviewableId)->first();
        $this->isAuthor = $module && $module->creator_id == auser()->id;
    }

    public function render()
    {
        // $module = $this->reviewableType::where('code', $this->reviewableId)->first();
        return view('livewire.core.review.review-form', [

        ]);
    }
}
