<?php

use App\Services\Reports\ApAgingReport\PerVendorService;
use Carbon\Carbon;

it('sorts vendors by entry ascending', function () {
    $service = new PerVendorService();
    $reportDate = Carbon::parse('2026-08-18');

    $zebra = makeStubVendor('Zebra Corp');
    $alpha = makeStubVendor('Alpha Inc');

    $sorted = $service->sortRows(collect([$zebra, $alpha]), 'getEntry', 'asc', $reportDate);

    expect($sorted->pluck('company_name')->all())->toBe(['Alpha Inc', 'Zebra Corp']);
});

it('pushes vendors with no entry last', function () {
    $service = new PerVendorService();
    $reportDate = Carbon::parse('2026-08-18');

    $named = makeStubVendor('Beta');
    $nameless = makeStubVendor(null);

    $sorted = $service->sortRows(collect([$nameless, $named]), 'getEntry', 'asc', $reportDate);

    expect($sorted->last()->company_name)->toBeNull();
});

function makeStubVendor(?string $company, array $paymentRequests = [])
{
    $vendor = (object) [
        'company_name' => $company,
        'first_name' => null,
        'last_name' => null,
        'paymentRequests' => collect($paymentRequests),
    ];
    return $vendor;
}