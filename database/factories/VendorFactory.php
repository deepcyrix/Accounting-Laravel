<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendor>
 */
class VendorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'organization_id' => 1,
            'code' => $this->faker->unique->text(255),
            // 'company_name' => $this->faker->company,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->optional($weight = 0.5, $default = null)->lastName,
            'last_name' => $this->faker->lastName,
            'tin' => $this->faker->optional($weight = 0.5, $default = null)->numerify('#########'),
            'is_active' => $this->faker->boolean(80),
            'contact_num' => $this->faker->phoneNumber,
        ];
    }
}
