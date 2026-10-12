<?php

namespace App\Livewire\SearchSelectVault;

use Livewire\Component;

class SearchSelect extends Component
{
    /** Identifier the parent listens on (e.g. "lq_supplier_0"). */
    public $name;

    /** Fully-qualified model class to search against. */
    public $searchModel;

    /** Columns the search term is matched against. */
    public $searchColumns = [];

    /** Attribute (or accessor) used as the display text. */
    public $displayAttribute = 'name';

    /** Optional query scope to apply, e.g. "organizationWide". */
    public $scope = null;

    /** Additional where constraints, e.g. ['is_active' => true]. */
    public $conditions = [];

    /** Canonical text of the current selection, mirrored to the parent. */
    public $text = '';

    /** Selected record id, or null when the text is unlinked. */
    public $selectedId = null;

    public $label = null;
    public $entityLabel = 'record';
    public $placeholder = 'Type to search...';
    public $disabled = false;
    public $required = false;

    /** Show the "add as new" action in the suggestion list. */
    public $allowCreate = false;

    /** Name of the component in create-fragment/ to render, e.g. "create-vendor". */
    public $creationFragment = null;

    public $showCreateFragment = false;

    /** Text handed to the creation fragment when the modal opens. */
    public $pendingText = '';

    public $minChars = 2;
    public $limit = 10;

    protected $listeners = [
        'searchSelectCreated' => 'onFragmentCreated',
        'searchSelectCloseFragment' => 'closeCreateFragment',
    ];

    public function mount()
    {
        $this->text = trim((string) ($this->text ?? ''));
    }

    /**
     * Look up suggestions. Read-only: nothing here mutates state, so the
     * component never re-renders while the user is typing.
     */
    public function suggest($term): array
    {
        $this->skipRender();

        if ($this->disabled) {
            return [];
        }

        $term = trim((string) $term);

        if (mb_strlen($term) < (int) $this->minChars) {
            return [];
        }

        $modelClass = $this->searchModel;
        $columns = array_values(array_filter((array) $this->searchColumns));

        if (! is_string($modelClass) || ! class_exists($modelClass) || $columns === []) {
            return [];
        }

        $needle = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $this->newQuery()
            ->where(function ($group) use ($columns, $needle) {
                foreach ($columns as $position => $column) {
                    $position === 0
                        ? $group->where($column, 'like', $needle)
                        : $group->orWhere($column, 'like', $needle);
                }
            })
            ->limit((int) $this->limit)
            ->get()
            ->map(function ($model) {
                $text = trim((string) $model->{$this->displayAttribute});

                return $text === '' ? null : ['id' => $model->getKey(), 'text' => $text];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Link to an existing record. The display text is re-read from the database
     * rather than trusted from the browser.
     */
    public function pick($id): array
    {
        if ($this->disabled) {
            return ['id' => $this->selectedId, 'text' => $this->text];
        }

        $record = $this->findRecord($id);

        if (! $record) {
            return ['id' => $this->selectedId, 'text' => $this->text];
        }

        $this->apply($record->getKey(), trim((string) $record->{$this->displayAttribute}));

        return ['id' => $this->selectedId, 'text' => $this->text];
    }

    /** Keep the typed text without linking it to a record. */
    public function useAsTyped($text): array
    {
        if ($this->disabled) {
            return ['id' => $this->selectedId, 'text' => $this->text];
        }

        $this->apply(null, trim((string) $text));

        return ['id' => $this->selectedId, 'text' => $this->text];
    }

    public function clear()
    {
        if ($this->disabled) {
            return;
        }

        $this->apply(null, '');
    }

    public function openCreateFragment($text = '')
    {
        if ($this->disabled || ! $this->allowCreate || ! $this->creationFragment) {
            return;
        }

        $this->pendingText = trim((string) $text);
        $this->showCreateFragment = true;
    }

    public function closeCreateFragment()
    {
        $this->showCreateFragment = false;
    }

    public function onFragmentCreated($payload = [])
    {
        $data = is_array($payload) ? $payload : (array) $payload;

        if (($data['name'] ?? null) !== $this->name) {
            return;
        }

        $this->showCreateFragment = false;
        $this->pendingText = '';
        $this->apply($data['id'] ?? null, $data['text'] ?? $this->text);
    }

    public function render()
    {
        return view('livewire.search-select-vault.search-select', [
            'fragmentParams' => [
                'searchSelectName' => $this->name,
                'text' => $this->pendingText !== '' ? $this->pendingText : $this->text,
            ],
        ]);
    }

    protected function apply($id, $text)
    {
        $this->selectedId = $id;
        $this->text = (string) $text;

        $this->dispatch('searchSelectChanged', [
            'name' => $this->name,
            'id' => $this->selectedId,
            'text' => $this->text,
        ]);
    }

    protected function newQuery()
    {
        $modelClass = $this->searchModel;
        $query = $modelClass::query();

        if ($this->scope && method_exists($modelClass, 'scope'.ucfirst($this->scope))) {
            $query->{$this->scope}();
        }

        foreach ((array) $this->conditions as $column => $value) {
            is_array($value)
                ? $query->whereIn($column, $value)
                : $query->where($column, $value);
        }

        return $query;
    }

    protected function findRecord($id)
    {
        $modelClass = $this->searchModel;

        if (! is_string($modelClass) || ! class_exists($modelClass) || $id === null || $id === '') {
            return null;
        }

        return $this->newQuery()->find($id);
    }
}