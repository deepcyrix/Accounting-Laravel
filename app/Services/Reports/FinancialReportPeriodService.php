<?php

namespace App\Services\Reports;

use Carbon\CarbonImmutable;

class FinancialReportPeriodService
{
    public function build(array $filters): array
    {
        $periodType = $filters['period'];
        $year = (int) $filters['year'];
        $periodCount = (int) $filters['compare_periods'] + 1;
        $quarter = (int) ($filters['quarter'] ?? 1);
        $quarterStartMonth = ($quarter - 1) * 3 + 1;

        $currentStart = match ($periodType) {
            'quarterly' => CarbonImmutable::create($year, $quarterStartMonth, 1)
                ->startOfDay(),
            'monthly' => CarbonImmutable::create($year, (int) $filters['month'], 1)
                ->startOfDay(),
            default => CarbonImmutable::create($year, 1, 1)->startOfDay(),
        };

        $periods = [];

        for ($offset = 0; $offset < $periodCount; $offset++) {
            $start = match ($periodType) {
                'quarterly' => $currentStart->subQuarters($offset),
                'monthly' => $currentStart->subMonths($offset),
                default => $currentStart->subYears($offset),
            };

            $end = match ($periodType) {
                'quarterly' => $start->addMonths(2)->endOfMonth()->endOfDay(),
                'monthly' => $start->endOfMonth()->endOfDay(),
                default => $start->endOfYear()->endOfDay(),
            };

            $periods[] = [
                'start' => $start,
                'end' => $end,
                'label' => match ($periodType) {
                    'quarterly' => 'Q'.$start->quarter.' '.$start->year,
                    'monthly' => $start->format('F Y'),
                    default => $start->format('Y'),
                },
            ];
        }

        $currentPeriod = $periods[0];
        $previousPeriod = $periods[1] ?? $currentPeriod;

        return [
            'periodType' => $periodType,
            'year' => $year,
            'coaLevel' => (int) $filters['coa_level'],
            'comparisonCount' => (int) $filters['compare_periods'],
            'comparisonPeriods' => $periods,
            'periodDescription' => $currentPeriod['label'],
            'startDate' => $currentPeriod['start'],
            'reportDate' => $currentPeriod['end'],
            'priorYearStartDate' => $previousPeriod['start'],
            'priorYearDate' => $previousPeriod['end'],
        ];
    }
}
