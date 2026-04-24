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

    public function scopeJournalEntryFilter(
        Builder $query, 
        $mode = null,
        ?string $sourceAmountColumn = null,
    )
    {
        if ($mode === 'with journal entry') {
            return $query->whereHas('journalEntries');
        } else if ($mode === 'without journal entry') {
            if (is_null($sourceAmountColumn)) {
                return $query->whereDoesntHave('journalEntries');
            }

            $model = $query->getModel();
            $qualifiedSourceAmount = $model->qualifyColumn($sourceAmountColumn);

            return $query
                ->withSum('journalEntries as journal_entries_sum', 'debit_amount')
                ->havingRaw("COALESCE(journal_entries_sum, 0) < {$qualifiedSourceAmount}");
        } else {
            return $query;
        }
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
    public function scopeMissingJournalEntry(
        Builder $query,
        ?string $sourceAmountColumn = null,
        string $journalAmountColumn = 'debit_amount'
    )
    {
        // return $query->whereDoesntHave('journalEntries');

        // Backward-compatible mode:
        // Only detect documents with no JE at all.
        if (is_null($sourceAmountColumn)) {
            return $query->whereDoesntHave('journalEntries');
        }

        $model = $query->getModel();
        $qualifiedSourceAmount = $model->qualifyColumn($sourceAmountColumn);

        return $query
            ->withSum('journalEntries as journal_entries_sum', $journalAmountColumn)
            ->havingRaw("COALESCE(journal_entries_sum, 0) < {$qualifiedSourceAmount}");
    }

    /**
     * Helper: does the single model have journal entries?
     */
    public function hasJournalEntry(): bool
    {
        return $this->journalEntries()->exists();
    }
}
