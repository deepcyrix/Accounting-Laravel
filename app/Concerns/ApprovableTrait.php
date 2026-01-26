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
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('approvables')
                    ->whereColumn('approvable_id', 'approvables.approvable_id')
                    ->whereColumn('approvable_type', 'approvables.approvable_type')
                    ->groupBy('creator_id');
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