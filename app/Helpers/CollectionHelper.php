<?php

namespace App\Helpers;

use Illuminate\Container\Container;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class CollectionHelper
{
    /**
     * @param  int  $pageSize
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public static function paginate(Collection $results, int $pageSize, string $pageName = 'page')
    {
        $page = Paginator::resolveCurrentPage($pageName);

        $total = $results->count();

        return self::paginator($results->forPage($page, $pageSize), $total, $pageSize, $page, [
            'path' => Paginator::resolveCurrentPath(),
            'pageName' => $pageName,
        ]);
    }

    /**
     * Create a new length-aware paginator instance.
     *
     * @param  \Illuminate\Support\Collection  $items
     * @param  int  $total
     * @param  int  $perPage
     * @param  int  $currentPage
     * @param  array  $options
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    protected static function paginator($items, $total, $perPage, $currentPage, $options)
    {
        return Container::getInstance()->makeWith(LengthAwarePaginator::class, compact(
            'items',
            'total',
            'perPage',
            'currentPage',
            'options'
        ));
    }

    /**
     * Compare two values for sorting: numbers first, then letters case-insensitively.
     * Ascending order: 0–9, a–z (case-insensitive).
     */
    public static function compareValues($a, $b): int
    {
        $aNumeric = is_numeric($a);
        $bNumeric = is_numeric($b);

        if ($aNumeric && $bNumeric) {
            return $a <=> $b;
        }
        if ($aNumeric) {
            return -1;
        }
        if ($bNumeric) {
            return 1;
        }

        $aStr = (string) $a;
        $bStr = (string) $b;

        $cmp = strnatcasecmp($aStr, $bStr);

        if ($cmp !== 0) {
            return $cmp;
        }

        return $aStr <=> $bStr;
    }

    function collectionToPaginate($items, $perPage = 15, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);

        $items = $items instanceof Collection ? $items : Collection::make($items);

        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
