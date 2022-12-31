<?php

namespace Database\Factories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InvitationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        do {
            $token = Str::random(16);
        } while (Invitation::where('token', $token)->first());

        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => $this->faker->randomElement(['Administrator', 'Manager', 'Associate', 'Senior Staff', 'Junior Staff']),
            'token' => $token,
        ];
    }
}
