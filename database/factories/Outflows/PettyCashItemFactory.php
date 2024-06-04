<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\PettyCashItem;
use App\Models\Outflows\PettyCashVoucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\PettyCashItem>
 */
class PettyCashItemFactory extends Factory
{
    protected $model = PettyCashItem::class;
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
            // 'petty_cash_voucher_id' => PettyCashVoucher::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (PettyCashItem $pri) {
            $path = $pri->organization->code . "/petty-cash-items/{$pri->pettyCashVoucher->code}/sf/";
            $media = MediaFile::factory()->generalFileUpload($path)->create();
            $pri->attachments()->save($media);
        });
    }
}
