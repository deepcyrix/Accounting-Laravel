<?php

use App\Services\Reports\ArcReport\ArcReportService;

it('sorts projects by name ascending', function () {
    $service = new ArcReportService();

    $zebra = makeStubProject('Zebra', 'P2');
    $alpha = makeStubProject('Alpha', 'P1');

    $sorted = $service->sortRows(collect([$zebra, $alpha]), 'name', 'asc');

    expect($sorted->pluck('code')->all())->toBe(['P1', 'P2']);
});

it('sorts projects by percentage completion descending', function () {
    $service = new ArcReportService();

    $half = makeStubProject('Half', 'P1', 100, 50);
    $done = makeStubProject('Done', 'P2', 100, 100);

    $sorted = $service->sortRows(collect([$half, $done]), 'percentage', 'desc');

    expect($sorted->first()->code)->toBe('P2');
});

it('pushes projects with null expected date last', function () {
    $service = new ArcReportService();

    $dated = makeStubProject('Dated', 'P1');
    $dated->arc = (object) ['expected_date' => '2026-09-30'];
    $undated = makeStubProject('Undated', 'P2');

    $sorted = $service->sortRows(collect([$undated, $dated]), 'expected_date', 'asc');

    expect($sorted->last()->code)->toBe('P2');
});

it('sorts projects by invoice amount using the adjusted total', function () {
    $service = new ArcReportService();

    $a = makeStubProject('Alpha', 'P1');
    $a->adjusted_invoice_total = 900.0;

    $b = makeStubProject('Beta', 'P2');
    $b->adjusted_invoice_total = 300.0;

    $sorted = $service->sortRows(collect([$a, $b]), 'getInvoiceAmount', 'asc');

    expect($sorted->first()->code)->toBe('P2');
});

it('sorts projects by collection using the summed paid cash', function () {
    $service = new ArcReportService();

    $a = makeStubProject('Alpha', 'P1');
    $a->invoices = collect([(object) ['paid_cash' => 100.0, 'total_cwt' => 0.0, 'total' => 100.0]]);

    $b = makeStubProject('Beta', 'P2');
    $b->invoices = collect([(object) ['paid_cash' => 40.0, 'total_cwt' => 0.0, 'total' => 40.0]]);

    $sorted = $service->sortRows(collect([$a, $b]), 'getCollection', 'asc');

    expect($sorted->first()->code)->toBe('P2');
});

function makeStubProject(string $name, string $code, float $amount = 100.0, float $invoiced = 0.0)
{
    $invoices = collect();
    if ($invoiced > 0) {
        $invoices = collect([(object) ['total' => $invoiced, 'paid_cash' => 0.0, 'total_cwt' => 0.0]]);
    }

    return (object) [
        'code' => $code,
        'name' => $name,
        'customer_id' => 1,
        'tax_type' => 'vat',
        'contract_date' => '2026-01-01',
        'exvat' => 0.0,
        'vat' => 0.0,
        'amount' => $amount,
        'adjusted_invoice_total' => $invoiced,
        'total_tcr' => 0.0,
        'customer' => (object) ['entry' => $name, 'code' => 'C1'],
        'arc' => null,
        'invoices' => $invoices,
    ];
}
