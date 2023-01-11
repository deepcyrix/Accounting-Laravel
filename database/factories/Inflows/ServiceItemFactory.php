<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\ServiceItem;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ServiceItem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'organization_id' => 1,
            'name' => $this->faker->name,
            'amount' => $this->faker->randomNumber(3),
            'vat_type' => $this->faker->randomElement(array('VATable','VAT Exempt','VAT Zero_Rated')),
            'kind' => $this->faker->randomElement(array('exvat','incvat')),
            'description' => $this->faker->sentence(15),
        ];
    }
}
