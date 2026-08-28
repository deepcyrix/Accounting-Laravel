<?php

use App\Livewire\Reports\RollingCashFlow\SchedulePaymentRequest;

it('defaults to req_payment_date ascending', function () {
    $component = new SchedulePaymentRequest();

    expect($component->sortBy)->toBe('req_payment_date');
    expect($component->sortDirection)->toBe('asc');
});

it('resolves payment request columns', function () {
    $component = new SchedulePaymentRequest();

    $pr = (object) [
        'project' => (object) ['name' => 'Proj C'],
        'payee' => (object) ['entry' => 'Vendor C'],
        'code' => 'PR-1',
        'purpose' => 'Materials',
        'req_payment_date' => '2026-08-12',
        'total_amt' => 12000,
    ];

    expect($component->sortValue($pr, 'project'))->toBe('Proj C');
    expect($component->sortValue($pr, 'payee'))->toBe('Vendor C');
    expect($component->sortValue($pr, 'code'))->toBe('PR-1');
    expect($component->sortValue($pr, 'purpose'))->toBe('Materials');
    expect($component->sortValue($pr, 'req_payment_date'))->toBe('2026-08-12');
    expect($component->sortValue($pr, 'amount'))->toBe(12000);
});

it('sorts payment requests by code ascending', function () {
    $component = new SchedulePaymentRequest();
    $component->sortBy = 'code';

    $records = collect([
        (object) ['code' => 'PR-3'],
        (object) ['code' => 'PR-1'],
        (object) ['code' => 'PR-2'],
    ]);

    expect($component->applySort($records)->pluck('code')->all())->toBe(['PR-1', 'PR-2', 'PR-3']);
});
