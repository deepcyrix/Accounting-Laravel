<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Support\Str;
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
            'code' => $this->faker->unique->text(255),
            'name' => $this->faker->name,
            'is_active' => $this->faker->boolean,
            'organization_id' => 1,
            // 'segment_id' => \App\Models\Segment::factory(),
        ];
    }
}
