<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 *
 * @method static \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|mixed statusSort(string $status, array $listedStatus)
 */
trait StatusSortable
{
    public function scopeStatusSort(Builder $query, string $status, array $listedStatus)
    {
        // Don't query if the status is 'all'
        if ($status === 'all') {
            return $query;
        }

        // Cache fillable attributes
        $fillable = $this->getFillable();

        // Check for statusFlags method existence
        $hasStatusFlags = method_exists(static::class, 'statusFlags');

        if ($hasStatusFlags && (array_key_exists($status, $listedStatus) || in_array($status, $listedStatus))) {
            return $query->whereHas('statusFlags', function ($q) use ($status) {
                $q->where('name', $status)
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', $this->getTable().'.'.$this->getKeyName())
                            ->where('status_flags.flaggable_type', $this->getMorphClass());
                    });
            });
        }

        // Check if listedStatus is associative and model has 'status' column
        if (Arr::isAssoc($listedStatus) && array_key_exists($status, $listedStatus) &&
            in_array('status', $fillable)) {
            return $query->where('status', $status);
        }

        // Check for setStatusColumn method existence
        $hasSetStatusColumn = method_exists(static::class, 'setStatusColumn');

        if ($hasSetStatusColumn) {
            $column = app(static::class)->setStatusColumn();

            if (! is_string($column)) {
                throw new \Exception('The \'setStatusColumn\' method must return a string, type of '.gettype($column).' was returned.');
            }

            if (in_array($column, $fillable) && array_key_exists($status, $listedStatus)) {
                return $query->where($column, $status);
            }
        }

        return $query;
    }
}
