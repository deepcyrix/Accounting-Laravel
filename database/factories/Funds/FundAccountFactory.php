<?php

namespace Database\Factories\Funds;

use App\Models\Funds\Custodian;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Funds\FundAccount>
 */
class FundAccountFactory extends Factory
{

    protected $model = FundAccount::class;

    public function organization($organization): static
    {
        return $this->state(fn ($attributes) => [
            'organization_id' => $organization,
        ]);
    }

    public function definition(): array
    {
        return [
            'organization_id' => 1,
            'custodian_id' => Custodian::factory(),
            'currency_id' => $this->faker->numberBetween(1, 47),
            'category' => $this->faker->randomElement(['revolving', 'petty-cash']),
            'purpose' => 'purpose',
            'label' => $this->faker->dictionaryDefinition(),
            'creator_id' => 1,
        ];
    }



    public function withFundBalance(): static
    {
        return $this->afterCreating(function (FundAccount $ba) {
            FundBalance::create([
                'organization_id' => $ba->organization_id,
                'fund_account_id' => $ba->id,
                'date' => date('Y-m-d'),
                'balance' => $this->faker->numberDivisibleBy100(),
                'status' => 'beginning',
                'remarks' => 'beginning balance',
            ]);
        });
    }
}
