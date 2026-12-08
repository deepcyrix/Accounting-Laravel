<?php

namespace App\Livewire\Core\JournalEntry\Table;

use Livewire\Attributes\On;

class JournalFlatRow extends JournalEntryEditor
{
    public bool $loaded = false;

    public function mount($journalEntryId, $archived = false): void
    {
        $this->journalEntryId = (int) $journalEntryId;
        $this->archived = (bool) $archived;
        $this->moduleLabel = 'Journal Entry';
    }

    #[On('loadFlatRow.{journalEntryId}')]
    public function loadFlatRow($journalEntryId = null): void
    {
        if ($journalEntryId !== null) {
            $this->journalEntryId = (int) $journalEntryId;
        }

        $this->loaded = true;
    }

    public function render()
    {
        if (! $this->loaded && ! $this->editing) {
            return view('livewire.core.journal-entry.table.journal-flat-row', [
                'journalEntry' => null,
                'journalEntryItems' => collect([]),
                'loaded' => false,
                'editing' => false,
                'fields' => [],
                'canEdit' => false,
                'isServiceBilling' => false,
                'bankRecons' => collect(),
                'projects' => collect(),
                'accountOptions' => [],
                'customerOptions' => [],
                'vendorOptions' => [],
                'expenseAccountOptions' => [],
                'hasCustomer' => false,
                'hasVendor' => false,
            ]);
        }

        $data = $this->editorViewData();
        $data['journalEntryItems'] = $data['journalEntry']->lines->sortBy('id')->values();
        $data['loaded'] = true;
        $data['editing'] = $this->editing;
        $data['archived'] = $this->archived;

        return view('livewire.core.journal-entry.table.journal-flat-row', $data);
    }
}