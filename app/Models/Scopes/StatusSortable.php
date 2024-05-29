<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|mixed statusSort(string $status, array $listedStatus)
 */
trait StatusSortable
{
    public function scopeStatusSort(Builder $query, string $status, array $listedStatus)
    {
        // Don't query if the status is all
        if ($status == 'all') {
            return $query;
        }

        // If the model has model
        if (method_exists(static::class, 'statusFlags') && in_array($status, $listedStatus)) {
            return $query->whereHas('statusFlags', function ($q) use ($status) {
                $q->where('name', $status)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->getTable() . '.' . $this->getKeyName())
                            ->where('status_flags.flaggable_type', $this->getMorphClass());
                    });
            });
        }

        // if the model has embedded status column and listed status is associative array
        if (Arr::isAssoc($listedStatus) && array_key_exists($status, $listedStatus)) {
            if (in_array('status', $this->getFillable())) {
                return $query->where('status', $status);
            }
        }

        // If the model has customize status
        if (method_exists(static::class, 'setStatusColumn')) {
            $column = app(static::class)->setStatusColumn();
            if (!is_string($column)) {
                throw new \Exception('The \'setStatusColumn\' method must return string, type of ' . gettype($column) . ' was returned.');
            }

            if (in_array($column, $this->getFillable()) && array_key_exists($status, $listedStatus)) {
                return $query->where($column, $status);
            }
        }

        return $query;
    }
}
