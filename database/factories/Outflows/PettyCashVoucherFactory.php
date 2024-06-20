<?php

namespace Database\Factories\Outflows;

use App\Models\MediaFile;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashItem;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\PettyCashVoucher>
 */
class PettyCashVoucherFactory extends Factory
{
    protected $model = PettyCashVoucher::class;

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
            
            return [
                'organization_id' => $organization,
                'payee_id' => $vendor->id,
            ];
        })->afterCreating(function (PettyCashVoucher $voucher) use ($organization) {
            $voucher->payee->update(['organization_id' => $organization]);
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
            'date' => $date,
            'payee_id' => Vendor::factory()->create(['organization_id' => 1]),
            'payor' => "{$this->faker->firstName()} {$this->faker->lastName()}",
            'total_amt' => 0,
            'status' => $this->faker->randomElement(['draft','submitted','uploaded','approved'])
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (PettyCashVoucher $cv) {
            $status = $cv->status;
            if ($status == 'draft') {
                $cv->updateQuietly(['drafted_date' => date('Y-m-d H:i:s')]);
                tracelog($cv, 'drafted');
            } else if ($status == 'submitted'){
                $cv->updateQuietly(['submitted_date' => date('Y-m-d H:i:s')]);
                tracelog($cv, 'saved for printing');
            } else if ($status == 'uploaded'){
                $cv->updateQuietly(['submitted_date' => date('Y-m-d H:i:s')]);
                tracelog($cv, 'saved for printing');
                $path = $cv->organization->code . "/petty-cash-vouchers/{$cv->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $cv->attachments()->save($media);
                tracelog($cv, 'uploaded');
            } else if ($status == 'approved'){
                $cv->updateQuietly(['submitted_date' => date('Y-m-d H:i:s')]);
                tracelog($cv, 'saved for printing');
                $path = $cv->organization->code . "/petty-cash-vouchers/{$cv->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $cv->attachments()->save($media);

                $pr = PaymentRequest::factory()->organization($cv->organization->id)->create([
                    'organization_id' => $cv->organization->id,
                    'mop' => 'pcv'
                ]);
                $cv->updateQuietly(['payment_request_id' => $pr->id]);
                if($pr){
                    $date = $this->faker->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d');
                    $cv->updateQuietly([
                        'status' => 'approved',
                        'approved_date' => $date,
                        
                    ]);
                    tracelog($cv, 'approved');
                }
            }

            PettyCashItem::factory()->count(mt_rand(1, 10))->create([
                'organization_id' => $cv->organization->id,
                'petty_cash_voucher_id' => $cv,
            ])->each(function ($ci) use ($cv) {
                $cv->updateQuietly(['total_amt' => $cv->total_amt + $ci->amt]);
            });
        });
    }
}
