<?php

namespace Database\Factories;

use App\Models\Verb;
use Illuminate\Database\Eloquent\Factories\Factory;

class VerbFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Verb::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'module_id' => \App\Models\Module::factory(),
        ];
    }
}
