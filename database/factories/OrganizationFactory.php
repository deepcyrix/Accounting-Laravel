<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Organization::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $platforms = Platform::where('id', '>', 0)->pluck('id')->toArray();
        $statuses = ['onboarding', 'active', 'inactive', 'archived'];
        $types = ['deep', 'local', 'foreign'];

        return [
            'name' => $this->faker->company,
            'code' => $this->faker->unique->numerify(date('ymd') . '#####'),
            // 'platform_id' => array_rand($platforms),
            'type' => $this->faker->randomElement(['local', 'foreign', 'deep']),
            'status' => $this->faker->randomElement(['onboarding', 'active', 'inactive', 'archived']),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Organization $organization) {
            $organization->platforms()->attach(rand(1, 4));
        });
    }
}
