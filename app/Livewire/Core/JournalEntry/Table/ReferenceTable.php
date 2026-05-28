<?php

namespace App\Livewire\Core\JournalEntry\Table;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class ReferenceTable extends Component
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
        // Collect all journal entries from all bank transactions
        $journalEntries = $this->model->bankTransactions
            ->flatMap(function($bankTransaction) {
                return $bankTransaction->journalEntries;
            });

        return view('livewire.core.journal-entry.table.reference-table', [
            'journalEntries' => $journalEntries,
            'modelClass' => $this->modelClass,
            'model' => $this->model,
        ]);
    }
}
