<?php

use App\Livewire\Reports\RollingCashFlow\ScheduleBudgetAllocations;

it('defaults to approx_date ascending', function () {
    $component = new ScheduleBudgetAllocations();

    expect($component->sortBy)->toBe('approx_date');
    expect($component->sortDirection)->toBe('asc');
});

it('resolves budget allocation columns', function () {
    $component = new ScheduleBudgetAllocations();

    $ba = (object) [
        'project' => (object) ['name' => 'Proj D'],
        'payee' => (object) ['entry' => 'Vendor D'],
        'code' => 'BA-1',
        'allocationItems' => collect([(object) ['allocation_item' => 'Hardware']]),
        'purpose' => 'Buildout',
        'approx_date' => '2026-08-18',
        'total_amt' => 22000,
    ];

    expect($component->sortValue($ba, 'project'))->toBe('Proj D');
    expect($component->sortValue($ba, 'payee'))->toBe('Vendor D');
    expect($component->sortValue($ba, 'code'))->toBe('BA-1');
    expect($component->sortValue($ba, 'allocation_items'))->toBe('Hardware');
    expect($component->sortValue($ba, 'purpose'))->toBe('Buildout');
    expect($component->sortValue($ba, 'approx_date'))->toBe('2026-08-18');
    expect($component->sortValue($ba, 'amount'))->toBe(22000);
});

it('sorts budget allocations by amount descending', function () {
    $component = new ScheduleBudgetAllocations();
    $component->sortBy = 'amount';
    $component->sortDirection = 'desc';

    $records = collect([
        (object) ['total_amt' => 5000],
        (object) ['total_amt' => 15000],
        (object) ['total_amt' => 10000],
    ]);

    expect($component->applySort($records)->pluck('total_amt')->all())->toBe([15000, 10000, 5000]);
});
