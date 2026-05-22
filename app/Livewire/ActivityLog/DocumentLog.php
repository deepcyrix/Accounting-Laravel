<?php

namespace App\Livewire\ActivityLog;

use App\Models\Activity;
use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

class DocumentLog extends Component
{
    public $model;
    public $activities;
    public $related = [];

    /**
     * Mount the component
     *
     * @param Model $model - The main model to track
     * @param array $related - Optional array of relationship names to include (e.g., ['lines', 'attachments'])
     */
    public function mount($model, $related = [])
    {
        $this->model = $model;
        $this->related = $related;
        $this->loadActivities();
    }

    private function resolveSubjects(): array
    {
        $subjects = [];

        // Main model
        $subjects[] = [
            'type' => get_class($this->model),
            'ids'  => [$this->model->id],
        ];

        // Related models
        foreach ($this->related as $relation) {
            if (!method_exists($this->model, $relation)) {
                continue;
            }

            $models = $this->model->{$relation};

            $models = $models instanceof \Illuminate\Support\Collection
                ? $models
                : collect($models);

            if ($models->isEmpty()) {
                continue;
            }

            $subjects[] = [
                'type' => get_class($models->first()),
                'ids'  => $models->pluck('id')->all(),
            ];
        }

        return $subjects;
    }

    /**
     * Load activities for main model and related models
     */
    private function loadActivities()
    {
        $subjects = $this->resolveSubjects();

        $this->activities = Activity::query()
            ->whereIn('event', ['document_created', 'document_updated'])
            ->where(function ($query) use ($subjects) {
                foreach ($subjects as $subject) {
                    $query->orWhere(function ($q) use ($subject) {
                        $q->where('subject_type', $subject['type'])
                        ->whereIn('subject_id', $subject['ids']);
                    });
                }
            })
            ->latest('created_at')
            ->get();
    }

    public function getIconColor($type)
    {
        return match ($type) {
            'document_created' => 'success',
            'document_updated' => 'info',
            default => 'secondary',
        };
    }

    public function getIcon($type)
    {
        return match ($type) {
            'document_created' => 'circle-plus',
            'document_updated' => 'edit',
            default => 'history',
        };
    }

    public function render()
    {
        return view('livewire.activity-log.document-log', [
            'activities' => $this->activities,
        ]);
    }
}
