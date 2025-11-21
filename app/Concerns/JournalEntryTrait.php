<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait JournalEntryTrait
{
    /**
     * Polymorphic relationship to Journal Entries.
     */
    public function journalEntries()
    {
        return $this->morphMany(\App\Models\Core\JournalEntry::class, 'Journable');
    }

    public function scopeJournalEntryFilter(Builder $query, $mode = null)
    {
        return $query->when($mode === 'with journal entry', function ($q) {
                $q->whereHas('journalEntries');
            })
            ->when($mode === 'without journal entry', function ($q) {
                $q->whereDoesntHave('journalEntries');
            });
    }

    /**
     * Query: documents that HAVE journal entries.
     */
    public function scopeHaveJournalEntry(Builder $query)
    {
        return $query->whereHas('journalEntries');
    }

    /**
     * Query: documents that DO NOT HAVE journal entries.
     */
    public function scopeMissingJournalEntry(Builder $query)
    {
        return $query->whereDoesntHave('journalEntries');
    }

    /**
     * Helper: does the single model have journal entries?
     */
    public function hasJournalEntry(): bool
    {
        return $this->journalEntries()->exists();
    }
}
