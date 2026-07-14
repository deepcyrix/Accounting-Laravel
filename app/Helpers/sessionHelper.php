<?php

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * @param  int|string  $key
 * @param  \Illuminate\Database\Eloquent\Model|mixed  $model
 * @param  string  $columnName
 * @return \Illuminate\Pagination\LengthAwarePaginator|mixed
 */
function setSessionDateRangePaginate(Request $request, $key, $model, $columnName)
{
    if ($request->daterange) {
        $ranges = explode(' - ', $request->daterange);
        $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
        $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        $request->merge([
            'startdate' => $startDate,
            'enddate'=> $endDate,
            'string_startdate' => $startDate->format('m/d/Y'),
            'string_enddate' => $endDate->format('m/d/Y'),
        ]);
        $model = $model->whereBetween($columnName, [$startDate, $endDate]);
    }

    return $model->paginate(50)->withQueryString();
}

/**
 * @param  \Illuminate\Database\Eloquent\Model|mixed  $model
 * @param  string  $column_columnNamename
 * @return \Illuminate\Database\Eloquent\Model|mixed
 */
function dateRangeSession($model, $columnName)
{
    $startdate = session('startdate');
    $enddate = session('enddate');

    if ($startdate && $enddate) {
        $model = $model->whereBetween($columnName, [$startdate, $enddate]);
    } else {
        $startdate = Carbon::now()->startOfMonth()->toDateString();
        $enddate = Carbon::now()->endOfMonth()->toDateString();
        $model = $model->whereBetween($columnName, [$startdate, $enddate]);
    }

    return $model;
}

/**
 * @param  \Illuminate\Database\Eloquent\Model|mixed  $model
 * @param  mixed  $header
 * @param  mixed  $datas
 * @return \Generator<int, mixed, mixed, void>
 */
function generatorModel($model, $header, $datas)
{
    yield $header;

    foreach ($datas as $data) {
        yield $data;
    }
}

/**
 * @param  mixed  $sheets
 * @return \Generator<mixed, \Closure(): \Generator<int, mixed, mixed, void>, mixed, void>
 */
function generatorSheet($sheets)
{
    foreach ($sheets as $name => $data) {
        yield $name => function () use ($data) {
            foreach ($data as $row) {
                yield $row;
            }
        };
    }
}
