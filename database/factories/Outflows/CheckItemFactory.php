<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\CheckItem;
use App\Models\Outflows\CheckVoucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\CheckItem>
 */
class CheckItemFactory extends Factory
{
    protected $model = CheckItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->dictionaryWord(),
            'amt' => mt_rand(1, 50) * $this->faker->randomElement([5, 10]),
            'organization_id' => 1,
            // 'check_voucher_id' => CheckVoucher::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
        ];
    }
}
