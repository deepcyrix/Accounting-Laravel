<?php

use Carbon\Carbon;
use Illuminate\Http\Request;

function setSessionDateRangePaginate(Request $request, $key, $model, $column_name)
{
    $request->session()->forget([$key, 'startdate', 'enddate', 'category']);

    if ($request->has('daterange')) {
        $ranges = explode(' - ', $request->daterange);
        $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
        $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        $request->session()->put('startdate', $startdate);
        $request->session()->put('enddate', $enddate);
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }

    return $model->paginate(10)->withQueryString();
}

function dateRangeSession($model, $column_name)
{
    $startdate = session('startdate');
    $enddate = session('enddate');

    if ($startdate && $enddate) {
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }

    return $model;
}

function generatorModel($model, $header, $datas)
{
    yield $header;

    foreach ($datas as $data) {
        yield $data;
    }
}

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
