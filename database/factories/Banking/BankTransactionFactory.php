<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankTransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BankTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array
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
            'bank_account_id' => $this->faker->numberBetween(1, 10),
            'creator_id' => 1,
        ];
    }
}
