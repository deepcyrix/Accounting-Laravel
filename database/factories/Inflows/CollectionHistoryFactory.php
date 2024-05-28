<?php

namespace Database\Factories\Inflows;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inflows\CollectionHistory>
 */
class CollectionHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'invoice_id' => null,
            'customer_id' => null,
            'date' => $this->faker->dateTimeBetween('-30 days')->format('Y-m-d'),
            'amount' => $this->faker->randomFloat(2, 1, 10_000),
            'reference' => $this->faker->name(),
            'remarks' => $this->faker->realText(),
            'type' => $this->faker->randomElement(['cash', 'others']),
        ];
    }
}
