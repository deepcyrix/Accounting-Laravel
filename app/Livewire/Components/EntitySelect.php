<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class EntitySelect extends Component
{
    public $label_name;
    public $name;
    public $modelClass;
    public $valueColumn       = [];
    public $valueColumnBadgeMap = [];
    public $labelColumn       = 'id';
    public $filterColumn      = 'id';
    public $labelDependencies = [];
    public $displayColumn;          // deprecated — alias of labelColumn
    public $selectedValue     = '';
    public $displayValues     = [];
    public $hasSelection      = false;
    public $table_type        = 'livewire';

    public array $modelNamespaces = [
        'App\\Models',
        'App\\Models\\Test',
    ];

    public function mount(
        $label_name            = 'Select Entity',
        $name                  = 'entity',
        $modelClass,
        $valueColumn           = [],
        $valueColumnBadgeMap   = [],
        $displayColumn         = null,
        $labelColumn           = null,
        $filterColumn          = 'id',
        $labelDependencies     = [],
        $table_type            = 'livewire',
        array $modelNamespaces = []
    ): void {
        $this->label_name        = $label_name;
        $this->name              = $name;
        $this->modelClass        = $modelClass;
        $this->valueColumn       = $valueColumn;
        $this->valueColumnBadgeMap = $valueColumnBadgeMap;
        $this->filterColumn      = $filterColumn;
        $this->labelDependencies = $labelDependencies;
        $this->table_type        = $table_type;
        $this->labelColumn       = $labelColumn ?? $displayColumn ?? 'id';
        $this->displayColumn     = $this->labelColumn;

        if (!empty($modelNamespaces)) {
            $this->modelNamespaces = $modelNamespaces;
        }

        $this->loadDisplayValues();
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function baseQuery()
    {
        $query = (new $this->modelClass)->query();

        if (!empty($this->valueColumn) && is_array($this->valueColumn)) {
            foreach ($this->valueColumn as $field => $value) {
                $query->where($field, $value);
            }
        }

        return $query;
    }

    private function isRawColumn(): bool
    {
        $instance = new $this->modelClass;

        return $instance->isFillable($this->labelColumn)
            || array_key_exists($this->labelColumn, $instance->getCasts());
    }

    private function loadDisplayValues(): void
    {
        $query = $this->baseQuery();

        // --- Path 1: plain DB column ---
        if ($this->isRawColumn()) {
            $this->displayValues = $query
                ->whereNotNull($this->labelColumn)
                ->where($this->labelColumn, '!=', '')
                ->distinct()
                ->pluck($this->labelColumn, $this->filterColumn)
                ->map(fn ($label, $id) => [
                    'id'    => $id,
                    'label' => (string) $label,
                ])
                ->values()
                ->toArray();

            return;
        }

        // --- Path 2 & 3: accessor / computed attribute ---
        if (!empty($this->labelDependencies)) {
            $selectCols = array_unique(array_merge(
                ['id'],
                [$this->filterColumn],
                $this->labelDependencies
            ));
            $models = $query->get($selectCols);
        } else {
            $models = $query->get();
        }

        $this->displayValues = $models
            ->map(fn ($model) => [
                'id'    => $model->{$this->filterColumn},
                'label' => (string) ($model->{$this->labelColumn} ?? ''),
            ])
            ->filter(fn ($item) => $item['label'] !== '')
            ->unique('label')
            ->values()
            ->toArray();
    }
    public function getValueColumnBadgeProperty(): string
    {
        if (empty($this->valueColumn)) {
            return '';
        }

        return collect($this->valueColumn)
            ->map(function ($value, $key) {
                $map          = $this->valueColumnBadgeMap[$key] ?? [];
                $displayKey   = $map['key']   ?? $key;
                $displayValue = $map['value'] ?? $value;
                return "{$displayKey} = &quot;{$displayValue}&quot;";
            })
            ->implode(' &amp; ');
    }

    // -------------------------------------------------------------------------
    // Event listeners
    // -------------------------------------------------------------------------

    #[On('taskSelectChanged')]
    public function onTaskSelectChanged($data): void
    {
        if (($data['name'] ?? null) !== $this->name) {
            return;
        }

        $value = $data['value'] ?? '';
        $this->selectedValue = $value;
        $this->updatedSelectedValue($value);
    }

    #[On('clearEntityFilter')]
    public function resetSelection(): void
    {
        $this->selectedValue = '';
        $this->hasSelection  = false;

        $this->dispatch('resetTaskSelect', $this->name);

        if ($this->table_type === 'livewire') {
            $this->dispatch('entityFilterCleared');
        } else {
            $this->dispatch('filter-changed',
                name:   $this->name,
                value:  '',
                column: $this->filterColumn
            );
        }
    }

    // -------------------------------------------------------------------------
    // Livewire lifecycle
    // -------------------------------------------------------------------------

    public function updatedSelectedValue($value): void
    {
        if (!empty($value)) {
            $this->hasSelection = true;

            $selectedLabel = $value;
            foreach ($this->displayValues as $item) {
                if ((string) $item['id'] === (string) $value) {
                    $selectedLabel = $item['label'];
                    break;
                }
            }

            if ($this->table_type === 'livewire') {
                $this->dispatch('entityFilterApplied',
                    filter: [
                        'column'       => $this->filterColumn,
                        'value'        => $value,
                        'isForeignKey' => false,
                        'condition'    => $this->valueColumn,
                        'displayValue' => $selectedLabel,
                    ]
                );
                $this->dispatch('entityValueSelected', value: $value);
            } else {
                $this->dispatch('filter-changed',
                    name:         $this->name,
                    value:        $value,
                    column:       $this->filterColumn,
                    isForeignKey: false
                );
            }
        } else {
            $this->hasSelection = false;

            if ($this->table_type === 'livewire') {
                $this->dispatch('entityFilterCleared');
            } else {
                $this->dispatch('filter-changed',
                    name:   $this->name,
                    value:  '',
                    column: $this->filterColumn
                );
            }
        }
    }

    public function getDisplayValueProperty(): string
    {
        if (empty($this->selectedValue)) {
            return '';
        }

        foreach ($this->displayValues as $item) {
            if ((string) $item['id'] === (string) $this->selectedValue) {
                return $item['label'];
            }
        }

        return (string) $this->selectedValue;
    }

    public function render()
    {
        return view('livewire.components.entity-select', [
            'displayValues'    => $this->displayValues,
            'selectedValue'    => $this->selectedValue,
            'valueColumnBadge' => $this->valueColumnBadge,
        ]);
    }
}