<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class CategoryTagObserver
{
    /**
     * Handle the custom "mirrorCategory" event.
     */
    public function mirrorCategory(Model $model): void
    {
        $journalEntries = $model->journalEntries;
        foreach ($journalEntries as $entry) {
            $entry->categories()->sync($model->categories->pluck('id')->toArray());
        }
    }

    public function mirrorSourceDocCategory(Model $model)
    {
        if ($model instanceof(\App\Models\Core\JournalEntry::class)) {
            if ($model->categories->isEmpty()) {
                $source_document = $model->journable;
                $categories = $source_document?->categories?->pluck('id')->toArray();

                $model->categories()->attach($categories);
            }
        }
    }
}
