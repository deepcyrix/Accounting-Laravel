<?php

namespace Database\Factories\Funds;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Funds\FundTransactin;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Funds\FundTransaction>
 */
class FundTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'code' => $this->faker->unique->text(255),
            'date' => $this->faker->date,
            'desc' => $this->faker->text(255),
            'withdrawal' => $this->faker->randomNumber(4),
            'deposit' => $this->faker->randomNumber(4),
            'vat_input' => $this->faker->randomNumber(4),
            'vat_output' => $this->faker->randomNumber(4),
            'remarks' => $this->faker->text(255),
            'balance' => $this->faker->randomNumber(4),
            'organization_id' => 1,
            'fund_account_id' => $this->faker->numberBetween(1, 10),
        ];
    }
}
