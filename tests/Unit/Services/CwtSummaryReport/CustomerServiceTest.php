<?php

use App\Services\Reports\CwtSummaryReport\CustomerService;

it('sorts customers by code ascending', function () {
    $service = new CustomerService();

    $b = makeStubCwtCustomer('C-002', 'Beta');
    $a = makeStubCwtCustomer('C-001', 'Alpha');

    $sorted = $service->sortRows(collect([$b, $a]), 'code', 'asc');

    expect($sorted->pluck('code')->all())->toBe(['C-001', 'C-002']);
});

it('sorts customers by entry ascending', function () {
    $service = new CustomerService();

    $zebra = makeStubCwtCustomer('C-002', 'Zebra Corp');
    $alpha = makeStubCwtCustomer('C-001', 'Alpha Inc');

    $sorted = $service->sortRows(collect([$zebra, $alpha]), 'getEntry', 'asc');

    expect($sorted->first()->company_name)->toBe('Alpha Inc');
});

it('sorts customers with no entry normally', function () {
    $service = new CustomerService();

    $named = makeStubCwtCustomer('C-001', 'Beta');
    $nameless = makeStubCwtCustomer('C-002', null);

    $sorted = $service->sortRows(collect([$named, $nameless]), 'getEntry', 'asc');

    expect($sorted->first()->company_name)->toBeNull();
    expect($sorted->last()->company_name)->toBe('Beta');
});

function makeStubCwtCustomer(string $code, ?string $company, array $attrs = [])
{
    return (object) array_merge([
        'code' => $code,
        'company_name' => $company,
        'first_name' => null,
        'last_name' => null,
        'total_tax_cert_receivable' => 0,
        'total_tax_cert_on_hand' => 0,
    ], $attrs);
}
