<?php

namespace App\Livewire\Core\JournalEntry\Table;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

class JournalBreakdown extends Component
{
    /**
     * Journal Entry ID
     */
    public $journalEntryId;

    public $journalEntryItems = [];

    /**
     * Journal Entry data
     */
    public $journalEntry = null;

    /**
     * Mount component and load data immediately
     */
    public function mount($journalEntryId)
    {
        $this->journalEntryId = $journalEntryId;
        $this->journalEntryItems = collect([]);
    }

    /**
     * Load the breakdown data
     */
    #[On('loadBreakdown.{journalEntryId}')]
    public function loadBreakdown($journalEntryId)
    {
        $this->journalEntry = $journalEntryId;
        $this->fetchData();
    }

    public function fetchData()
    {
        $journalEntryLines = JournalEntryLine::organizationWide()
            ->with([
                'chartOfAccount', 
                'customer', 
                'vendor'
            ])
            ->where('journal_entry_id', $this->journalEntryId)
            ->get()
            ;
        
        $this->journalEntryItems = $journalEntryLines ?? [];
    }

    /**
     * Render component view
     */
    public function render()
    {
        return view('livewire.core.journal-entry.table.journal-breakdown', [
            'journalEntryItems' => $this->journalEntryItems,
        ]);
    }
}
