<?php

use App\Services\Reports\FinancialReportPeriodService;

it('builds annual report periods with prior-year comparisons', function () {
    $result = app(FinancialReportPeriodService::class)->build([
        'period' => 'yearly',
        'year' => 2025,
        'compare_periods' => 2,
        'coa_level' => 2,
    ]);

    expect($result['comparisonPeriods'])->toHaveCount(3)
        ->and($result['comparisonPeriods'][0]['label'])->toBe('2025')
        ->and($result['comparisonPeriods'][0]['start']->toDateString())->toBe('2025-01-01')
        ->and($result['comparisonPeriods'][0]['end']->toDateString())->toBe('2025-12-31')
        ->and($result['comparisonPeriods'][2]['label'])->toBe('2023')
        ->and($result['coaLevel'])->toBe(2);
});

it('rolls quarterly comparisons back across calendar years', function () {
    $result = app(FinancialReportPeriodService::class)->build([
        'period' => 'quarterly',
        'year' => 2025,
        'quarter' => 1,
        'compare_periods' => 2,
        'coa_level' => 3,
    ]);

    expect($result['comparisonPeriods'])->toHaveCount(3)
        ->and($result['comparisonPeriods'][0]['label'])->toBe('Q1 2025')
        ->and($result['comparisonPeriods'][0]['start']->toDateString())->toBe('2025-01-01')
        ->and($result['comparisonPeriods'][0]['end']->toDateString())->toBe('2025-03-31')
        ->and($result['comparisonPeriods'][1]['label'])->toBe('Q4 2024')
        ->and($result['comparisonPeriods'][2]['label'])->toBe('Q3 2024');
});

it('builds monthly periods with correct month-end dates', function () {
    $result = app(FinancialReportPeriodService::class)->build([
        'period' => 'monthly',
        'year' => 2024,
        'month' => 3,
        'compare_periods' => 2,
        'coa_level' => 2,
    ]);

    expect($result['comparisonPeriods'][0]['label'])->toBe('March 2024')
        ->and($result['comparisonPeriods'][0]['end']->toDateString())->toBe('2024-03-31')
        ->and($result['comparisonPeriods'][1]['label'])->toBe('February 2024')
        ->and($result['comparisonPeriods'][1]['end']->toDateString())->toBe('2024-02-29')
        ->and($result['comparisonPeriods'][2]['label'])->toBe('January 2024');
});
