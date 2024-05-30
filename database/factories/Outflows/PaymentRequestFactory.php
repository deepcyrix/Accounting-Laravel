<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\PaymentRequest>
 */
class PaymentRequestFactory extends Factory
{
    protected $model = PaymentRequest::class;

    public function definition()
    {
        // $date = $this->faker->dateTimeBetween('-1 year', '+1 year');
        $date = $this->faker->dateTimeBetween('-30 days', '+30 days');

        return [
            'organization_id' => 1,
            'payee_id' => Vendor::factory(),
            'project_id' => Project::factory(),
            'tax_code_id' => TaxCode::all('id')->random()->first()->id,
            'creator_id' => 1,

            'code' => date('ymd') . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT),
            'requestor' => "{$this->faker->firstName()} {$this->faker->lastName()}",
            'type' => $this->faker->randomElement(['re', 'ip']),
            'mop' => 'wt',
            'purpose' => $this->faker->dictionaryDefinition(),
            'request_date' => $date,
            'req_payment_date' => $date,
            'total_amt' => 0,

            'instructions' => $this->faker->dictionaryDefinition(),
            'review_notes' => $this->faker->dictionaryDefinition(),

            'approved_by' => $this->faker->lastName(),
            'validated_by' => $this->faker->lastName(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (PaymentRequest $pr) {
            $status = $this->faker->randomElement(['draft', 'sent']);

            if ($status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Payment Request draft created',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'drafted');
            } else {
                $status = new StatusFlag([
                    'name' => 'For Printing',
                    'remarks' => 'Payment Request form saved for printing',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'saved for printing');
            }

            PaymentRequestItem::factory()->count(mt_rand(1, 10))->create([
                'payment_request_id' => $pr,
            ])->each(function ($pri) use ($pr) {
                $pr->updateQuietly(['total_amt' => $pr->total_amt + $pri->amt]);
            });
        });
    }
}
