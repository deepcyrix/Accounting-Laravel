<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankAccount;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankAccountFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BankAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'account_num' => $this->faker->creditCardNumber(),
            'label' => $this->faker->text(20),
            'organization_id' => 1,
            'bank_id' => $this->faker->numberBetween(1,20),
            'account_type_id' => $this->faker->numberBetween(1,5),
            'currency_id' => $this->faker->numberBetween(1,20),
        ];
    }
}
