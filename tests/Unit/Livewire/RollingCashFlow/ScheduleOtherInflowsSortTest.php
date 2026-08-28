<?php

use App\Livewire\Reports\RollingCashFlow\ScheduleOtherInflows;

it('defaults to expected_date ascending', function () {
    $component = new ScheduleOtherInflows();

    expect($component->sortBy)->toBe('expected_date');
    expect($component->sortDirection)->toBe('asc');
});

it('resolves other inflow columns', function () {
    $component = new ScheduleOtherInflows();

    $inflow = (object) [
        'project' => (object) ['name' => 'Proj B'],
        'customer' => (object) ['entry' => 'Cust B'],
        'code' => 'OT-1',
        'items' => collect([(object) ['inflow_item' => 'Consulting']]),
        'description' => 'Retainer',
        'expected_date' => '2026-08-15',
        'total_expected_amt' => 7500,
    ];

    expect($component->sortValue($inflow, 'project'))->toBe('Proj B');
    expect($component->sortValue($inflow, 'customer'))->toBe('Cust B');
    expect($component->sortValue($inflow, 'code'))->toBe('OT-1');
    expect($component->sortValue($inflow, 'items'))->toBe('Consulting');
    expect($component->sortValue($inflow, 'description'))->toBe('Retainer');
    expect($component->sortValue($inflow, 'expected_date'))->toBe('2026-08-15');
    expect($component->sortValue($inflow, 'amount'))->toBe(7500);
});

it('sorts by expected_date descending', function () {
    $component = new ScheduleOtherInflows();
    $component->sortBy = 'expected_date';
    $component->sortDirection = 'desc';

    $records = collect([
        (object) ['expected_date' => '2026-08-01'],
        (object) ['expected_date' => '2026-08-20'],
        (object) ['expected_date' => '2026-08-10'],
    ]);

    expect($component->applySort($records)->pluck('expected_date')->all())
        ->toBe(['2026-08-20', '2026-08-10', '2026-08-01']);
});
