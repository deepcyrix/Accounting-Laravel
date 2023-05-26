<?php

namespace Database\Factories\Inflows;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inflows\OtherInflow>
 */
class OtherInflowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $frequency = $this->faker->randomElement(['onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly']);
        if ($frequency == 'onetime') {
            $expected_date = $this->faker->date;
            $startDate = null;
            $endDate = null;
        } else {
            $startDate = $this->faker->dateTimeBetween('-1 month', 'now');
            $endDate = $this->faker->dateTimeBetween($startDate, '+1 month');
        }

        return [
            'description' => $this->faker->text(10),
            'expected_date' => $this->faker->date,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_expected_amt' => $this->faker->randomNumber(3),
            //'actual_amt' => $this->faker->randomNumber(3),
            'frequency' => $frequency,
            'status' => $this->faker->randomElement(['received', 'active']),
            'received_date' => $this->faker->date,
            'notes' => $this->faker->text(10),
            'project_id' => $this->faker->numberBetween(1, 2),
            'customer_id' => $this->faker->numberBetween(1, 2),
            'creator_id' => 1,
            'organization_id' => 1,
        ];
    }
}
