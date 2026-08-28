<?php

use App\Livewire\Reports\RollingCashFlow\ScheduleInvoiceCollections;

it('defaults to due_date ascending', function () {
    $component = new ScheduleInvoiceCollections();

    expect($component->sortBy)->toBe('due_date');
    expect($component->sortDirection)->toBe('asc');
});

it('resolves amount to total minus collected minus ewt', function () {
    $component = new ScheduleInvoiceCollections();

    $invoice = (object) [
        'total' => 1000,
        'histories' => collect([
            (object) ['amount' => 200],
            (object) ['amount' => 100],
        ]),
        'ewt' => 50,
    ];

    expect($component->sortValue($invoice, 'amount'))->toBe(650);
});

it('resolves project and customer from relations', function () {
    $component = new ScheduleInvoiceCollections();

    $invoice = (object) [
        'project' => (object) ['name' => 'Proj A'],
        'customer' => (object) ['entry' => 'Cust A'],
        'invoiceItems' => collect([(object) ['description' => 'Desc A']]),
    ];

    expect($component->sortValue($invoice, 'project'))->toBe('Proj A');
    expect($component->sortValue($invoice, 'customer'))->toBe('Cust A');
    expect($component->sortValue($invoice, 'description'))->toBe('Desc A');
});

it('sorts invoices by amount descending', function () {
    $component = new ScheduleInvoiceCollections();
    $component->sortBy = 'amount';
    $component->sortDirection = 'desc';

    $records = collect([
        (object) ['total' => 1000, 'histories' => collect([(object) ['amount' => 200]]), 'ewt' => 50], // 750
        (object) ['total' => 1000, 'histories' => collect([(object) ['amount' => 500]]), 'ewt' => 50], // 450
        (object) ['total' => 1000, 'histories' => collect([(object) ['amount' => 100]]), 'ewt' => 50], // 850
    ]);

    expect($component->applySort($records)->map(
        fn ($r) => $r->total - $r->histories->sum('amount') - $r->ewt
    )->all())->toBe([850, 750, 450]);
});
