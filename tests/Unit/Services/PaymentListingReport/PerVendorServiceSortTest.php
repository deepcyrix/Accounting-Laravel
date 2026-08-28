<?php

use App\Services\Reports\PaymentListingReport\PerVendorService;

it('sorts payment requests by code ascending', function () {
    $service = new PerVendorService();

    $a = makeListingPaymentRequest('PR-002');
    $b = makeListingPaymentRequest('PR-001');

    $sorted = $service->sortPaymentRequests(collect([$a, $b]), [], 'code', 'asc');

    expect($sorted->pluck('code')->all())->toBe(['PR-001', 'PR-002']);
});

it('sorts payment requests by a date column using payment_listings', function () {
    $service = new PerVendorService();

    $a = makeListingPaymentRequest('PR-001');
    $b = makeListingPaymentRequest('PR-002');
    $listings = [
        'PR-001' => ['2026-08-31' => 100.0],
        'PR-002' => ['2026-08-31' => 500.0],
    ];

    $sorted = $service->sortPaymentRequests(collect([$a, $b]), $listings, '2026-08-31', 'desc');

    expect($sorted->first()->code)->toBe('PR-002');
});

function makeListingPaymentRequest(string $code)
{
    return (object) [
        'code' => $code,
        'request_date' => '2026-08-01',
        'req_payment_date' => '2026-08-31',
        'payee' => (object) ['entry' => 'Vendor'],
        'total_check_vouchers' => 0,
        'total_cash_vouchers' => 0,
        'total_petty_cash_vouchers' => 0,
        'total_telex_vouchers' => 0,
        'total_disbursement_vouchers' => 0,
    ];
}