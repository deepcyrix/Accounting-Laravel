<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\PaymentRequestItem>
 */
class PaymentRequestItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        [$word, $definition] = $this->faker->dictionary();

        return [
            'organization_id' => 1,
            // 'payment_request_id' => PaymentRequest::all('id')->random()->first()->id,
            'name' => $word,
            'amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10]),
            'purpose' => $definition,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (PaymentRequestItem $pri) {
            $media = MediaFile::factory()->forPaymentRequestItem($pri)->create();
            $pri->attachments()->save($media);
        });
    }
}
