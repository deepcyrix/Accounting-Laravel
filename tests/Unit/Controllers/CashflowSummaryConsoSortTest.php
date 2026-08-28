<?php

use App\Http\Controllers\Reports\CashflowSummaryController;

it('reorders conso body rows by a selected date descending', function () {
    $controller = new CashflowSummaryController();

    $keys = ['invoice_collection', 'advance_collection', 'other_inflow', 'cash_inflow', 'disbursement'];
    $rowValues = [
        'invoice_collection' => ['2026-08-31' => 100],
        'advance_collection' => ['2026-08-31' => 900],
        'other_inflow' => ['2026-08-31' => 300],
        'cash_inflow' => ['2026-08-31' => 50],
        'disbursement' => ['2026-08-31' => 700],
    ];

    $sorted = $controller->sortConsoRows($keys, $rowValues, '2026-08-31', 'desc');

    expect($sorted)->toBe([
        'advance_collection', 'disbursement', 'other_inflow', 'invoice_collection', 'cash_inflow',
    ]);
});

it('keeps legacy row order when sort is null', function () {
    $controller = new CashflowSummaryController();

    $keys = ['invoice_collection', 'advance_collection', 'other_inflow', 'cash_inflow', 'disbursement'];

    $sorted = $controller->sortConsoRows($keys, [], null, 'asc');

    expect($sorted)->toBe($keys);
});
