<?php

namespace App\Livewire\ActivityLog;

use App\Models\Activity;
use Livewire\Component;
use Livewire\Attributes\On; 

class ActivityLogs extends Component
{
    public $model;
    public $modelId;

    protected $listeners = ['showActivityLog' => 'loadActivityLog'];

    // #[On('showActivityLog')] 
    public function loadActivityLog($model, $modelId)
    {
        $this->model = $model;
        $this->modelId = $modelId;
        // You can now load the activity log data based on the model and ID
    }

    public function render()
    {
        $activities = Activity::where('subject_type', $this->model)
                        ->where('subject_id', $this->modelId)
                        ->latest()
                        ->get();
        return view('livewire.activity-log.activity-logs', compact('activities'));
    }
}