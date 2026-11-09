<?php

namespace App\Livewire\Core\JournalEntry\Table;

class JournalEntryCardFields extends JournalEntryEditor
{
    public function mount(int $journalEntryId, string $moduleLabel, bool $archived = false): void
    {
        $this->journalEntryId = $journalEntryId;
        $this->moduleLabel = $moduleLabel;
        $this->archived = $archived;
    }

    public function render()
    {
        return view('livewire.core.journal-entry.table.journal-entry-card-fields', $this->editorViewData());
    }
}
