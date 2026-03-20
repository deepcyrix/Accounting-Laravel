<?php
// primecc\app\Http\Livewire\TaskSelect.php
namespace App\Livewire;

use Livewire\Component;

class TaskSelect extends Component
{
    public $name;
    public $label;
    public $options = [];
    public $selected;
    public $placeholder = 'Select...';
    public $searchable = false;
    public $clearable = false;
    public $multiple = false;
    public $required = false;
    public $disabled = false;
    public $optionTemplate = null; // 'avatar', 'icon', etc.
    public $allowClear = true;
    public $dropdownParent = null;
    public $search = '';

    // For cascading dropdowns
    public $dependent = false;
    public $dependsOn = null;
    public $dependsOnValue = null;
    public $loadUrl = null;

    // For edit mode preselection
    public $preselected = null;

    protected $listeners = [
        'resetTaskSelect'          => 'resetSelection',
        'setTaskSelect'            => 'setSelection',
        'updateTaskSelectOptions'  => 'updateOptions',
        'dependentUpdated'         => 'loadDependentOptions',
    ];

    public function mount()
    {
        if ($this->multiple) {
            $this->selected = $this->selected ?? [];
            if ($this->preselected !== null && is_array($this->preselected)) {
                $this->selected = $this->preselected;
            }
        } else {
            $this->selected = $this->selected ?? '';
            if ($this->preselected !== null && !is_array($this->preselected)) {
                $this->selected = $this->preselected;
            }
        }
    }

    public function selectOption($value)
    {
        if ($this->disabled) return;

        if ($this->multiple) {
            if (in_array($value, $this->selected)) {
                $this->selected = array_values(array_diff($this->selected, [$value]));
            } else {
                $this->selected[] = $value;
            }
        } else {
            $this->selected = $value;
        }

        $this->dispatch('taskSelectChanged', [
            'name'     => $this->name,
            'value'    => $this->selected,
            'multiple' => $this->multiple,
        ]);

        if ($this->dependent && $this->dependsOn) {
            $this->dispatch('dependentUpdated', [
                'field'  => $this->dependsOn,
                'value'  => $this->selected,
                'target' => $this->name,
            ]);
        }
    }

    public function removeOption($value)
    {
        if ($this->disabled) return;

        if ($this->multiple) {
            $this->selected = array_values(array_diff($this->selected, [$value]));

            $this->dispatch('taskSelectChanged', [
                'name'     => $this->name,
                'value'    => $this->selected,
                'multiple' => $this->multiple,
            ]);
        }
    }

    public function clearSelection()
    {
        if ($this->disabled) return;

        $this->selected = $this->multiple ? [] : '';

        $this->dispatch('taskSelectChanged', [
            'name'     => $this->name,
            'value'    => $this->selected,
            'multiple' => $this->multiple,
            'cleared'  => true,
        ]);
    }

    public function resetSelection($name = null)
    {
        if ($name === null || $name === $this->name) {
            $this->clearSelection();
        }
    }

    public function setSelection($name, $value)
    {
        if ($name === $this->name) {
            $this->selected = $value;
        }
    }

    public function updateOptions($name, $options)
    {
        if ($name === $this->name) {
            $this->options = $options;
        }
    }

    public function loadDependentOptions($data)
    {
        if ($this->dependent && $this->dependsOn === $data['field'] && $this->loadUrl) {
            $this->dependsOnValue = $data['value'];
            $this->clearSelection();

            $this->dispatch('loadDependentOptions', [
                'target' => $this->name,
                'url'    => $this->loadUrl,
                'value'  => $data['value'],
            ]);
        }
    }

    public function getFilteredOptionsProperty()
    {
        if (empty($this->search)) {
            return $this->options;
        }

        $searchTerm = strtolower($this->search);
        return array_filter($this->options, function ($option, $key) use ($searchTerm) {
            $text = is_array($option) ? ($option['text'] ?? $key) : $option;
            return str_contains(strtolower($text), $searchTerm);
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function render()
    {
        return view('livewire.task-select');
    }
}