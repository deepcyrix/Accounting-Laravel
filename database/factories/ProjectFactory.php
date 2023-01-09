<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'code' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'name' => $this->faker->name,
            'start' => $this->faker->date,
            'due' => $this->faker->date,
            'remarks' => $this->faker->sentence,
            'organization_id' => 1,
        ];
    }
}
