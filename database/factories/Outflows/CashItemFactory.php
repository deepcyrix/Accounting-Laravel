<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\CashItem;
use App\Models\Outflows\CashVoucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\CashItem>
 */
class CashItemFactory extends Factory
{
    protected $model = CashItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->dictionaryWord(),
            'amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10]),
            'organization_id' => 1,
            // 'cash_voucher_id' => CashVoucher::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
        ];
    }
}
