<?php

namespace Database\Factories;

use App\Models\Project;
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
            'name' => $this->faker->name,
            'lead' => $this->faker->name,
            'location' => $this->faker->address,
            'category' => $this->faker->word,
            'description' => $this->faker->sentence,
            'remarks' => $this->faker->sentence,
            'status' => 'not-started',
            'amount' => $this->faker->randomFloat(2, 0, 100000),
            'exvat' => $this->faker->randomFloat(2, 0, 100000),
            'vat' => $this->faker->randomFloat(2, 0, 100000),
            'contract_date' => $this->faker->date(),
            'amended_date' => $this->faker->date(),
            'start_date' => $this->faker->date(),
            'completion_date' => $this->faker->date(),
            'tax_type' => $this->faker->word,
            'sig_client' => $this->faker->name,
            'sig_contractors' => $this->faker->name,
            'organization_id' => 1,
        ];
    }
}
