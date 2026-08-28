<?php

use App\Livewire\Reports\RollingCashFlow\ScheduleAcknowledgementReceipt;

it('defaults to received_date ascending', function () {
    $component = new ScheduleAcknowledgementReceipt();

    expect($component->sortBy)->toBe('received_date');
    expect($component->sortDirection)->toBe('asc');
});

it('resolves all AR columns', function () {
    $component = new ScheduleAcknowledgementReceipt();

    $receipt = (object) [
        'code' => 'AR-1',
        'purpose' => 'Deposit',
        'receiver' => 'Jane',
        'received_date' => '2026-08-01',
        'amount' => 5000,
    ];

    expect($component->sortValue($receipt, 'code'))->toBe('AR-1');
    expect($component->sortValue($receipt, 'purpose'))->toBe('Deposit');
    expect($component->sortValue($receipt, 'receiver'))->toBe('Jane');
    expect($component->sortValue($receipt, 'received_date'))->toBe('2026-08-01');
    expect($component->sortValue($receipt, 'amount'))->toBe(5000);
});

it('sorts receipts by amount ascending', function () {
    $component = new ScheduleAcknowledgementReceipt();
    $component->sortBy = 'amount';

    $records = collect([
        (object) ['amount' => 9000],
        (object) ['amount' => 1000],
        (object) ['amount' => 5000],
    ]);

    expect($component->applySort($records)->pluck('amount')->all())->toBe([1000, 5000, 9000]);
});
