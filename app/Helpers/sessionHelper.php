<?php

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * @param Request $request
 * @param int|string $key
 * @param \Illuminate\Database\Eloquent\Model|mixed $model
 * @param string $column_name
 * @return \Illuminate\Pagination\LengthAwarePaginator|mixed
 */
function setSessionDateRangePaginate(Request $request, $key, $model, $column_name)
{
    $request->session()->forget([$key, 'startdate', 'enddate']);
    if ($request->daterange) {
        $ranges = explode(' - ', $request->daterange);
        $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
        $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        $request->session()->put('startdate', $startdate);
        $request->session()->put('enddate', $enddate);
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }

    return $model->paginate(10)->withQueryString();
}

/**
 * @param \Illuminate\Database\Eloquent\Model|mixed $model
 * @param string $column_name
 * @return \Illuminate\Database\Eloquent\Model|mixed
 */
function dateRangeSession($model, $column_name)
{
    $startdate = session('startdate');
    $enddate = session('enddate');

    if ($startdate && $enddate) {
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }
    else{
        $startdate = Carbon::now()->startOfMonth()->toDateString();
        $enddate = Carbon::now()->endOfMonth()->toDateString();
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }

    return $model;
}

/**
 * @param \Illuminate\Database\Eloquent\Model|mixed $model
 * @param mixed $header
 * @param mixed $datas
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
 * @param mixed $sheets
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
