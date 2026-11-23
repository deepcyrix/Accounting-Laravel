<?php

use App\Livewire\Inflows\InflowComponents\InflowItemInput;
use App\Livewire\Inflows\InflowComponents\InflowVatBreakdown;
use App\Models\TaxCode;
use Illuminate\Support\Collection;

function inflowVatBreakdownWithTaxCodes(array $taxCodes): InflowVatBreakdown
{
    return new class($taxCodes) extends InflowVatBreakdown
    {
        private Collection $testTaxCodes;

        public function __construct(array $taxCodes)
        {
            $this->testTaxCodes = collect($taxCodes)->keyBy('id');
        }

        protected function findTaxCodes(Collection $taxCodeIds): Collection
        {
            return $this->testTaxCodes->only($taxCodeIds->all());
        }
    };
}

test('computes withholding per item using each selected ATC rate', function () {
    $vatableAtc = (new TaxCode)->forceFill([
        'id' => 1,
        'code' => 'W700',
        'rate' => '10%',
        'decimal_rate' => 0.10,
    ]);
    $exemptAtc = (new TaxCode)->forceFill([
        'id' => 2,
        'code' => 'W1202',
        'rate' => '2%',
        'decimal_rate' => 0.02,
    ]);
    $component = inflowVatBreakdownWithTaxCodes([$vatableAtc, $exemptAtc]);
    $component->items = [
        [
            'item_name' => 'VATable item',
            'quantity' => 1,
            'unit_cost' => 1120,
            'vat_type' => 'VATable',
            'tax_code_id' => 1,
            'discounts' => [['discount_amount' => 112]],
        ],
        [
            'item_name' => 'VAT-exempt item',
            'quantity' => 1,
            'unit_cost' => 500,
            'vat_type' => 'VAT Exempt',
            'tax_code_id' => 2,
        ],
    ];
    $component->net_total_vat_inc = 1508;

    $component->computeTotalEwt();

    expect($component->ewt_amount)->toBe(100.0)
        ->and($component->total_lewt)->toBe(1408.0)
        ->and($component->ewt_breakdown)->toHaveCount(2)
        ->and($component->ewt_breakdown[0]['taxable_base'])->toBe(900.0)
        ->and($component->ewt_breakdown[0]['amount'])->toBe(90.0)
        ->and($component->ewt_breakdown[1]['amount'])->toBe(10.0);
});

test('net withholding total remains the net invoice amount when no item has an ATC', function () {
    $component = inflowVatBreakdownWithTaxCodes([]);
    $component->items = [[
        'quantity' => 1,
        'unit_cost' => 1620,
        'vat_type' => 'VAT Exempt',
        'tax_code_id' => null,
    ]];
    $component->net_total_vat_inc = 1620;

    $component->computeTotalEwt();

    expect($component->ewt_amount)->toBe(0.0)
        ->and($component->total_lewt)->toBe(1620.0)
        ->and($component->ewt_breakdown)->toBe([]);
});

test('item ATC selection is propagated to the VAT breakdown event', function () {
    $component = new class extends InflowItemInput
    {
        public array $dispatchedEvents = [];

        public function dispatch($event, ...$params)
        {
            $this->dispatchedEvents[] = [$event, $params];

            return $this;
        }
    };
    $component->items = [['tax_code_id' => null]];

    $component->onAtcSelected([
        'name' => 'item_group[0][tax_code_id]',
        'value' => '17',
    ]);

    expect($component->items[0]['tax_code_id'])->toBe('17')
        ->and($component->dispatchedEvents[0][0])->toBe('vat-item-updated')
        ->and($component->dispatchedEvents[0][1]['items'][0]['tax_code_id'])->toBe('17');
});

test('removing a middle invoice item refreshes task-select keys and shifts selections', function () {
    $component = new class extends InflowItemInput
    {
        public array $dispatchedEvents = [];

        public function dispatch($event, ...$params)
        {
            $this->dispatchedEvents[] = [$event, $params];

            return $this;
        }
    };
    $component->items = [
        [
            'item_id' => 11,
            'item_name' => 'First item',
            'quantity' => 1,
            'unit_cost' => 100,
            'tax_code_id' => 21,
            'percentage' => 31,
        ],
        [
            'item_id' => 12,
            'item_name' => 'Middle item',
            'quantity' => 1,
            'unit_cost' => 200,
            'tax_code_id' => 22,
            'percentage' => 32,
        ],
        [
            'item_id' => 13,
            'item_name' => 'Last item',
            'quantity' => 1,
            'unit_cost' => 300,
            'tax_code_id' => 23,
            'percentage' => 33,
        ],
    ];
    $component->taskSelectRefreshKey = 4;

    $component->removeItem(1);

    expect($component->items)->toHaveCount(2)
        ->and($component->items[0]['item_id'])->toBe(11)
        ->and($component->items[0]['tax_code_id'])->toBe(21)
        ->and($component->items[0]['percentage'])->toBe(31)
        ->and($component->items[1]['item_id'])->toBe(13)
        ->and($component->items[1]['tax_code_id'])->toBe(23)
        ->and($component->items[1]['percentage'])->toBe(33)
        ->and($component->taskSelectRefreshKey)->toBe(5);
});
