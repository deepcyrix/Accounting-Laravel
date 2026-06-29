<?php

namespace App\Livewire\Core\DocumentTrail;

use App\Models\Core\Review;
use Livewire\Component;

class DocumentTrailForm extends Component
{
    public $reviewableType;
    public $reviewableId;
    public $organizationId;

    public $decision = '';
    public $description = '';

    public $isAuthor = false;
    public $permissionModule;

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
        // $this->isAuthor = $module && $module->creator_id == auser()->id; // Exempt the Creator
    }

    public function render()
    {
        // $module = $this->reviewableType::where('code', $this->reviewableId)->first();
        return view('livewire.core.document-trail.document-trail-form', [

        ]);
    }
}
