<?php

namespace App\Services\Reports\JournalEntrySummaryList;

use App\Models\Core\JournalEntry;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class QueryService
{
    /**
     * Get journal entries based on model classes and filters
     *
     * @param  string  $organization_id
     * @param  string|null  $search
     * @param  string|null  $module
     * @param  bool|null  $isTrashed
     * @return Builder
     */
    public function getJournalEntries(
        $organization_id,
        Carbon $start,
        Carbon $end,
        $search = null,
        $module = null,
        ?array $allCategoryIds = null,
        $isTrashed = false
    ) {
        // ==========================================================
        // Build Query
        // ==========================================================
        $results = JournalEntry::query()
            ->where('organization_id', $organization_id)
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->with([
                'latestStatus',
                'journable',
                'categories',
                'project',
            ])
            ->search($search)
            ->orderBy('journal_date', 'desc')
            ->orderBy('code', 'desc');

        // Module/Source filter
        if (! empty($module)) {

            $results->where(function (Builder $q) use ($module) {

                match ($module) {

                    // Invoice sub-types
                    'Sales Invoice' => $q
                        ->where('journable_type', 'like', '%Invoice%')
                        ->whereHasMorph(
                            'journable',
                            [Invoice::class],
                            fn ($sub) => $sub->where('category', 'sales')
                        ),

                    'Service Invoice' => $q
                        ->where('journable_type', 'like', '%Invoice%')
                        ->whereHasMorph(
                            'journable',
                            [Invoice::class],
                            fn ($sub) => $sub->where('category', 'service')
                        ),

                    'Progress Billing Invoice' => $q
                        ->where('journable_type', 'like', '%Invoice%')
                        ->whereHasMorph(
                            'journable',
                            [Invoice::class],
                            fn ($sub) => $sub->where('category', 'progress-billing')
                        ),

                    // Normal direct models
                    default => $q->where('journable_type', 'like', "%{$module}%"),
                };
            });
        }

        if ($allCategoryIds) {
            $results->when($allCategoryIds, function ($q) use ($allCategoryIds) {
                $q->whereHas('categories', function ($c) use ($allCategoryIds) {
                    $c->whereIn('categories.id', $allCategoryIds);
                });
            });
        }

        if ($isTrashed) {
            $results->onlyTrashed();
        }

        return $results;
    }
}
