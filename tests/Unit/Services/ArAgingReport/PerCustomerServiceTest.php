<?php

use App\Services\Reports\ArAgingReport\PerCustomerService;
use Carbon\Carbon;

it('sorts per-customer rows by entry ascending', function () {
    $service = new PerCustomerService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeStubCustomer('Zebra Corp');
    $b = makeStubCustomer('Alpha Inc');
    $c = makeStubCustomer(null, 'Bob', 'Smith');

    $sorted = $service->sortRows(collect([$a, $b, $c]), 'getEntry', 'asc', $reportDate);

    expect($sorted->pluck('__key')->all())->toBe(['Alpha Inc', 'Bob Smith', 'Zebra Corp']);
});

it('pushes customers without an entry to the end', function () {
    $service = new PerCustomerService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeStubCustomer(null, null, null);
    $b = makeStubCustomer('Beta');

    $sorted = $service->sortRows(collect([$a, $b]), 'getEntry', 'asc', $reportDate);

    expect($sorted->first()->company_name)->toBe('Beta');
});

it('sorts customers by grand total using the mapped adjusted total', function () {
    $service = new PerCustomerService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeStubCustomer('Alpha');
    $a->adjusted_grandTotal = 1000.0;
    $a->invoices = collect([(object) ['paid_amount' => 200.0]]);

    $b = makeStubCustomer('Beta');
    $b->adjusted_grandTotal = 1000.0;
    $b->invoices = collect([(object) ['paid_amount' => 700.0]]);

    $sorted = $service->sortRows(collect([$a, $b]), 'getGrandTotal', 'asc', $reportDate);

    expect($sorted->first()->company_name)->toBe('Beta');
});

it('uses the grand total as the default sort value', function () {
    $service = new PerCustomerService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeStubCustomer('Alpha');
    $a->adjusted_grandTotal = 1000.0;
    $a->invoices = collect([(object) ['paid_amount' => 300.0]]);

    $b = makeStubCustomer('Beta');
    $b->adjusted_grandTotal = 1000.0;
    $b->invoices = collect([(object) ['paid_amount' => 900.0]]);

    $sorted = $service->sortRows(collect([$a, $b]), 'defaultSort', 'asc', $reportDate);

    expect($sorted->first()->company_name)->toBe('Beta');
});

function makeStubCustomer(?string $company, ?string $first = null, ?string $last = null)
{
    return (object) [
        'company_name' => $company,
        'first_name' => $first,
        'last_name' => $last,
        '__key' => $company ?? ($first ? "$first $last" : null),
        'invoices' => collect(),
    ];
}
