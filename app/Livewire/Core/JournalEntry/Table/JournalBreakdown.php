<?php

namespace App\Livewire\Core\JournalEntry\Table;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use Livewire\Attributes\On;
use Livewire\Component;

class JournalBreakdown extends Component
{
    /** Journal Entry ID */
    public $journalEntryId;

    /** Rendered lines */
    public $journalEntryItems = [];

    /** Resolved JE model */
    public $journalEntry = null;

    /** Cached context flags */
    public bool $hasCustomer = false;

    public bool $hasVendor = false;

    public bool $hiddenDuringCardEdit = false;

    public function mount($journalEntryId)
    {
        $this->journalEntryId = $journalEntryId;
        $this->journalEntryItems = collect([]);
    }

    #[On('loadBreakdown.{journalEntryId}')]
    public function loadBreakdown($journalEntryId)
    {
        $this->journalEntryId = $journalEntryId;
        $this->fetchData();
    }

    #[On('je-card-editing.{journalEntryId}')]
    public function setCardEditing(bool $editing): void
    {
        $this->hiddenDuringCardEdit = $editing;
    }

    public function fetchData(): void
    {
        $this->journalEntry = JournalEntry::with('latestStatus')->find($this->journalEntryId);

        $lines = JournalEntryLine::organizationWide()
            ->with(['chartOfAccount', 'customer', 'vendor'])
            ->where('journal_entry_id', $this->journalEntryId)
            ->get();

        $this->journalEntryItems = $lines ?? collect();

        $this->hasCustomer = $this->journalEntryItems->contains(fn ($line) => (bool) $line->customer_id);
        $this->hasVendor = $this->journalEntryItems->contains(fn ($line) => (bool) $line->vendor_id);
    }

    public function render()
    {
        return view('livewire.core.journal-entry.table.journal-breakdown', [
            'journalEntryItems' => $this->journalEntryItems,
        ]);
    }
}
