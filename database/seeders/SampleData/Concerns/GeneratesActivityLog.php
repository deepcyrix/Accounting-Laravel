<?php

namespace Database\Seeders\SampleData\Concerns;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;

trait GeneratesActivityLog
{
    protected function logSample(Model $model, string $description, string $event, Carbon $at, array $extra = [], ?User $actor = null): void
    {
        $properties = array_merge([
            'organization_id' => $model->organization_id ?? null,
            'column' => class_basename($model),
            'old' => null,
            'new' => null,
        ], $extra);
        $properties['organization_id'] = $model->organization_id ?? null;

        $causer = $actor ?? auth()->user();

        Activity::query()->updateOrCreate(
            [
                'subject_type' => $model->getMorphClass(),
                'subject_id' => $model->getKey(),
                'event' => $event,
                'description' => $description,
            ],
            [
                'log_name' => $model->getTable(),
                'causer_type' => $causer?->getMorphClass(),
                'causer_id' => $causer?->getKey(),
                'properties' => $properties,
                'batch_uuid' => null,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
    }
}
