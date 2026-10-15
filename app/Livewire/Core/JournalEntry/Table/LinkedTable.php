<?php

namespace App\Livewire\Core\JournalEntry\Table;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class LinkedTable extends Component
{
    public $model;

    public $modelClass;

    public function mount(Model $model, $modelClass)
    {
        $this->model = $model;
        $this->modelClass = $modelClass;
    }

    public function render()
    {
        $journalEntries = $this->model->linkedJournalEntries();

        return view('livewire.core.journal-entry.table.linked-table', [
            'journalEntries' => $journalEntries,
            'modelClass' => $this->modelClass,
            'model' => $this->model,
        ]);
    }
}
