<?php

const INVOICE_STATUS_CONTROLLER = 'app/Http/Controllers/Inflows/BaseInvoiceController.php';

function invoiceStatusExecutableSource(string $repoRelativePath): string
{
    $full = dirname(__DIR__, 4) . '/' . $repoRelativePath;
    expect(is_file($full))->toBeTrue('Source missing at ' . $full);

    $source = (string) file_get_contents($full);
    $source = preg_replace('#/\*.*?\*/#s', '', $source);
    $source = preg_replace('#(^|\s)//.*$#m', '$1', $source);

    return $source;
}

it('storing an invoice marks the sales order as With invoice', function () {
    $source = invoiceStatusExecutableSource(INVOICE_STATUS_CONTROLLER);

    expect($source)->toContain("'With invoice'")
        ->and($source)->not->toContain('With sales invoice')
        ->and($source)->not->toContain('With service invoice')
        ->and($source)->not->toContain('With progress billing invoice');
});

it('invoice controller does not derive the order status from the module name', function () {
    $source = invoiceStatusExecutableSource(INVOICE_STATUS_CONTROLLER);
    $dollar = '$';
    $dynamic = '"With ' . $dollar . 'this->lcModuleSingle"';
    $dynamicSingle = "'With " . $dollar . 'this->lcModuleSingle' . "'";
    $dynamicBraced = '"With {' . $dollar . 'this->lcModuleSingle}"';

    expect($source)->not->toContain($dynamic)
        ->and($source)->not->toContain($dynamicSingle)
        ->and($source)->not->toContain($dynamicBraced);
});

it('sales order and job order tables have no None fallback', function () {
    $tables = [
        'resources/views/portal/inflows/sales-orders/table.blade.php',
        'resources/views/portal/inflows/job-orders/table.blade.php',
        'resources/views/backoffice/sales-orders/table.blade.php',
        'resources/views/backoffice/job-orders/table.blade.php',
        'resources/views/livewire/masterlist/customers/sales-order-list.blade.php',
        'resources/views/livewire/masterlist/customers/job-order-list.blade.php',
    ];

    foreach ($tables as $table) {
        $source = invoiceStatusExecutableSource($table);

        expect(str_contains($source, "@case('With invoice')"))->toBeTrue('Table ' . $table . " must handle 'With invoice'.");
        expect(str_contains($source, '>None<'))->toBeFalse('Table ' . $table . ' must not have a None fallback.');
    }
});
