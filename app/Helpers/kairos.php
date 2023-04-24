<?php

//Description: Helper functions in relation to time manipulation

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

function isPastDue($due, $date)
{
    return daysPastDue($due, $date) > 0 ? true : false;
}

function daysPastDue($due, $date)
{
    // usage:
    // $date1 = '2022-01-01';
    // $date2 = '2023-04-18';
    // $daysPastDue = calculateDaysPastDue($date1, $date2);
    // echo "The second date is $daysPastDue days past due.";

    $timestamp1 = strtotime($due);
    $timestamp2 = strtotime($date);

    // Calculate the difference in seconds between the two dates
    $differenceInSeconds = $timestamp2 - $timestamp1;

    // Calculate the number of days past due
    $daysPastDue = floor($differenceInSeconds / (60 * 60 * 24));

    // If the second date is not greater than the first, return 0
    if ($daysPastDue <= 0) {
        return 0;
    }

    return $daysPastDue;
}

function daysBefore($numDays = 5)
{
    $workingDays = [];
    $date = date('Y-m-d');
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays - 1) { // subtract 1 to account for starting date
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

function daysFromNow($numDays = 5)
{
    $workingDays = [];
    $date = date('Y-m-d');
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays - 1) { // subtract 1 to account for starting date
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
