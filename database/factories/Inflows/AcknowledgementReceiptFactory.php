<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Signatory;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcknowledgementReceiptFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AcknowledgementReceipt::class;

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
            'code' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'received_from' => $this->faker->name(),
            'amount' => $this->faker->randomNumber(2),
            'branch' => $this->faker->company(),
            'reference' => $this->faker->unique->numerify(date('ymd') . '#####'),
            'terms' => $this->faker->text(15),
            'purpose' => $this->faker->dictionaryDefinition(),
            'receiver' => $this->faker->name(),
            'receiver_position' => $this->faker->jobTitle(),
            'received_date' => $this->faker->dateTimeBetween('-30 days')->format('Y-m-d'),
            'organization_id' => 1,
            'creator_id' => 1,
            // 'bank_id' => \App\Models\Bank::factory(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (AcknowledgementReceipt $receipt) {
            $status = $this->faker->randomElement(['Draft', 'Pending', 'Received']);
            $status = new StatusFlag([
                'name' => $status,
            ]);
            $receipt->statusFlags()->save($status);

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $receipt->signatories()->save(
                        Signatory::factory()->make([
                            'organization_id' => $receipt->organization->id,
                            'level' => $i + 1
                        ])
                    );
                }
            }
        });
    }
}
