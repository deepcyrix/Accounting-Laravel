<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Signatory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\CashAdvance>
 */
class CashAdvanceFactory extends Factory
{
    protected $model = CashAdvance::class;

    /**
    * Indicate to set an organization.
    */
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
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = $this->faker->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d');

        return [
            'organization_id' => 1,
            'creator_id' => 1,
            'request_date' => $date,
            'requestor' => "{$this->faker->firstName()} {$this->faker->lastName()}",
            'status' => $this->faker->randomElement(['draft','submitted','uploaded']),
            'budget_amt' => 0,
            'purpose' => $this->faker->dictionaryDefinition(),
            'creator_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (CashAdvance $ca) {
            $status = $ca->status;
            if ($status == 'draft') {
                $ca->updateQuietly(['drafted_date' => date('Y-m-d H:i:s')]);
                tracelog($ca, 'drafted');
            } else if ($status == 'submitted'){
                $ca->updateQuietly(['submitted_date' => date('Y-m-d H:i:s')]);
                tracelog($ca, 'saved for printing');
            } else if ($status == 'uploaded'){
                $path = $ca->organization->code . "/cash-advances/{$ca->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $ca->attachments()->save($media);
                tracelog($ca, 'uploaded');
                if($this->faker->boolean()){
                    $pr = PaymentRequest::factory()->organization($ca->organization->id)->create([
                        'organization_id' => $ca->organization->id,
                        'type' => 'ca', 
                        'mop' => 'wt'
                    ]);
                }
                if(isset($pr)){
                    $ca->updateQuietly(['payment_request_id' => $pr->id]);
                }
            }

            $type = $this->faker->randomElement(['quick','with_items']);

            if ($type == 'quick'){
                $ca->updateQuietly(['budget_amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10])]);
            }
            else if ($type == 'with_items'){
                Liquidation::factory()->count(mt_rand(1, 10))->create([
                    'organization_id' => $ca->organization->id,
                    'cash_advance_id' => $ca,
                ])->each(function ($lq) use ($ca) {
                    $ca->updateQuietly(['budget_amt' => $ca->budget_amt + $lq->budget_amt]);
                });
            }

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $ca->signatories()->save(Signatory::factory()->make(['level' => $i + 1]));
                }
            }
        });
    }
}
