<?php

use App\Services\Reports\ApAgingReport\DetailedService;
use Carbon\Carbon;

it('sorts detailed rows by vendor ascending', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $a = makeStubPaymentRequest('PR-001', ['payee' => (object) ['entry' => 'Zebra']]);
    $b = makeStubPaymentRequest('PR-002', ['payee' => (object) ['entry' => 'Alpha']]);

    $sorted = $service->sortRows(collect([$a, $b]), 'vendor', 'asc', $reportDate);

    expect($sorted->pluck('code')->all())->toBe(['PR-002', 'PR-001']);
});

it('sorts by days outstanding descending using the report date', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $overdue = makeStubPaymentRequest('PR-001', ['req_payment_date' => '2026-08-10']);
    $current = makeStubPaymentRequest('PR-002', ['req_payment_date' => '2026-09-01']);

    $sorted = $service->sortRows(collect([$current, $overdue]), 'getDaysOutstanding', 'desc', $reportDate);

    expect($sorted->first()->code)->toBe('PR-001');
});

it('pushes payment requests with no payee last when sorting by vendor', function () {
    $service = new DetailedService();
    $reportDate = Carbon::parse('2026-08-18');

    $withPayee = makeStubPaymentRequest('PR-001', ['payee' => (object) ['entry' => 'Alpha']]);
    $noPayee = makeStubPaymentRequest('PR-002', ['payee' => null]);

    $sorted = $service->sortRows(collect([$noPayee, $withPayee]), 'vendor', 'asc', $reportDate);

    expect($sorted->last()->code)->toBe('PR-002');
});

function makeStubPaymentRequest(string $code, array $overrides = [], array $paid = [])
{
    $base = [
        'code' => $code,
        'request_date' => '2026-08-01',
        'req_payment_date' => '2026-08-31',
        'total_amt' => 1000.0,
        'payee' => (object) ['entry' => 'Vendor'],
    ];
    $paymentRequest = (object) array_merge($base, $overrides);

    $items = collect(array_map(fn ($a) => (object) ['pivot' => (object) ['amount' => $a]], $paid));
    $vouchers = new class($items) {
        public function __construct(public $items) {}
        public function where($col, $op, $val = null) { return $this; }
        public function pluck($col) { return $this->items->pluck($col); }
    };
    $paymentRequest->relatedVoucher = function () use ($vouchers) {
        return $vouchers;
    };

    return $paymentRequest;
}