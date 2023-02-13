<?php

namespace Database\Factories;

use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlatformFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Platform::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'alias' => $this->faker->unique->numerify('app' . '####'),
            'name' => $this->faker->company,
            'description' => $this->faker->sentence(15),
            'url' => $this->faker->url,
            // 'logo' => '/doi/assets/branding/fw-logo-icon.png',
            'uuid' => $this->faker->uuid(),
        ];
    }
}
