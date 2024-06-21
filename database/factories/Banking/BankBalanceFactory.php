<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Banking\BankBalance>
 */
class BankBalanceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BankBalance::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::now()->subMonths(4)->startOfMonth()->format('Y-m-d');
        $end = Carbon::now()->subMonths(4)->endOfMonth()->format('Y-m-d');
        $date = $this->faker->dateTimeBetween($start, $end)->format('Y-m-d');
        return [
            'organization_id' => 1,
            'bank_account_id' => $this->faker->numberBetween(1, 5),
            'date' => $date,
            'balance' => 0,
            'status' => 'beginning',
            'remarks' => 'beginning balance',
        ];
    }
}
