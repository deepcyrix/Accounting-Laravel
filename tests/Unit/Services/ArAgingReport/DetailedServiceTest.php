<?php

use App\Services\Reports\ArAgingReport\DetailedService;
use Carbon\Carbon;

it('sorts detailed rows by customer entry ascending', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeDetailedStubInvoice('Zebra Corp');
    $b = makeDetailedStubInvoice('Alpha Inc');

    $sorted = $service->sortRows(collect([$a, $b]), 'getEntry', 'asc', $reportDate);

    expect($sorted->first()->code)->toBe('INV-A');
});

it('sorts detailed rows by code descending', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeDetailedStubInvoice('Alpha');
    $b = makeDetailedStubInvoice('Zebra');

    $sorted = $service->sortRows(collect([$a, $b]), 'code', 'desc', $reportDate);

    expect($sorted->pluck('code')->all())->toBe(['INV-B', 'INV-A']);
});

it('sorts by days outstanding using the report date', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $overdue = makeDetailedStubInvoice('A', ['due_date' => '2026-08-10']);
    $current = makeDetailedStubInvoice('B', ['due_date' => '2026-09-01']);

    $sorted = $service->sortRows(collect([$current, $overdue]), 'getDaysOutstanding', 'desc', $reportDate);

    expect($sorted->first()->code)->toBe('INV-A');
});

it('sorts by outstanding amount using the mapped amount', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeDetailedStubInvoice('A', ['amount' => 300.0]);
    $b = makeDetailedStubInvoice('Zebra', ['amount' => 900.0]);

    $sorted = $service->sortRows(collect([$b, $a]), 'getOutstandingAmount', 'asc', $reportDate);

    expect($sorted->first()->code)->toBe('INV-A');
});

it('sorts by remaining cash balance using the mapped cash_balance', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeDetailedStubInvoice('A', ['cash_balance' => 500.0]);
    $b = makeDetailedStubInvoice('Zebra', ['cash_balance' => 100.0]);

    $sorted = $service->sortRows(collect([$a, $b]), 'getRemainingCashBalance', 'asc', $reportDate);

    expect($sorted->first()->code)->toBe('INV-B');
});

it('sorts future-due invoices first in the current bucket', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $future = makeDetailedStubInvoice('A', ['due_date' => '2026-09-01', 'amount' => 500.0]);
    $pastDue = makeDetailedStubInvoice('Zebra', ['due_date' => '2026-08-01', 'amount' => 500.0]);

    $sorted = $service->sortRows(collect([$pastDue, $future]), 'getCurrent', 'asc', $reportDate);

    expect($sorted->first()->code)->toBe('INV-A');
});

function makeDetailedStubInvoice(string $customerEntry, array $overrides = [])
{
    return (object) array_merge([
        'code' => strtoupper($customerEntry[0]) === 'Z' ? 'INV-B' : 'INV-A',
        'inv_date' => '2026-08-01',
        'due_date' => '2026-08-31',
        'total' => 1000.0,
        'paid_amount' => 0.0,
        'ewt' => 0.0,
        'total_increase' => 0.0,
        'total_decrease' => 0.0,
        'adjusted_total' => 1000.0,
        'amount' => 1000.0,
        'cash_balance' => 1000.0,
        'taxCred' => 0.0,
        'customer' => (object) ['entry' => $customerEntry],
        'project' => null,
        'histories' => collect(),
    ], $overrides);
}
