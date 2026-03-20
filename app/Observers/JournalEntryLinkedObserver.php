<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalEntryLinkedObserver
{
    /**
     * Handle the model "deleting" event.
     * Mainly prevent deletion if this model has linked posted to JE.
     *
     * @return void
     */
    public function deleting (Model $model)
    {
        // Check if the model has a 'journalEntries' relationship method
        if (method_exists($model, 'journalEntries')) {
            // Lazy-load if not already loaded
            $hasPostedJE = $model->journalEntries()
                ->whereHas('latestPostedStatus')
                ->exists();

            if ($hasPostedJE) {
                throw ValidationException::withMessages([
                    'journal_entry' => "This record({$model->code}) cannot be deleted because it has a posted Journal Entry.",
                ]);
            }
        }
    }

    /**
     * Handle the model "deleted" event.
     * Mainly deletes all the JE linked if they are not posted.
     *
     * @return void
     */
    public function deleted (Model $model)
    {
        // Check if the model has a 'journalEntries' relationship method
        if (method_exists($model, 'journalEntries')) {
            DB::transaction(function () use ($model) {

                $model->journalEntries()
                    ->whereDoesntHave('latestPostedStatus')
                    ->get()
                    ->each(function ($je) {
                        $je->delete(); // respects SoftDeletes if enabled
                    });

            });
        }
    }

    /**
     * Handle the model "restored" event.
     * Mainly restores all the JE linked if they are not posted.
     *
     * @return void
     */
    public function restored (Model $model)
    {
        // Check if the model has a 'journalEntries' relationship method
        if (method_exists($model, 'journalEntries')) {
            DB::transaction(function () use ($model) {

                $model->journalEntries()
                    ->whereDoesntHave('latestPostedStatus')
                    ->get()
                    ->each(function ($je) {
                        $je->restore();
                    });

            });
        }
    }
}
