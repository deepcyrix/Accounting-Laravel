<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\AcknowledgementReceipt;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcknowledgementReceiptFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AcknowledgementReceipt::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'code' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'received_from' => $this->faker->text(10),
            'amount' => $this->faker->randomNumber(2),
            'branch' => $this->faker->text(10),
            'reference' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'terms' => $this->faker->text(15),
            'purpose' => $this->faker->text(26),
            'receiver' => $this->faker->text(10),
            'receiver_position' => $this->faker->text(10),
            'received_date' => $this->faker->date,
            'organization_id' => 1,
            'creator_id' => 1,
            // 'bank_id' => \App\Models\Bank::factory(),
        ];
    }
}
