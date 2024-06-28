<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankAccountFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BankAccount::class;

    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            return [
                'organization_id' => $organization,
            ];
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'account_number' => encrypt($this->faker->bankAccountNumber),
            'label' => $this->faker->text(20),
            'organization_id' => 1,
            'bank_id' => $this->faker->numberBetween(1, 20),
            'account_type_id' => $this->faker->numberBetween(1, 5),
            'currency_id' => $this->faker->numberBetween(1, 20),
            'creator_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (BankAccount $ba) {
            $bb = BankBalance::factory()->create([
                'organization_id' => $ba->organization->id,
                'bank_account_id' => $ba->id,
                'balance' => $this->faker->numberDivisibleBy1000(),
                'status' => 'beginning',
                'remarks' => 'Beginning Balance',
            ]);
        });
    }
}
