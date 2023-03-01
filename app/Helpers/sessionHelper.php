<?php

use Carbon\Carbon;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\SheetCollection;

function setSessionDateRangePaginate(Request $request, $key, $model, $column_name)
{
    $request->session()->forget($key);
    $request->session()->forget('startdate');
    $request->session()->forget('enddate');

    if ($request->has('daterange')) {
        $ranges = explode(' - ', $request->daterange);
        $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
        $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
        $request->session()->put('startdate', $startdate->startOfDay());
        $request->session()->put('enddate', $enddate->endOfDay());
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
        //$request->session()->put($key, $model->get());
        return $model->paginate(10)->withQueryString();
    } else {
        //$request->session()->put($key, $model->paginate(10));
        return $model->paginate(10)->withQueryString();
    }
}

function dateRangeSession($model, $column_name)
{
    if (session('startdate') && session('enddate')) {
        $startdate = session('startdate');
        $enddate = session('enddate');
        $model = $model->whereBetween($column_name, [$startdate, $enddate]);
    }
    
    return $model;
}

function generatorModel($model, $header, $datas){
    yield $header;

    foreach ($datas as $data) {
        yield $data;
    }

}

function generatorSheet($sheets){

    foreach ($sheets as $name => $data) {
        yield $name => function() use ($data) {
            foreach ($data as $row) {
                yield $row;
            }
        };
    }

}