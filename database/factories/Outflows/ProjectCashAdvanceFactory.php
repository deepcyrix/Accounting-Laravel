<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use App\Models\Signatory;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\pcashAdvance>
 */
class ProjectCashAdvanceFactory extends Factory
{
    protected $model = ProjectCashAdvance::class;

    /**
    * Indicate to set an organization.
    */
    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            $vendors = Vendor::where('organization_id' , $organization)
                ->with('projects')
                ->get();
            if ($vendors->count() >= 10) { //upto 10 existing vendor
                $vendor = $vendors->random();
            } else {
                $vendor = Vendor::factory()->create(['organization_id' => $organization]);
            }

            $projects = $vendor->projects;
            if ($projects->count() >= 3) { // upto 10 existing project
                $project = $projects->random();
            }
            else {
                $project = Project::factory()->for($vendor)->create(['organization_id' => $organization]);
            }
            
            return [
                'organization_id' => $organization,
                'project_id' => $project->id,
            ];
        })->afterCreating(function (ProjectCashAdvance $advance) use ($organization) {
            $advance->project->update(['organization_id' => $organization]);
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
            'project_id' => Project::factory()->create(['organization_id' => 1]),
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
                    $pr = PaymentRequest::factory()->organization($pca->organization->id)->create([
                        'organization_id' => $pca->organization->id,
                        'type' => 'pca', 
                        'mop' => 'wt'
                    ]);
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
                    'organization_id' => $pca->organization->id,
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
