<?php

namespace Database\Factories\Inflows;

use App\Models\Customer;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Project;
use App\Models\Signatory;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Invoice::class;

    /**
    * Indicate to set an organization.
    */
    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            $customers = Customer::where('organization_id' , $organization)
                ->with('projects')
                ->get();
            if ($customers->count() >= 10) { //upto 10 existing customer
                $customer = $customers->random();
            } else {
                $customer = Customer::factory()->create(['organization_id' => $organization]);
            }

            $projects = $customer->projects;
            if ($projects->count() >= 3) { // upto 10 existing project
                $project = $projects->random();
            }
            else {
                $project = Project::factory()->for($customer)->create(['organization_id' => $organization]);
            }
            
            return [
                'organization_id' => $organization,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
            ];
        })->afterCreating(function (Invoice $inv) use ($organization) {
            $inv->customer->update(['organization_id' => $organization]);
            $inv->project->update(['organization_id' => $organization]);
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $randomDate = $this->faker->dateTimeBetween('-30 days')->format('Y-m-d');
        $dueDate = $this->faker->dateTimeInInterval($randomDate, interval: '+5 days')->format('Y-m-d');

        return [
            // 'code' => $this->faker->unique->text(255),
            'inv_date' => $randomDate,
            'due_date' => $dueDate,
            'vatable' => 0,
            'vatz' => 0,
            'vatx' => 0,
            'vat' => 0,
            // 'wth' => $this->faker->randomNumber(2),
            'subtotal' => 0,
            'total' => 0,
            'ptd' => 0,
            'public_notes' => $this->faker->realText(),
            'private_notes' => $this->faker->realText(),
            'organization_id' => 1,
            'customer_id' => $this->faker->numberBetween(1, 5),
            //'status' => $this->faker->randomElement(['draft', 'submitted', 'approved', 'sent', 'cancelled']),
            //'type' => $this->faker->randomElement(['ExVAT', 'IncVAT']),
            'project_id' => $this->faker->numberBetween(1, 2),
            'collection_status' => $this->faker->randomElement(['unpaid']),
            'category' => $this->faker->randomElement(['sales', 'service']),
            'subtotal_sales' => 0,
            'creator_id' => 2
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Invoice $inv) {
            InvoiceItem::factory()->count(mt_rand(1, 10))->create([
                'invoice_id' => $inv->id,
            ])->each(function ($item) use ($inv) {
                $inv->updateQuietly(['subtotal' => $inv->total + $item->subtotal]);
                $vatable = 0;
                $vatx = 0;
                $vatz = 0;

                if ($item->vat_type == 'VATable'){
                    $inv->vatable += $item->subtotal * (100/112);
                    $vatable = $item->subtotal * (100/112);
                    $inv->vat += $item->subtotal * (12/112);
                }
                if ($item->vat_type == 'VAT Exempt'){
                    $inv->vatx += $item->subtotal;
                    $vatx = $item->subtotal;
                }
                if ($item->vat_type == 'VAT Zero_Rated'){
                    $inv->vatz += $item->subtotal;
                    $vatz = $item->subtotal;
                }
                $inv->save();
                $inv->subtotal_sales += $vatable;
                $inv->subtotal_sales += $vatx;
                $inv->subtotal_sales += $vatz;
                $inv->save();
                $inv->updateQuietly([
                    'total' => $inv->subtotal_sales + $inv->vat
                ]);
                $inv->updateQuietly([
                    'balance' => $inv->total
                ]);
            });

            $stats = $this->faker->randomElement(['draft', 'sent', 'partial', 'fully']);

            if($inv->sales_order_id !== null) {
                $currentStatus = $inv->salesOrder->currentStatus()->name;
                if($currentStatus === 'Fulfilled' || $currentStatus === 'Served') {
                    $stats = 'fully';
                } else {
                    $stats = $this->faker->randomElement(['draft', 'sent', 'partial']);
                }
            }

            if ($stats == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Invoice draft created',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'unpaid';
                tracelog($inv, 'draft');
            } else if($stats == 'sent') {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Invoice sent to client for review',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'unpaid';
                tracelog($inv, 'sent to client for review');
            } else if ($stats == 'partial') {
                $status = new StatusFlag([
                    'name' => 'Partially collected',
                    'remarks' => 'Invoice was set to partially collected with reference ID',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'partial';
                tracelog($inv, 'set to partially collected');
                $total = $inv->total - mt_rand(1, $inv->total - 1);
                $collection = CollectionHistory::factory()->create([
                    'customer_id' => $inv->customer_id ?? null,
                    'amount' => $total,
                ]);
                $inv->ptd += $collection->amount;
                $inv->balance -= $collection->amount;

                $inv->histories()->attach($collection->id, ['amount' => $total]);
            } else {
                $status = new StatusFlag([
                    'name' => 'Fully collected',
                    'remarks' => 'Invoice was set to fully collected with reference ID',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'paid';
                tracelog($inv, 'set to full collected');
                $boolean = $this->faker->boolean(50);
                $total = $inv->total;
                //Simulate with overpayment
                if($boolean){
                    $total += mt_rand(1000, 99999);
                    $collection = CollectionHistory::factory()->create([
                        'customer_id' => $inv->customer_id ?? null,
                        'amount' => $total,
                        'credit' => $total - $inv->total,
                    ]);
                    $inv->ptd += $inv->total;
                    $inv->balance -= $inv->total;
                    $inv->histories()->attach($collection->id, ['amount' => $inv->total]);
                }
                else{
                    $collection = CollectionHistory::factory()->create([
                        'customer_id' => $inv->customer_id ?? null,
                        'amount' => $inv->total,
                    ]);
                    $inv->ptd += $collection->amount;
                    $inv->balance -= $collection->amount;
    
                    $inv->histories()->attach($collection->id, ['amount' => $inv->total]);
                }
            }
            $inv->save();

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $inv->signatories()->save(
                        Signatory::factory()->make([
                            'organization_id' => $inv->organization->id,
                            'level' => $i + 1
                        ])
                    );
                }
            }
        });
    }
}
