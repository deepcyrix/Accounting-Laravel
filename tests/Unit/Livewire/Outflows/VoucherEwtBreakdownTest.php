<?php

use App\Livewire\Outflows\OutflowComponents\ParticularItemInput;
use App\Livewire\Outflows\OutflowComponents\VatBreakdownInput;
use App\Models\TaxCode;
use Illuminate\Support\Collection;

function outflowVatBreakdownWithTaxCodes(array $taxCodes): VatBreakdownInput
{
    return new class($taxCodes) extends VatBreakdownInput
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

test('computes EWT per voucher item using its ATC and deducts adjustments from net payment', function () {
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
    $component = outflowVatBreakdownWithTaxCodes([$vatableAtc, $exemptAtc]);
    $component->items = [
        [
            'particular_item' => 'VATable item',
            'particular_amt' => 1120,
            'vat_type' => 'VATable',
            'tax_code_id' => 1,
        ],
        [
            'particular_item' => 'Exempt item',
            'particular_amt' => 500,
            'vat_type' => 'VAT Exempt',
            'tax_code_id' => 2,
        ],
        [
            'particular_item' => 'Adjustment',
            'particular_amt' => -50,
            'vat_type' => 'VAT Exempt',
            'tax_code_id' => null,
        ],
    ];
    $component->total_vat_inc = 1620;
    $component->total_less_adjustment = 50;

    $component->computeTotalEwt();

    expect($component->ewt_amount)->toBe(110.0)
        ->and($component->total_lewt)->toBe(1460.0)
        ->and($component->ewt_breakdown)->toHaveCount(2)
        ->and($component->ewt_breakdown[0]['taxable_base'])->toBe(1000.0)
        ->and($component->ewt_breakdown[0]['amount'])->toBe(100.0)
        ->and($component->ewt_breakdown[1]['amount'])->toBe(10.0);
});

test('ATC selections update the voucher item and recalculate its breakdown', function () {
    $component = new class extends ParticularItemInput
    {
        public array $dispatchedEvents = [];

        public function dispatch($event, ...$params)
        {
            $this->dispatchedEvents[] = [$event, $params];

            return $this;
        }
    };
    $component->itemArray = [['tax_code_id' => null]];

    $component->onAtcSelected([
        'name' => 'cv_item_group[0][tax_code_id]',
        'value' => '17',
    ]);

    expect($component->itemArray[0]['tax_code_id'])->toBe('17')
        ->and($component->dispatchedEvents[0][0])->toBe('vat-item-updated')
        ->and($component->dispatchedEvents[0][1]['items'][0]['tax_code_id'])->toBe('17');
});
