<?php

use Carbon\Carbon;

function getTitleRangeRolling($date, $type): array
{
    $date = Carbon::parse($date);

    switch ($type) {
        case 'weekly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subWeeks($i)->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addWeeks($i)->toDateString())
                ->toArray();
            $title = 'Weekly Rolling Cash Flow Forecast';
            break;

        case 'monthly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subMonthsNoOverflow($i)->toDateString())
                ->toArray();
        
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addMonthsNoOverflow($i)->toDateString())
                ->toArray();
            $title = 'Monthly Rolling Cash Flow Forecast';
            break;

        case 'quarterly':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subQuartersNoOverflow($i)->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addQuartersNoOverflow($i)->toDateString())
                ->toArray();
            $title = 'Quarterly Rolling Cash Flow Forecast';
            break;

        case 'annually':
            $rangeBefore = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->subYearsNoOverflow($i)->toDateString())
                ->toArray();
            $rangeFromNow = collect(range(0, 4))
                ->map(fn($i) => $date->copy()->addYearsNoOverflow($i)->toDateString())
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