<?php

use App\Services\Reports\PaymentListingReport\ConsolidatedService;

it('reorders voucher rows by a selected date column descending', function () {
    $service = new ConsolidatedService();

    $vouchers = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];
    $listings = [
        'cashVouchers' => ['2026-08-31' => 100.0],
        'checkVouchers' => ['2026-08-31' => 900.0],
        'pettyCashVouchers' => ['2026-08-31' => 300.0],
        'telexVouchers' => ['2026-08-31' => 50.0],
        'disbursementVouchers' => ['2026-08-31' => 700.0],
    ];

    $sorted = $service->sortVoucherRows($vouchers, $listings, '2026-08-31', 'desc');

    expect($sorted)->toBe([
        'checkVouchers', 'disbursementVouchers', 'pettyCashVouchers', 'cashVouchers', 'telexVouchers',
    ]);
});

it('keeps legacy voucher order when sort is null', function () {
    $service = new ConsolidatedService();

    $vouchers = ['cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'];

    $sorted = $service->sortVoucherRows($vouchers, [], null, 'asc');

    expect($sorted)->toBe($vouchers);
});