<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array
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
