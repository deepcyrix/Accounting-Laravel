<?php

namespace Database\Factories\Funds;

use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Models\Funds\FundTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Funds\FundTransaction>
 */
class FundTransactionFactory extends Factory
{
    public function organization($organization): static
    {
        return $this->state(fn ($attributes) => [
            'organization_id' => $organization,
        ]);
    }

    public function definition(): array
    {
        return [
            'date' => $this->faker->date,
            'desc' => $this->faker->dictionaryWord(),
            'withdrawal' => $this->faker->randomNumber(4),
            'deposit' => $this->faker->randomNumber(4),
            'vat_input' => $this->faker->numberDivisibleBy100(),
            'vat_output' => $this->faker->numberDivisibleBy100(),
            'remarks' => $this->faker->dictionaryWord(),
            'balance' => $this->faker->numberDivisibleBy100(),
            'organization_id' => 1,
            'fund_account_id' => FundAccount::factory(),
            'creator_id' => 1,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (FundTransaction $transaction) {
            FundBalance::create([
                'organization_id' => $transaction->organization_id,
                'fund_account_id' => $transaction->fund_account_id,
                'date' => $transaction->date->toDateString(),
                'balance' => (int) $transaction->balance,
                'status' => 'confirmed',
                'remarks' => 'Confirmed balance',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        });
    }
}
