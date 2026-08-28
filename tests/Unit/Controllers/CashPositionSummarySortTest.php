<?php

use App\Http\Controllers\Reports\CashPositionController;

it('sorts bank accounts by a date balance descending', function () {
    $controller = new CashPositionController();

    $b = makeStubBankAccount(2, 'Beta Bank', 'B', 100);
    $a = makeStubBankAccount(1, 'Alpha Bank', 'A', 900);

    $dayBalances = [
        '2026-08-31' => [
            2 => ['balance' => 100],
            1 => ['balance' => 900],
        ],
    ];

    $sorted = $controller->sortSummaryRows(collect([$b, $a]), $dayBalances, '2026-08-31', 'desc');

    expect($sorted->first()->id)->toBe(1);
});

it('sorts bank accounts by bank_filter ascending', function () {
    $controller = new CashPositionController();

    $zebra = makeStubBankAccount(2, 'Zebra Bank', 'Z', 0);
    $alpha = makeStubBankAccount(1, 'Alpha Bank', 'A', 0);

    $sorted = $controller->sortSummaryRows(collect([$zebra, $alpha]), [], 'bank_account', 'asc');

    expect($sorted->first()->id)->toBe(1);
});

it('keeps DB order when sort is empty', function () {
    $controller = new CashPositionController();

    $a = makeStubBankAccount(1, 'Alpha Bank', 'A', 0);
    $b = makeStubBankAccount(2, 'Beta Bank', 'B', 0);

    $sorted = $controller->sortSummaryRows(collect([$a, $b]), [], null, 'asc');

    expect($sorted->pluck('id')->all())->toBe([1, 2]);
});

function makeStubBankAccount(int $id, string $bankFilter, string $description, float $balance)
{
    return (object) [
        'id' => $id,
        'bank_filter' => $bankFilter,
        'description' => $description,
        'currency' => (object) ['iso_code' => 'PHP'],
        'opening_date' => '2020-01-01',
        'opening_balance' => 0,
        'balance' => $balance,
    ];
}