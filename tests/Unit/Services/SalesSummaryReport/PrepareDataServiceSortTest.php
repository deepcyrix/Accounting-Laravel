<?php

use App\Services\Reports\SalesSummaryReport\PrepareDataService;

it('reorders months by a selected year total ascending', function () {
    $service = new PrepareDataService();

    $months = collect(['January', 'February', 'March']);
    $groupedSales = collect([
        '2026-January' => 100.0,
        '2026-February' => 50.0,
        '2026-March' => 300.0,
    ]);

    $sorted = $service->sortMonths($months, $groupedSales, '2026', 'asc');

    expect($sorted->all())->toBe(['February', 'January', 'March']);
});

it('leaves months unchanged when sort is not a year', function () {
    $service = new PrepareDataService();

    $months = collect(['January', 'February']);
    $groupedSales = collect(['2026-January' => 100.0, '2026-February' => 50.0]);

    $sorted = $service->sortMonths($months, $groupedSales, 'bogus', 'asc');

    expect($sorted->all())->toBe(['January', 'February']);
});

it('reorders vat rows by a selected year total descending', function () {
    $service = new PrepareDataService();

    $rows = [
        'vat_sales' => ['label' => 'VAT Sales', 'key' => 'vat_sales'],
        'zero_rated' => ['label' => 'Zero Rated VAT', 'key' => 'zero_rated'],
        'non_vat' => ['label' => 'Non VAT', 'key' => 'non_vat'],
    ];

    $totalsByYear = collect([
        '2026' => ['vat_sales' => 10, 'zero_rated' => 80, 'non_vat' => 30],
    ]);

    $sorted = $service->sortVatRows($rows, $totalsByYear, '2026', 'desc');

    expect(array_keys($sorted))->toBe(['zero_rated', 'non_vat', 'vat_sales']);
});
