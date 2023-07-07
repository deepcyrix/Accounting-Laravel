<?php

namespace Database\Factories\Funds;

use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Funds\FundAccount>
 */
class FundAccountFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = FundAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'organization_id' => 1,
            'custodian_id' => $this->faker->numberBetween(1, 10),
            'currency_id' => $this->faker->numberBetween(1, 47),
            'category' => $this->faker->randomElement(['revolving', 'petty-cash']),
            'purpose' => 'purpose',
            'label' => $this->faker->word(),
            'creator_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (FundAccount $ba) {
            $bb = FundBalance::create([
                'organization_id' => $ba->organization_id,
                'fund_account_id' => $ba->id,
                'date' => date('Y-m-d'),
                'balance' => 0,
                'remarks' => 'beginning balance',
            ]);
        });
    }
}
