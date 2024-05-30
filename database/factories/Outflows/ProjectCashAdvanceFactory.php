<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use App\Models\Signatory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\pcashAdvance>
 */
class ProjectCashAdvanceFactory extends Factory
{
    protected $model = ProjectCashAdvance::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = $this->faker->dateTimeBetween('-30 days', '+30 days');

        return [
            'organization_id' => 1,
            'creator_id' => 1,
            'project_id' => Project::factory(),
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
        return $this->afterCreating(function (ProjectCashAdvance $pca) {
            $status = $pca->status;
            if ($status == 'draft') {
                $pca->updateQuietly(['drafted_date' => date('Y-m-d H:i:s')]);
                tracelog($pca, 'drafted');
            } else if ($status == 'submitted'){
                $pca->updateQuietly(['submitted_date' => date('Y-m-d H:i:s')]);
                tracelog($pca, 'saved for printing');
            } else if ($status == 'uploaded'){
                $path = $pca->organization->code . "/pcash-advances/{$pca->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $pca->attachments()->save($media);
                tracelog($pca, 'uploaded');
                if($this->faker->boolean()){
                    $pr = PaymentRequest::factory()->create(['type' => 'pca', 'mop' => 'wt']);
                }
                if(isset($pr)){
                    $pca->updateQuietly(['payment_request_id' => $pr->id]);
                }
            }

            $type = $this->faker->randomElement(['quick','with_items']);

            if ($type == 'quick'){
                $pca->updateQuietly(['budget_amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10])]);
            }
            else if ($type == 'with_items'){
                ProjectLiquidation::factory()->count(mt_rand(1, 10))->create([
                    'project_cash_advance_id' => $pca,
                ])->each(function ($lq) use ($pca) {
                    $pca->updateQuietly(['budget_amt' => $pca->budget_amt + $lq->budget_amt]);
                });
            }

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $pca->signatories()->save(Signatory::factory()->make(['level' => $i + 1]));
                }
            }
        });
    }
}
