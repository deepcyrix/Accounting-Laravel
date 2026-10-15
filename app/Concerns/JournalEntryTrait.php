<?php

namespace App\Concerns;

use App\Models\Core\JournalEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait JournalEntryTrait
{
    /**
     * Polymorphic relationship to Journal Entries.
     */
    public function journalEntries()
    {
        return $this->morphMany(\App\Models\Core\JournalEntry::class, 'Journable');
    }

    public function linkedJournalEntries(): Collection
    {
        $relatedDocuments = collect();

        foreach ([
            'bankTransactions',
            'paymentRequest',
            'paymentRequests',
            'cashVouchers',
            'cashAdvances',
            'checkVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers',
            'cashAdvance',
            'projectCashAdvance',
            'projectCashAdvances',
        ] as $relationshipName) {
            if (! method_exists($this, $relationshipName)) {
                continue;
            }

            $relationship = $this->{$relationshipName}();
            if ($relationship instanceof Relation) {
                $results = $relationship->getResults();
                $relatedDocuments = $relatedDocuments->merge(
                    $results instanceof Collection ? $results : collect([$results])->filter()
                );
            }
        }

        return $relatedDocuments
            ->flatMap(fn (Model $relatedDocument) => $relatedDocument->journalEntries)
            ->unique('id')
            ->values();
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
            $table = $model->getTable();
            $qualifiedSourceAmount = $model->qualifyColumn($sourceAmountColumn);

            // Subquery to calculate journal entries sum
            $journalEntriesSubquery = \App\Models\Core\JournalEntry::selectRaw('journable_id, COALESCE(SUM(debit_amount), 0) as je_total')
                ->where('journable_type', $model->getMorphClass())
                ->groupBy('journable_id');

            return $query
                ->leftJoinSub($journalEntriesSubquery, 'je_sum', function ($join) use ($table) {
                    $join->on($table . '.id', '=', 'je_sum.journable_id');
                })
                ->where(function ($q) use ($qualifiedSourceAmount) {
                    $q->whereRaw('COALESCE(je_sum.je_total, 0) < ' . $qualifiedSourceAmount)
                      ->orWhereNull('je_sum.je_total');
                })
                ->select($table . '.*');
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
        $table = $model->getTable();
        $qualifiedSourceAmount = $model->qualifyColumn($sourceAmountColumn);

        // Subquery to calculate journal entries sum
        $journalEntriesSubquery = \App\Models\Core\JournalEntry::selectRaw('journable_id, COALESCE(SUM(' . $journalAmountColumn . '), 0) as je_total')
            ->where('journable_type', $model->getMorphClass())
            ->groupBy('journable_id');

        return $query
            ->leftJoinSub($journalEntriesSubquery, 'je_sum', function ($join) use ($table) {
                $join->on($table . '.id', '=', 'je_sum.journable_id');
            })
            ->where(function ($q) use ($qualifiedSourceAmount) {
                $q->whereRaw('COALESCE(je_sum.je_total, 0) < ' . $qualifiedSourceAmount)
                  ->orWhereNull('je_sum.je_total');
            })
            ->select($table . '.*');
    }

    /**
     * Helper: does the single model have journal entries?
     */
    public function hasJournalEntry(): bool
    {
        return $this->journalEntries()->exists();
    }

    public function remainingJournalEntryAmount(string $sourceAmountColumn): float
    {
        // Get the source document amount
        $sourceTotal = (float) $this->{$sourceAmountColumn};

        // Get total of all journal entries for this document
        $journalTotal = (float) $this->journalEntries()->sum('debit_amount');

        // Calculate remaining amount
        $remaining = $sourceTotal - $journalTotal;

        // Ensure it never goes negative, return 0 if exceeded
        return max(0, $remaining);
    }
}
