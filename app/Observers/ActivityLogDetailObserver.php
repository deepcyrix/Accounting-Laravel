<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class ActivityLogDetailObserver
{
    /**
     * Handle the model "created" event.
     *
     * @return void
     */
    public function created(Model $model)
    {
        // activity()
        //     ->performedOn($model)
        //     ->useLog($model->getTable())
        //     ->causedBy(auser())
        //     ->event('document_created')
        //     ->withProperties([
        //         'type' => 'document_created',
        //         'organization_id' => $model->organization->id,
        //         'summary' => [
        //             'title' => class_basename($model) . ' Created',
        //             'icon' => 'circle-plus',
        //             'color' => 'success',
        //             'description' => "{user} created a new " . strtolower(class_basename($model)),
        //         ],
        //         'changes' => [],
        //     ])
        //     ->log(class_basename($model) . ' Created');
    }

    /**
     * Handle the model "updated" event.
     *
     * @return void
     */
    public function updated(Model $model)
    {
        // Get loggable columns from model or use default ignored list
        $loggableConfig = $model->getLoggable() ?? [];

        // If no loggable config, track all except system columns
        if (empty($loggableConfig)) {
            $ignored = ['updated_at', 'created_at', 'deleted_at'];
            $dirty = collect($model->getDirty())->except($ignored);
        } else {
            // Only track columns defined in loggable
            $dirty = collect($model->getDirty())->only(array_keys($loggableConfig));
        }

        $changes = $dirty
            ->map(function ($newValue, $field) use ($model, $loggableConfig) {
                // Get label and type from config or generate default
                $config = $loggableConfig[$field] ?? [];
                $label = $config['label'] ?? str($field)->replace('_', ' ')->title();
                $type = $config['type'] ?? 'string';

                $oldValue = $model->getOriginal($field);

                // Format values based on type, with relationship support
                $formattedOld = $this->formatValue($oldValue, $type, $model, $field, $config);
                $formattedNew = $this->formatValue($newValue, $type, $model, $field, $config);

                return [
                    'field' => $field,
                    'label' => $label,
                    'type' => $type,
                    'old' => $formattedOld,
                    'new' => $formattedNew,
                ];
            })
            ->values();

        if ($changes->isEmpty()) {
            return;
        }

        // Determine change type and description
        $changeCount = $changes->count();
        $firstFieldLabel = $changes->first()['label'];

        $description = $changeCount === 1
            ? "{user} updated {field}"
            : "{user} updated {count} fields";

        $title = $changeCount === 1
            ? "{$firstFieldLabel} Updated"
            : "Document {$model->code} Updated";

        activity()
            ->performedOn($model)
            ->useLog($model->getTable())
            ->causedBy(auser())
            ->event('document_updated')
            ->withProperties([
                'type' => 'document_updated',
                'organization_id' => $model->organization?->id ?? auser()->organization->id,
                'summary' => [
                    'title' => $title,
                    'icon' => 'edit',
                    'color' => 'info',
                    'description' => $description,
                    'placeholders' => [
                        'field' => $firstFieldLabel,
                        'count' => $changeCount,
                    ],
                ],
                'changes' => $changes,
            ])
            ->log($title);
    }

    /**
     * Format value based on column type, with support for relationship resolution
     */
    private function formatValue($value, $type = 'string', Model $model = null, string $field = null, array $config = []): string
    {
        if ($value === null) {
            return '—';
        }

        // Handle relationship resolution
        if ($model && $field && isset($config['relation']) && isset($config['attribute'])) {
            return $this->resolveRelationAttribute($model, $field, $value, $config['relation'], $config['attribute']);
        }

        // Handle option/enum type with optional custom mappings
        if ($type === 'option') {
            // Check if custom options mapping is provided
            if (isset($config['options']) && is_array($config['options'])) {
                return $config['options'][(string) $value] ?? $this->humanizeOptionValue((string) $value);
            }
            // Auto-convert snake_case to Title Case
            return $this->humanizeOptionValue((string) $value);
        }

        return match ($type) {
            'date' => \Carbon\Carbon::parse($value)->format('F d, Y'),
            'datetime' => \Carbon\Carbon::parse($value)->format('F d, Y g:i A'),
            'decimal' => number_format((float) $value, 2),
            'int' => (int) $value,
            'boolean' => $value ? 'Yes' : 'No',
            default => (string) $value,
        };
    }

    /**
     * Convert snake_case or kebab-case to Title Case
     * Example: domestic_purchase_of_goods → Domestic Purchase Of Goods
     */
    private function humanizeOptionValue(string $value): string
    {
        // Replace underscores and hyphens with spaces
        $humanized = str_replace(['_', '-'], ' ', $value);
        // Capitalize each word
        return ucwords(strtolower($humanized));
    }

    /**
     * Resolve a related model's attribute value
     * Used to display meaningful data instead of foreign key IDs
     */
    private function resolveRelationAttribute(Model $model, string $field, $id, string $relation, string $attribute): string
    {
        if (!$id) {
            return '—';
        }

        // Try to resolve the related model
        try {
            // Check if the model has the relation method
            if (!method_exists($model, $relation)) {
                return (string) $id;
            }

            // Get the related model's class
            $relationMethod = $model->{$relation}();
            $relatedModel = $relationMethod->getRelated();
            $relatedInstance = $relatedModel->find($id);

            if (!$relatedInstance) {
                return "[ID: {$id}]";
            }

            // Get the attribute, fallback to 'name' or 'code' if not found
            if ($relatedInstance->hasAttribute($attribute)) {
                return (string) $relatedInstance->{$attribute};
            } elseif ($relatedInstance->hasAttribute('code')) {
                return (string) $relatedInstance->code;
            }

            return (string) $id;
        } catch (\Exception $e) {
            return (string) $id;
        }
    }

    /**
     * Handle the model "deleted" event.
     *
     * @return void
     */
    public function deleted(Model $model)
    {

    }

    /**
     * Handle the model "restored" event.
     *
     * @return void
     */
    public function restored(Model $model)
    {

    }
}
