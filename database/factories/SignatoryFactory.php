<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Signatory>
 */
class SignatoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => 1,
            'title' => $this->faker->randomElement(['Prepared By', 'Approved By']),
            'name' => $this->faker->name,
            'position' => $this->faker->jobTitle,
            'level' => 1,
        ];
    }
}
