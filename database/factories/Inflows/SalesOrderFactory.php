<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\SalesOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesOrder>
 */
class SalesOrderFactory extends Factory
{
    protected $model = SalesOrder::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'date' => $this->faker->date,
            'amount' => $this->faker->randomNumber(5),
            'inflow_status_id' => $this->faker->numberBetween(1, 4),
            'customer_id' => $this->faker->numberBetween(1, 5),
            'organization_id' => 1,
        ];
    }
}
