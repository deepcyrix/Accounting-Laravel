<?php

use App\Http\Controllers\Reports\RollingCashController;

it('reorders forecast line items by a selected date descending', function () {
    $controller = new RollingCashController();

    $keys = ['invoices', 'receipts', 'other_inflows'];
    $rowValues = [
        'invoices' => ['2026-08-31' => 100],
        'receipts' => ['2026-08-31' => 900],
        'other_inflows' => ['2026-08-31' => 300],
    ];

    $sorted = $controller->sortRollingForecastRows($keys, $rowValues, '2026-08-31', 'desc');

    expect($sorted)->toBe(['receipts', 'other_inflows', 'invoices']);
});

it('keeps legacy row order when sort is null', function () {
    $controller = new RollingCashController();

    $keys = ['invoices', 'receipts', 'other_inflows'];

    $sorted = $controller->sortRollingForecastRows($keys, [], null, 'asc');

    expect($sorted)->toBe($keys);
});

it('guards export-mirror equivalence: mirror reorders rows like sortRollingForecastRows', function () {
    $controller = new RollingCashController();

    $keys = ['invoices', 'receipts', 'other_inflows'];
    $sort = '2026-08-31';
    $direction = 'desc';
    $rowValues = [
        'invoices' => ['2026-08-31' => 100],
        'receipts' => ['2026-08-31' => 900],
        'other_inflows' => ['2026-08-31' => 300],
    ];

    $seamOrder = $controller->sortRollingForecastRows($keys, $rowValues, $sort, $direction);

    // Mirror of the export rowOrderAddition block (RollingCashFlowForecast/CashPosition must match the seam).
    $mirrorOrder = $sort === null || ! isset($rowValues['invoices'][$sort])
        ? $keys
        : collect($keys)
            ->sortBy(fn($key) => (float) ($rowValues[$key][$sort] ?? 0), SORT_REGULAR, $direction === 'desc')
            ->values()
            ->all();

    expect($mirrorOrder)->toBe($seamOrder);
});

it('sorts bank accounts by a date previous balance descending', function () {
    $controller = new RollingCashController();

    $b = makeStubRollingBankAccount(2, 'Beta Bank', 'B', ['2026-08-31' => 100]);
    $a = makeStubRollingBankAccount(1, 'Alpha Bank', 'A', ['2026-08-31' => 900]);

    $sorted = $controller->sortRollingBankAccounts(collect([$b, $a]), '2026-08-31', 'desc');

    expect($sorted->first()->id)->toBe(1);
});

it('sorts bank accounts by bank_filter ascending', function () {
    $controller = new RollingCashController();

    $zebra = makeStubRollingBankAccount(2, 'Zebra Bank', 'Z');
    $alpha = makeStubRollingBankAccount(1, 'Alpha Bank', 'A');

    $sorted = $controller->sortRollingBankAccounts(collect([$zebra, $alpha]), 'bank_account', 'asc');

    expect($sorted->first()->id)->toBe(1);
});

it('keeps DB order for an unknown sort', function () {
    $controller = new RollingCashController();

    $a = makeStubRollingBankAccount(1, 'Alpha Bank', 'A');
    $b = makeStubRollingBankAccount(2, 'Beta Bank', 'B');

    $sorted = $controller->sortRollingBankAccounts(collect([$a, $b]), 'bogus', 'asc');

    expect($sorted->pluck('id')->all())->toBe([1, 2]);
});

function makeStubRollingBankAccount(int $id, string $bankFilter, string $description, array $balances = [])
{
    return new class($id, $bankFilter, $description, $balances) {
        public function __construct(
            public int $id,
            public string $bank_filter,
            public string $description,
            public array $balances = [],
        ) {
        }

        public function getPreviousBalanceAttribute($date)
        {
            return $this->balances[$date] ?? 0;
        }
    };
}