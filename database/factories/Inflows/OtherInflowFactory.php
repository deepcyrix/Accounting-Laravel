<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\OtherInflow;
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
        return [
            'code' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'description' => $this->faker->text(10),
            'expected_date' => $this->faker->date,
            'expected_amt' => $this->faker->randomNumber(3),
            'actual_amt' => $this->faker->randomNumber(3),
            'frequency' => $this->faker->text(15),
            'status' => $this->faker->randomElement(['received', 'active']),
            'received_date' => $this->faker->date,
            'notes' => $this->faker->text(10),
            'project_id' => $this->faker->numberBetween(1, 5),
            'creator_id' => 1,
            'organization_id' => 1,
        ];
    }
}
