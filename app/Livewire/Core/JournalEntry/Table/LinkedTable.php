<?php

namespace App\Livewire\Core\JournalEntry\Table;

use Illuminate\Database\Eloquent\Collection;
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
        $journalEntries = $journalEntries instanceof Collection
            ? $journalEntries
            : new Collection($journalEntries->all());
        $journalEntries->loadMissing(['lines.chartOfAccount', 'lines.customer', 'lines.vendor', 'latestStatus', 'project']);

        return view('livewire.core.journal-entry.table.linked-table', [
            'journalEntries' => $journalEntries,
            'modelClass' => $this->modelClass,
            'model' => $this->model,
        ]);
    }
}
