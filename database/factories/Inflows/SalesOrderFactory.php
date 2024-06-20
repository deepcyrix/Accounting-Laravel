<?php

namespace Database\Factories\Inflows;

use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\Signatory;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesOrder>
 */
class SalesOrderFactory extends Factory
{
    protected $model = SalesOrder::class;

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
        })->afterCreating(function (SalesOrder $order) use ($organization) {
            $order->customer->update(['organization_id' => $organization]);
            $order->project->update(['organization_id' => $organization]);
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'date' => $this->faker->dateTimeBetween('-30 days')->format('Y-m-d'),
            'amount' => 0,
            'customer_id' => Customer::factory()->create(),
            'project_id' => Project::factory()->create(),
            'organization_id' => 1,
            'category' => $this->faker->randomElement(['sales', 'service']),
            'creator_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (SalesOrder $order) {

            $status = $this->faker->randomElement(['draft', 'sent', 'uploaded', 'with invoice', 'fulfilled']);

            if ($status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Sales Order draft created',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'drafted');
            } else if($status == 'sent') {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Sales Order sent to client for review',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'sent to client for review');
            } else if($status == 'uploaded') {
                $kbModulePlural = $this->kbModulePlural($order->category);
                $path = $order->organization->code . "/{$kbModulePlural}/{$order->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $order->attachments()->save($media);
                $status = new StatusFlag([
                    'name' => 'Approved by client',
                    'remarks' => 'Sales Order has been marked approved by client',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'marked approved by client');
            } else if($status == 'with invoice') {
                $kbModulePlural = $this->kbModulePlural($order->category);
                $path = $order->organization->code . "/{$kbModulePlural}/{$order->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $order->attachments()->save($media);
                tracelog($order, 'marked approved by client');
                $status = new StatusFlag([
                    'name' => "With {$order->category} invoice",
                    'remarks' => "Sales Order has been marked with invoice",
                ]);
                $order->statusFlags()->save($status);
                Invoice::factory()->create([
                    'organization_id' => $order->organization->id, 
                    'sales_order_id' => $order->id,
                    'category' => $order->category,
                ]);
                tracelog($order, "marked with {$order->category} created");
            } else {
                $kbModulePlural = $this->kbModulePlural($order->category);
                $path = $order->organization->code . "/{$kbModulePlural}/{$order->code}/ff/";
                $media = MediaFile::factory()->generalFileUpload($path)->create();
                $order->attachments()->save($media);
                tracelog($order, 'marked approved by client');
                $action = ($order->category == 'sales') ? 'fulfilled' : 'served';
                $status = new StatusFlag([
                    'name' => ucwords($action),
                    'remarks' => "Sales Order has been marked as {$action}",
                ]);
                $order->statusFlags()->save($status);
                Invoice::factory()->create([
                    'organization_id' => $order->organization->id,
                    'sales_order_id' => $order->id,
                    'category' => $order->category,
                ]);
                tracelog($order, "marked as {$action}");
            }

            SalesOrderItem::factory()->count(mt_rand(1, 10))->create([
                // 'organization_id' => $cv->organization->id,
                'sales_order_id' => $order,
            ])->each(function ($item) use ($order) {
                $order->updateQuietly(['amount' => $order->amount + $item->amount]);
            });

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $order->signatories()->save(
                        Signatory::factory()->make([
                            'organization_id' => $order->organization->id,
                            'level' => $i + 1
                        ])
                    );
                }
            }
        });
    }

    /**
     * Determine the model's category for file path
     *
     * @return string
     */
    public function kbModulePlural($category)
    {
        if($category == 'sales'){
            return 'sales-orders';
        }
        else{
            return 'service-orders';
        }
    }
}
