<?php
namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Str;

class EntitySelect extends Component
{
    public $label_name;
    public $name;
    public $modelClass;
    public $valueColumn = [];
    public $displayColumn = 'id';
    public $selectedValue = '';
    public $displayValues = [];
    public $hasSelection = false;
    public $isForeignKey = false;
    public $table_type = 'livewire';

    public function mount(
        $label_name = "Select Entity",
        $name = 'entity',
        $modelClass,
        $valueColumn = [],
        $displayColumn = 'id',
        $table_type = 'livewire'
    ) {
        $this->label_name = $label_name;
        $this->name = $name;
        $this->modelClass = $modelClass;
        $this->valueColumn = $valueColumn;
        $this->displayColumn = $displayColumn;
        $this->table_type = $table_type;
        $this->isForeignKey = Str::endsWith($this->displayColumn, '_id');
        $this->loadDisplayValues();
    }

    private function loadDisplayValues()
    {
        $model = new $this->modelClass;
        $query = $model->query();

        if (!empty($this->valueColumn) && is_array($this->valueColumn)) {
            foreach ($this->valueColumn as $field => $value) {
                $query->where($field, $value);
            }
        }

        if ($this->isForeignKey) {
            $this->loadForeignKeyValues($query);
        } else {
            $this->displayValues = $query->whereNotNull($this->displayColumn)
                ->where($this->displayColumn, '!=', '')
                ->distinct()
                ->pluck($this->displayColumn)
                ->map(function($value) {
                    return ['id' => $value, 'label' => (string)$value];
                })
                ->values()
                ->toArray();
        }
    }

    private function loadForeignKeyValues($query)
    {
        $relatedModelName = Str::studly(Str::before($this->displayColumn, '_id'));
        $relatedModelClass = "App\\Models\\Test{$relatedModelName}";

        $foreignKeyValues = $query->whereNotNull($this->displayColumn)
            ->where($this->displayColumn, '!=', '')
            ->distinct()
            ->pluck($this->displayColumn)
            ->toArray();

        if (class_exists($relatedModelClass) && !empty($foreignKeyValues)) {
            $relatedValues = $relatedModelClass::whereIn('id', $foreignKeyValues)
                ->pluck('name', 'id')
                ->toArray();

            $this->displayValues = [];
            foreach ($relatedValues as $id => $name) {
                $this->displayValues[] = ['id' => $id, 'label' => $name];
            }
        } else {
            $this->displayValues = array_map(function($value) {
                return ['id' => $value, 'label' => (string)$value];
            }, $foreignKeyValues);
        }
    }

    #[On('clearEntityFilter')]
    public function resetSelection()
    {
        $this->selectedValue = '';
        $this->hasSelection = false;

        if ($this->table_type === 'livewire') {
            $this->dispatch('entityFilterCleared');
        } else {
            $this->dispatch('filter-changed',
                name: $this->name,
                value: '',
                column: $this->displayColumn
            );
        }
    }

    public function updatedSelectedValue($value)
    {
        if (!empty($value)) {
            $this->hasSelection = true;

            $selectedLabel = $value;
            foreach ($this->displayValues as $item) {
                if ($item['id'] == $value) {
                    $selectedLabel = $item['label'];
                    break;
                }
            }

            if ($this->table_type === 'livewire') {
                $this->dispatch('entityFilterApplied',
                    filter: [
                        'column' => $this->displayColumn,
                        'value' => $value,
                        'isForeignKey' => $this->isForeignKey,
                        'condition' => $this->valueColumn,
                        'displayValue' => $selectedLabel
                    ]
                );
                $this->dispatch('entityValueSelected', value: $value);
            } else {
                $this->dispatch('filter-changed',
                    name: $this->name,
                    value: $value,
                    column: $this->displayColumn,
                    isForeignKey: $this->isForeignKey
                );
            }
        } else {
            $this->hasSelection = false;

            if ($this->table_type === 'livewire') {
                $this->dispatch('entityFilterCleared');
            } else {
                $this->dispatch('filter-changed',
                    name: $this->name,
                    value: '',
                    column: $this->displayColumn
                );
            }
        }
    }

    public function getDisplayValueProperty()
    {
        if (empty($this->selectedValue)) return '';

        foreach ($this->displayValues as $item) {
            if ($item['id'] == $this->selectedValue) {
                return $item['label'];
            }
        }

        return $this->selectedValue;
    }

    public function render()
    {
        return view('livewire.components.entity-select', [
            'displayValues' => $this->displayValues
        ]);
    }
}
