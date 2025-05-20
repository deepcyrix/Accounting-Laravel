<?php

use Carbon\Carbon;

/**
 * generate array dates 5 before and after range fix.
 * @param mixed $date
 * @param mixed $type
 * @return array{rangeBefore: array, rangeFromNow: array, title: string}
 */
function getTitleRangeRolling($date, $type): array
{
    $date = Carbon::parse($date);

    switch ($type) {
        case 'weekly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subWeeks($i)->endOfWeek()->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addWeeks($i)->endOfWeek()->toDateString())
                ->toArray();
            $title = 'Weekly Rolling Cash Flow Forecast';
            break;

        case 'monthly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subMonthsNoOverflow($i)->endOfMonth()->toDateString())
                ->toArray();
        
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addMonthsNoOverflow($i)->endOfMonth()->toDateString())
                ->toArray();
            $title = 'Monthly Rolling Cash Flow Forecast';
            break;

        case 'quarterly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subQuartersNoOverflow($i)->endOfQuarter()->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addQuartersNoOverflow($i)->endOfQuarter()->toDateString())
                ->toArray();
            $title = 'Quarterly Rolling Cash Flow Forecast';
            break;

        case 'annually':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subYearsNoOverflow($i)->endOfYear()->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addYearsNoOverflow($i)->endOfYear()->toDateString())
                ->toArray();
            $title = 'Yearly Rolling Cash Flow Forecast';
            break;

        default:
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subDays($i)->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addDays($i)->toDateString())
                ->toArray();
            $title = 'Daily Rolling Cash Flow Forecast';
            break;
    }

    return $titleRange = [
        'rangeBefore' => $rangeBefore,
        'rangeFromNow' => $rangeFromNow,
        'title' => $title,
    ];
}


/**
 * Generate date ranges with start and end dates dynamically.
 *
 * @param string $period     The type of range: weekly, monthly, quarterly, annually, daily.
 * @param mixed $startDate   The starting date (Y-m-d format or Carbon instance).
 * @param mixed $endDate     The ending date (Y-m-d format or Carbon instance).
 * @return array             Array of date ranges with start and end.
 */
function getDateRange(string $period, $startDate, $endDate): array
{
    // Parse dates
    $startDate = Carbon::parse($startDate);
    $endDate = Carbon::parse($endDate);

    $rangeStart = collect();
    $rangeEnd = collect();
    switch ($period) {
        case 'weekly':
            // Loop weekly
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addWeek()) {
                $rangeStart->push($date->copy()->startOfWeek()->toDateString());
                $rangeEnd->push($date->copy()->endOfWeek()->toDateString());
            }
            break;

        case 'monthly':
            // Loop monthly
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addMonthNoOverflow()) {
                $rangeStart->push($date->copy()->startOfMonth()->toDateString());
                $rangeEnd->push($date->copy()->endOfMonth()->toDateString());
            }
            break;

        case 'quarterly':
            // Loop quarterly
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addQuarterNoOverflow()) {
                $rangeStart->push($date->copy()->startOfQuarter()->toDateString());
                $rangeEnd->push($date->copy()->endOfQuarter()->toDateString());
            }
            break;

        case 'annually':
            // Loop annually
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addYearNoOverflow()) {
                $rangeStart->push($date->copy()->startOfYear()->toDateString());
                $rangeEnd->push($date->copy()->endOfYear()->toDateString());
            }
            break;

        default:
            // Loop daily
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $rangeStart->push($date->copy()->startOfDay()->toDateString());
                $rangeEnd->push($date->copy()->endOfDay()->toDateString());
            }
            break;
    }

    // return $dateRanges;
    return [
        'start' => $rangeStart->toArray(),
        'end' => $rangeEnd->toArray() 
    ];
}