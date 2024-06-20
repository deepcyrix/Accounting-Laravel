<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\TelexItem;
use App\Models\Outflows\TelexVoucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\TelexItem>
 */
class TelexItemFactory extends Factory
{
    protected $model = TelexItem::class;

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
            // 'telex_voucher_id' => TelexVoucher::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
        ];
    }
}
