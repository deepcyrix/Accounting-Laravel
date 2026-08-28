<?php

use App\Services\Reports\ExpenseSummaryReport\PrepareDataService;

it('reorders months by a selected year total ascending', function () {
    $service = new PrepareDataService();

    $months = collect(['January', 'February', 'March']);
    $groupedValues = collect([
        '2026-January' => 100.0,
        '2026-February' => 50.0,
        '2026-March' => 300.0,
    ]);

    $sorted = $service->sortMonths($months, $groupedValues, '2026', 'asc');

    expect($sorted->all())->toBe(['February', 'January', 'March']);
});

it('leaves months unchanged when sort is not a year', function () {
    $service = new PrepareDataService();

    $months = collect(['January', 'February']);
    $groupedValues = collect(['2026-January' => 100.0, '2026-February' => 50.0]);

    $sorted = $service->sortMonths($months, $groupedValues, 'bogus', 'asc');

    expect($sorted->all())->toBe(['January', 'February']);
});