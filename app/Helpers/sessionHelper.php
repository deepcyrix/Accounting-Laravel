<?php

use Carbon\Carbon;
use Illuminate\Http\Request;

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
        $request->session()->put($key, $model->get());
        return $model->paginate(10)->withQueryString();
    } else {
        $request->session()->put($key, $model->get());
        return $model->paginate(10)->withQueryString();
    }
}

function setSessionDateRange(Request $request, $key, $model, $column_name)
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
        $request->session()->put($key, $model->get());
        return $model->paginate(10)->withQueryString();
    } else {
        $request->session()->put($key, $model->get());
        return $model->paginate(10)->withQueryString();
    }
}