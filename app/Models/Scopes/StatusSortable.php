<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait StatusSortable
{
    public function scopeStatusSort(Builder $query, string $status, array $listedStatus)
    {
        return $query->when(
            in_array($status, $listedStatus),
            function ($q) use ($status) {
                $q->whereHas('statusFlags', fn ($r) => $r->where('name', $status));
            }
        );
    }
}
