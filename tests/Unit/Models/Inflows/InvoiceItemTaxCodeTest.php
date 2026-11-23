<?php

use App\Models\Inflows\InvoiceItem;
use App\Models\TaxCode;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

uses(TestCase::class);

test('invoice items belong to their selected ATC', function () {
    $item = new InvoiceItem;

    expect($item->taxCode())
        ->toBeInstanceOf(BelongsTo::class)
        ->and($item->taxCode()->getRelated())
        ->toBeInstanceOf(TaxCode::class)
        ->and($item->taxCode()->getForeignKeyName())
        ->toBe('tax_code_id')
        ->and($item->getFillable())
        ->toContain('tax_code_id');
});

test('invoice item EWT amount uses its ATC and discounted taxable subtotal', function () {
    $item = new InvoiceItem;
    $item->forceFill([
        'subtotal' => 1120,
        'vat_type' => 'VATable',
    ]);
    $item->setRelation('taxCode', (new TaxCode)->forceFill([
        'rate' => '10%',
        'decimal_rate' => 0.10,
    ]));

    expect($item->ewtTaxableBase)->toBe(1000.0)
        ->and($item->ewtAmount)->toBe(100.0);
});
