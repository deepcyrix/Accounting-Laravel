<?php

use App\Services\Reports\SalesRecon\InvoiceRowSorter;

it('sorts invoices by status name ascending', function () {
    $sorter = new InvoiceRowSorter();

    $sent = makeStubInvoice('INV-1', 'Sent to client');
    $draft = makeStubInvoice('INV-2', 'Draft');

    $sorted = $sorter->sort(collect([$sent, $draft]), 'status', 'asc');

    expect($sorted->first()->code)->toBe('INV-2');
});

it('sorts by status via a real currentStatus method on model-shaped objects', function () {
    $sorter = new InvoiceRowSorter();

    $sent = new class {
        public $code = 'INV-1';
        public $tax_code_id = 1;

        public function currentStatus()
        {
            return (object) ['name' => 'Sent to client'];
        }
    };

    $draft = new class {
        public $code = 'INV-2';
        public $tax_code_id = 1;

        public function currentStatus()
        {
            return (object) ['name' => 'Draft'];
        }
    };

    $sorted = $sorter->sort(collect([$sent, $draft]), 'status', 'asc');

    expect($sorted->first()->code)->toBe('INV-2');
});

it('sorts invoices by total (getGrandTotal) descending', function () {
    $sorter = new InvoiceRowSorter();

    $small = makeStubInvoice('INV-1', 'Draft', 100, 80);
    $big = makeStubInvoice('INV-2', 'Draft', 500, 400);

    $sorted = $sorter->sort(collect([$small, $big]), 'getGrandTotal', 'desc');

    expect($sorted->first()->code)->toBe('INV-2');
});

it('pushes invoices with no project last when sorting by project', function () {
    $sorter = new InvoiceRowSorter();

    $withProject = makeStubInvoice('INV-1', 'Draft');
    $withProject->project = (object) ['name' => 'Alpha'];
    $withoutProject = makeStubInvoice('INV-2', 'Draft');

    $sorted = $sorter->sort(collect([$withoutProject, $withProject]), 'project', 'asc');

    expect($sorted->last()->code)->toBe('INV-2');
});

function makeStubInvoice(string $code, string $status, float $subtotal = 100.0, float $debit = 0.0)
{
    $invoice = (object) [
        'code' => $code,
        'subtotal' => $subtotal,
        'vat' => 0.0,
        'ewt' => 0.0,
        'balance' => 0.0,
        'subtotal_sales' => $subtotal,
        'ptd' => 0.0,
        'inv_date' => '2026-01-01',
        'due_date' => '2026-01-31',
        'customer' => (object) ['entry' => 'Customer'],
        'project' => null,
        'total_increase' => $debit,
        'total_decrease' => 0.0,
        'debit_compute' => $debit,
        'adjusted_total' => $subtotal + $debit,
        'tax_code_id' => 1,
    ];

    $invoice->currentStatus = fn () => (object) ['name' => $status];

    return $invoice;
}
