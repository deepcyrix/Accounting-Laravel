<?php

use App\Services\Reports\CashflowSummary\AllProjectsService;

it('sorts projects by name ascending', function () {
    $service = new AllProjectsService();

    $zebra = makeCashflowStubProject('PRJ-002', 'Zebra');
    $alpha = makeCashflowStubProject('PRJ-001', 'Alpha');

    $sorted = $service->sortRows(collect([$zebra, $alpha]), 'name', 'asc');

    expect($sorted->pluck('name')->all())->toBe(['Alpha', 'Zebra']);
});

it('sorts projects by a computed getter descending', function () {
    $service = new AllProjectsService();

    $low = makeCashflowStubProject('PRJ-001', 'Low', ['invoices' => [['bankTransactions' => [['amount' => 100]]]]]);
    $high = makeCashflowStubProject('PRJ-002', 'High', ['invoices' => [['bankTransactions' => [['amount' => 900]]]]]);

    $sorted = $service->sortRows(collect([$low, $high]), 'getActualInvoiceCollection', 'desc');

    expect($sorted->first()->code)->toBe('PRJ-002');
});

it('falls back to defaultSort for unknown keys', function () {
    $service = new AllProjectsService();

    $sorted = $service->sortRows(collect([makeCashflowStubProject('PRJ-002', 'Zebra'), makeCashflowStubProject('PRJ-001', 'Alpha')]), 'bogus', 'asc');

    expect($sorted->first()->name)->toBe('Alpha');
});

function makeCashflowStubProject(string $code, string $name, array $overrides = [])
{
    $project = (object) [
        'code' => $code,
        'name' => $name,
        'invoices' => collect(),
        'otherInflows' => collect(),
        'paymentRequests' => collect(),
    ];
    foreach ($overrides as $rel => $items) {
        $project->$rel = collect(array_map(function ($item) {
            $item = (object) $item;
            $item->bankTransactions = collect(array_map(fn ($t) => (object) ['pivot' => (object) ['allocated_amount' => $t['amount']]], $item->bankTransactions));
            return $item;
        }, $items));
    }
    return $project;
}