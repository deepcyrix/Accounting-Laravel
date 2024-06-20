<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inflows\InvoiceItem>
 */
class InvoiceItemFactory extends Factory
{
    protected $model = InvoiceItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$word, $definition] = $this->faker->dictionary();

        $qty = $this->faker->numberBetween(10, 20);
        $unit_cost = mt_rand(1, 50) * $this->faker->randomElement([5, 10]);
        $amount = $unit_cost * $qty;

        return [
            // 'invoice_id' => Invoice::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
            'item' => $word,
            'description' => $definition,
            'qty' => $qty,
            'unit_cost' => $unit_cost,
            'subtotal' => $amount,
            'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
        ];
    }
}
