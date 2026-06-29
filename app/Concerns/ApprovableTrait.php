<?php

namespace App\Concerns;

use App\Models\Approvable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait ApprovableTrait
{
    public function approvers()
    {
        return $this->morphMany(Approvable::class, 'approvable');
    }

    public function latestApprovals(): MorphMany
    {
        return $this->morphMany(Approvable::class, 'approvable')
            ->where(function ($query) {
                if (!$this instanceof \App\Models\Outflows\PaymentRequest) {
                    // Exclude the repeated stamp from same user
                    $query->whereIn('id', function ($query) {
                        $query->selectRaw('MAX(id)')
                            ->from('approvables')
                            ->where('approvable_id', $this->id)
                            ->where('approvable_type', get_class($this))
                            ->groupBy('creator_id');
                    });
                }
            })
            // Exclude approvables where the creator's latest review is "needs_revision"
            ->whereNotIn('creator_id', function ($query) {
                $query->selectRaw('DISTINCT reviewer_id')
                    ->from('reviews')
                    ->where('reviews.reviewable_id', $this->id)
                    ->where('reviews.reviewable_type', get_class($this))
                    ->where('reviews.decision', 'needs_revision')
                    ->whereIn('reviews.id', function ($subQuery) {
                        $subQuery->selectRaw('MAX(id)')
                            ->from('reviews')
                            ->groupBy('reviewer_id');
                    });
            })
            ->orderByRaw("
                CASE type
                    WHEN 'preparer' THEN 1
                    WHEN 'reviewer' THEN 2
                    WHEN 'approver' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('date_approved', 'desc');
    }
}
