<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Project;
use App\Models\Signatory;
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
                'payee_id' => $vendor->id,
                'project_id' => $project->id,
            ];
        })->afterCreating(function (PaymentRequest $paymentRequest) use ($organization) {
            $paymentRequest->payee->update(['organization_id' => $organization]);
            $paymentRequest->project->update(['organization_id' => $organization]);
        });
    }

    public function definition()
    {
        // $date = $this->faker->dateTimeBetween('-1 year', '+1 year');
        $date = $this->faker->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d');

        return [
            'organization_id' => 1,
            'payee_id' => Vendor::factory()->create(),
            'project_id' => Project::factory()->create(),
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
            $status = $this->faker->randomElement(['draft', 'sent','uploaded','approved','closed']);

            if ($status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Payment Request draft created',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'drafted');
            } else if ($status == 'sent'){
                $status = new StatusFlag([
                    'name' => 'For Printing',
                    'remarks' => 'Payment Request form saved for printing',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'saved for printing');
            } else if ($status == 'uploaded'){
                $path = $pr->organization->code . "/payment-requests/{$pr->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $pr->attachments()->save($media);
                $status = new StatusFlag([
                    'name' => 'Uploaded PDF',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'uploaded with form pdf');
            } else if ($status == 'approved'){

                $path = $pr->organization->code . "/payment-requests/{$pr->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $pr->attachments()->save($media);

                $status = new StatusFlag([
                    'name' => ucfirst('approved'),
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'approved', 1);
            }

            else if ($status == 'closed'){

                $path = $pr->organization->code . "/payment-requests/{$pr->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $pr->attachments()->save($media);

                if($pr->mop == 'wt'){
                    $path = $pr->organization->code . "/payment-requests/{$pr->code}/sf/";
                    $mediax = MediaFile::factory()->generalFileUpload($path)->create();
                    $pr->attachments()->save($mediax);
                    $status = new StatusFlag([
                        'name' => 'WT File Uploaded',
                    ]);
                    $pr->statusFlags()->save($status);
                    tracelog($pr, 'uploaded with bank/wire transfer document');
                }

                $status = new StatusFlag([
                    'name' => ucfirst('closed'),
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'closed');
            }

            PaymentRequestItem::factory()->count(mt_rand(1, 10))->create([
                'organization_id' => $pr->organization->id,
                'payment_request_id' => $pr,
            ])->each(function ($pri) use ($pr) {
                $pr->updateQuietly(['total_amt' => $pr->total_amt + $pri->amt]);
            });

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $pr->signatories()->save(Signatory::factory()->make(['level' => $i + 1]));
                }
            }
        });
    }
}
