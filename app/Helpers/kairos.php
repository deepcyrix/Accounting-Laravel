<?php

function humanify($date)
{
    return $date ? $date->diffForHumans() : 'no time details..';
}

function getQuarterEndDates($year)
{
    $end_dates = [];
    for ($quarter = 1; $quarter <= 4; $quarter++) {
        $month = ($quarter - 1) * 3 + 3;
        $end_dates[] = date('Y-m-d', mktime(0, 0, 0, $month + 1, 0, $year));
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
    return date('Y-m-d', strtotime("$year-12-31"));
}

function daysBefore($numDays = 5) {
    $workingDays = [];
    $date = date('Y-m-d');
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays-1) { // subtract 1 to account for starting date
        $nextDay = date('Y-m-d', strtotime($date . ' -1 day'));
        $dayOfWeek = date('N', strtotime($nextDay)); // Get day of the week (1 = Monday, 7 = Sunday)
        if ($dayOfWeek <= 5) { // Check if the day is a weekday (Monday to Friday)
            $workingDays[] = $nextDay;
            $daysCount++;
        }
        $date = $nextDay; // Move to the next day
    }
    return $workingDays;
}

function daysFromNow($numDays = 5) {
    $workingDays = [];
    $date = date('Y-m-d');
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays-1) { // subtract 1 to account for starting date
        $nextDay = date('Y-m-d', strtotime($date . ' +1 day'));
        $dayOfWeek = date('N', strtotime($nextDay)); // Get day of the week (1 = Monday, 7 = Sunday)
        if ($dayOfWeek <= 5) { // Check if the day is a weekday (Monday to Friday)
            $workingDays[] = $nextDay;
            $daysCount++;
        }
        $date = $nextDay; // Move to the next day
    }
    return $workingDays;
}

function tracelog($model, $log)
{
    activity()
        ->performedOn($model)
        ->useLog($model->getTable())
        ->causedBy(auser()->id)
        ->log($log);
}
