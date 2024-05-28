<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\SalesOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inflows\SalesOrderItem>
 */
class SalesOrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$word, $definition] = $this->faker->dictionary();
        $quantity = mt_rand(1, 100);
        $price = $this->faker->randomFloat(max: 999);
        $amount = $quantity * $price;
        $unitType = $this->faker->randomElement(['kg', 'pc/s', null]);

        return [
            'item' => $word,
            'description' => $definition,
            'qty' => $quantity,
            'unit_cost' => $price,
            'amount' => $amount,
            'unit_type' => $unitType
        ];
    }
}
