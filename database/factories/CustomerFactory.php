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
        $isCorporate = $this->faker->boolean(50);
        if ($isCorporate) {
            return [
                'organization_id' => 1,
                'company_name' => $this->faker->company,
                'is_active' => $this->faker->boolean(80),
                'contact_num' => $this->faker->phoneNumber,
            ];
        } else {
            return [
                'organization_id' => 1,
                'first_name' => $this->faker->firstName,
                'middle_name' => $this->faker->optional($weight = 0.5)->lastName,
                'last_name' => $this->faker->lastName,
                'is_active' => $this->faker->boolean(80),
                'contact_num' => $this->faker->phoneNumber,
            ];
        }
    }
}
