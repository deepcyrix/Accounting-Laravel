<?php

function humanify($date)
{
    return $date ? $date->diffForHumans() : 'no time details..';
}

function getQuarterEndDates($year)
{
    $end_dates = array();
    for ($quarter = 1; $quarter <= 4; $quarter++) {
        $month = ($quarter - 1) * 3 + 3;
        $end_dates[] = date("Y-m-d", mktime(0, 0, 0, $month + 1, 0, $year));
    }
    return $end_dates;
}

function getQuarter($date)
{
    $month = date('n', strtotime($date));
    return ceil($month / 3);
}

function getYearEndDates($year)
{
    return date("Y-m-d", strtotime("$year-12-31"));
}

function tracelog($model, $log)
{
    activity()
        ->performedOn($model)
        ->useLog($model->getTable())
        ->causedBy(auser()->id)
        ->log($log);
}
