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
        return [
            'organization_id' => 1,
            'payment_request_id' => PaymentRequest::all('id')->random()->first()->id,
            'name' => $this->faker->words(3, true),
            'amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10]),
            'purpose' => $this->faker->words(3, true),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (PaymentRequestItem $pri) {
            MediaFile::factory()->forPaymentRequestItem($pri)->create();
        });
    }
}
